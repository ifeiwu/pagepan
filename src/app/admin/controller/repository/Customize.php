<?php

namespace app\admin\controller\repository;

use support\FileSystem;
use support\PhpConfigWriter;
use support\Request;
use support\Response;
use Workerman\Timer;

class Customize
{
    public function openBlockPopover(Request $request): void
    {
        $db = db();

        $repo_id = 1;
        $categorys = $db->table('git_block')->where(['repo_id' => $repo_id])->groupBy('category')->pluck('category')->toArray();

        $html = view2()->render('repository/customize/block-popover', ['categorys' => $categorys]);

        $ds = datastar();
        $ds->replace($html);
        $ds->script('sp.popover(document.querySelector("#popover-customize-block")).show()');
        $ds->close();
    }

    // 保存内容块
    public function saveBlock(Request $request): Response
    {
        $repo_id = 1;
        $page_id = post('page_id', 'int');
        $category = post('category', 'text');
        $name = post('name', 'text');
        
        if (!$category) return json_error('请输入分类');
        if (!$name) return json_error('请输入名称');

        $db = db();

        // 获取页面信息
        $page = $db->table('page')->where('id', $page_id)->first();
        if (!$page) return json_error('获取页面信息失败');

        // 获取仓库信息
        $repo = $db->table('git_repo')->where('id', $repo_id)->first();
        if (!$repo) return json_error('仓库不存在');

        // 获取页面第一个内容块
        $block = $db->table('page_block')->where('page_id', '=', $page_id)->first();

        // 保存内容块文件
        $save_path = $this->getBlockPath($repo->path, $category, $name);
        if (!$save_path) return json_error('创建内容块目录失败');

        if (!$this->saveBlockFiles($save_path, $block->content, $block->setting)) {
            return json_error('保存内容块文件失败');
        }

        // 保存数据库记录
        if (!$this->saveBlockRecord($db, $repo_id, $category, $name, $block->content)) {
            return json_error('添加内容块失败');
        }

        // 本地发开使用
        $this->buildDevBlock($save_path, $category, $name);

        return json_success('ok', ['page_path' => $page->path, 'save_path' => $save_path]);
    }

    // 生成截图
    public function screenshot(Request $request): Response|bool
    {
        $page_path = post('page_path');
        $save_path = post('save_path');

        // 删除之前的截图
        $screenshot_file = storage_path("page/screenshot/{$page_path}.webp");
        $done_file = $screenshot_file . '.done';

        @unlink($screenshot_file);
        @unlink($done_file);

        // 重新新截图
        $host = $request->header('x-forwarded-proto') . '://' . $request->host();
        run_script('screenshot.php', $host, $page_path);

        // 等待截图完成，最多等待 30 秒
        $start = microtime(true);
        while (!is_file($done_file)) {
            if (microtime(true) - $start > 30) return false;
            Timer::sleep(1);
        }

        // 保存截图到内容块目录
        $webp_content = file_get_contents($screenshot_file);
        if ($webp_content === false) {
            return json_error('截图超时');
        }

        if (file_put_contents("$save_path/cover.webp", $webp_content) === false) {
            return json_error('保存截图失败');
        }

//        @unlink($screenshot_file);
        @unlink($done_file);

        return json_success('ok');
    }

    // 获取内容块目录
    private function getBlockPath(string $repo_path, string $category, string $name): string|false
    {
        $base_path = storage_path('repository');
        if (!is_dir($base_path) && !mkdir($base_path, 0755, true) && !is_dir($base_path)) return false;

        $base_path = realpath($base_path);
        $save_path = $base_path . DIRECTORY_SEPARATOR . str_replace('/', DIRECTORY_SEPARATOR, "$repo_path/$category/$name");

        if (!is_dir($save_path) && !mkdir($save_path, 0755, true) && !is_dir($save_path)) return false;

        return $save_path;
    }

    // 保存内容块文件
    private function saveBlockFiles(string $save_path, string $content, string $setting = ''): bool
    {
        // 动态块需要删除开头生成的配置数组
        $content = preg_replace('/^<\?php\b.*?\?>\s*/s', '', $content);
        // 删除内容块属性
        $content = preg_replace('/\s+data-block-(?:type|path|setting)="[^"]*"/', '', $content);
        // 删除测试内容块
        $content = preg_replace('/<!-- delete-test-block:start -->.*?<!-- delete-test-block:end -->\s*/s', '', $content);
        $content = preg_replace('/<delete-test-block\b[^>]*>.*?<\/delete-test-block>/s', '', $content);
        $writer = new PhpConfigWriter();

        if ($setting) {
            if ($writer->write($setting, "$save_path/setting.php") === false) {
                return false;
            }
        }

        $settings_file = "$save_path/settings.php";
        if (is_file($settings_file)) {
            $settings = include $settings_file;
            if ($writer->write($settings, "$save_path/settings.php") === false) {
                return false;
            }
        }

        $info_file = "$save_path/info.php";
        if (is_file($info_file)) {
            $info = include $info_file;
            $info['updated'] = date('Y-m-d H:i:s');
        } else {
            $info = [
                'keywords' => '',
                'description' => '',
                'updated' => date('Y-m-d H:i:s'),
            ];
        }

        if ($writer->write($info, $info_file) === false) {
            return false;
        }

        if (file_put_contents("$save_path/block.php", $content) === false) {
            return false;
        }

        return true;
    }

    // 保存数据库记录
    private function saveBlockRecord($db, int $repo_id, string $category, string $name, string $content): bool
    {
        $table = $db->table('git_block');

        if ($table->where([['repo_id', '=', $repo_id], ['category', '=', $category], ['name', '=', $name]])->exists()) {
            return true;
        }

        $type = str_contains($content, '<?php') || str_contains($content, '<?=') ? 'php' : '';

        return $table->insert([
            'repo_id' => $repo_id,
            'category' => $category,
            'name' => $name,
            'type' => $type,
            'keywords' => '',
            'description' => ''
        ]);
    }

    // 开发内容块使用
    private function buildDevBlock($save_path, $category, $name): void
    {
        Timer::sleep(1);

        $info_code = file_get_contents("$save_path/info.php");
        $block_code = file_get_contents("$save_path/block.php");
        $webp_code = file_get_contents("$save_path/cover.webp");

        $setting_code = '';
        if (file_exists("$save_path/setting.php")) {
            $setting_code = file_get_contents("$save_path/setting.php");
        }
        $settings_code = '';
        if (file_exists("$save_path/settings.php")) {
            $settings_code = file_get_contents("$save_path/settings.php");
        }

        $http = new \Workerman\Http\Client();
        $response = $http->post('https://www.test/blocks/build.php', [
            'path' => "$category/$name",
            'info_code' => $info_code,
            'block_code' => $block_code,
            'webp_code' => $webp_code,
            'setting_code' => $setting_code,
            'settings_code' => $settings_code,
        ]);

        echo $response->getBody();
    }
}
