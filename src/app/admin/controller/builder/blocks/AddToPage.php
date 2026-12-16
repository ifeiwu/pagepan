<?php

namespace app\admin\controller\builder\blocks;

use app\exception\DatastarAlertException;
use support\Request;

/** 添加内容块到页面 */
class AddToPage
{
    public function index(Request $request): void
    {
        $ds = datastar();
        $db = db();
        $signals = $ds->getSignals();

        $repo_id = $signals['repo_id'];
        $page_id = $signals['page_id'];
        $block_id = $signals['block_id'];

        $block = $db->table('git_block')->where('id', $block_id)->first();
        if (!$block) {
            throw new DatastarAlertException("获取内容块失败：$block_id");
        }

        $repo_path = $db->table('git_repo')->where('id', $repo_id)->value('path');
        $block_path = "$repo_path/{$block->category}/{$block->name}";
        $full_path = storage_path("repository/$block_path");

        if (!is_file("$full_path/block.php")) {
            throw new DatastarAlertException('内容块文件不存在');
        }

        // 读取内容块配置，统一转换为 JSON 保存
        $setting = is_file("$full_path/setting.php")
            ? json_encode2(include "$full_path/setting.php")
            : '';

        $now = date('Y-m-d H:i:s');

        $db->table('page_block')->insert([
            'id' => uniqid(),
            'page_id' => $page_id,
            'type' => $block->type,
            'repo' => $repo_path,
            'path' => $block_path,
            'setting' => $setting,
            'content' => file_get_contents("$full_path/block.php"),
            'updated' => $now,
            'created' => $now
        ]);

        $ds->script('iframe.contentWindow.location.reload()');
        $ds->close();
    }
}