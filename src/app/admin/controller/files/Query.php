<?php

namespace app\admin\controller\files;

use app\exception\DatastarAlertException;
use support\FileSystem as FS;
use support\Request;
use Symfony\Component\Filesystem\Filesystem;
use Symfony\Component\Finder\Finder;

class Query
{
    private string $root = '/files';

    private const IMAGE_EXTENSIONS = [
        'png', 'apng', 'jpg', 'jpe', 'jpeg', 'gif', 'bmp',
        'webp', 'avif', 'ico', 'svg', 'tiff', 'tif',
    ];

    private const VIDEO_EXTENSIONS = [
        'mp4', 'm4v', 'mov', 'avi', 'mkv', 'webm',
        'ogv', '3gp', 'mpeg', 'mpg', 'ts', 'mts', 'm2ts',
    ];

    /**
     * 查询当前目录
     */
    public function index(Request $request): void
    {
        $ds = datastar();
        $signals = $ds->getSignals();

        $type = (string)($signals['type'] ?? '');
        $curdir = trim(str_replace('\\', '/', (string)($signals['curdir'] ?? '')), '/');
        $kword = trim((string)($signals['kword'] ?? ''));

        $root = realpath(public_path($this->root));
        $path = $root ? realpath($root . ($curdir !== '' ? DIRECTORY_SEPARATOR . $curdir : '')) : false;

        // 校验真实路径，防止 ../ 和符号链接访问根目录以外的位置
        if (!$root || !$path || !is_dir($path) || ($path !== $root && !str_starts_with($path, $root . DIRECTORY_SEPARATOR))) {
            $ds->inner('', '#table>tbody');
            $ds->signals(['nodata' => true])->close();
            return;
        }

        $extensions = match ($type) {
            'image' => self::IMAGE_EXTENSIONS,
            'media' => ['mp3', ...self::VIDEO_EXTENSIONS, 'ogg', 'swf', 'wav'],
            'json' => ['json'],
            default => [],
        };

        $finderFile = Finder::create()->in($path)->files();
        $finderDir = Finder::create()->in($path)->directories();

        if ($kword !== '') {
            $finderFile->name("*{$kword}*");
            $finderDir->name("*{$kword}*");
        } else {
            $finderFile->depth('== 0');
            $finderDir->depth('== 0');
        }

        if ($extensions) {
            $finderFile->name('/\.(' . implode('|', $extensions) . ')$/i');
        }

        $finderFile->sortByChangedTime()->reverseSorting();
        $finderDir->sortByChangedTime()->reverseSorting();

        $filesystem = new Filesystem();
        $items = array_merge(
            $this->getDirs($finderDir, $filesystem),
            $this->getFiles($finderFile, $filesystem)
        );

        $ds->element($this->getBreadcrumbHtml($curdir));

        // 更新浏览器地址栏
        $jsPath = json_encode($curdir, JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT);
        $ds->script("(function () {
            const url = new URL(window.location.href);
            url.searchParams.set('curdir', {$jsPath});
            history.pushState({}, '', url);
        })();");

        if (!$items) {
            $ds->inner('', '#table>tbody');
            $ds->signals(['nodata' => true])->close();
            return;
        }

        $html = view2()->render('files/items', ['items' => $items]);

        $ds->replace('<tbody class="table-body">' . $html . '</tbody>', '#table>tbody');
        $ds->script('initTableCheckAll()');
        $ds->signals(['nodata' => false])->close();
    }

    /**
     * 更新目录大小
     */
    public function dirSize(): void
    {
        $path = get('path');
        $size = FS::dirSize($this->resolvePath($path));

        datastar()->inner(FS::format($size, 0), '#item-' . md5($path) . '>.size')->close();
    }

    /**
     * 查询最近 7 天上传的文件
     */
    public function recentUpload(Request $request): void
    {
        $this->queryFiles(
            Finder::create()->date('since 7 days ago'),
            '最近上传'
        );
    }

    /**
     * 查询最近修改的 100 个文件
     */
    public function recentModified(Request $request): void
    {
        $this->queryFiles(Finder::create(), '最近修改');
    }

    /**
     * 查询所有图片
     */
    public function images(Request $request): void
    {
        $this->queryMedia(self::IMAGE_EXTENSIONS, '最近图片');
    }

    /**
     * 查询所有视频
     */
    public function videos(Request $request): void
    {
        $this->queryMedia(self::VIDEO_EXTENSIONS, '最近视频');
    }

    /**
     * 查询全站文件
     */
    private function queryFiles(Finder $finder, string $title): void
    {
        $root = realpath(public_path($this->root));

        if ($root && is_dir($root)) {
            $finder->in($root)
                ->files()
                ->sortByModifiedTime()
                ->reverseSorting();

            $items = $this->getFiles($finder, new Filesystem(), 100);
        } else {
            $items = [];
        }

        $this->renderItems($items, $title);
    }

    /**
     * 按扩展名查询全站文件
     */
    private function queryMedia(array $extensions, string $title): void
    {
        $finder = Finder::create()
            ->name('/\.(' . implode('|', $extensions) . ')$/i');

        $this->queryFiles($finder, $title);
    }

    /**
     * 渲染文件列表和导航
     */
    private function renderItems(array $items, string $title): void
    {
        $ds = datastar();
        $html = $items ? view2()->render('files/items', ['items' => $items]) : '';

        $ds->replace('<tbody class="table-body">' . $html . '</tbody>', '#table>tbody');
        $ds->element('<nav id="breadcrumb-path" class="breadcrumb"><div class="breadcrumb-item">' . e($title) . '</div></nav>');
        $ds->script('initTableCheckAll()');
        $ds->signals(['nodata' => !$items])->close();
    }

    /**
     * 返回目录列表
     */
    private function getDirs(Finder $finder, Filesystem $filesystem): array
    {
        $dirs = [];

        foreach ($finder as $dir) {
            $dirs[] = [
                'path' => $this->getRelativePath($dir->getPath(), $filesystem),
                'name' => $dir->getFilename(),
                'ext' => '',
                'size' => '计算中',
                'type' => $dir->getType(),
                'mime' => '',
                'mtime' => $dir->getMTime(),
            ];
        }

        return $dirs;
    }

    /**
     * 获取相对于文件根目录的路径
     */
    private function getRelativePath(string $path, Filesystem $filesystem): string
    {
        $path = $filesystem->makePathRelative($path, public_path($this->root));

        return $path === './' ? '' : rtrim($path, '/');
    }

    /**
     * 返回文件列表
     */
    private function getFiles(Finder $finder, Filesystem $filesystem, int $limit = 0): array
    {
        $files = [];

        foreach ($finder as $file) {
            if ($limit > 0 && count($files) >= $limit) break;

            $realPath = $file->getRealPath() ?: $file->getPathname();

            $files[] = [
                'path' => $this->getRelativePath($file->getPath(), $filesystem),
                'name' => $file->getFilename(),
                'ext' => strtolower($file->getExtension()),
                'size' => FS::format($file->getSize(), 0),
                'type' => $file->getType(),
                'mime' => mime_content_type($realPath) ?: '',
                'mtime' => $file->getMTime(),
            ];
        }

        return $files;
    }

    /**
     * 返回目录 Breadcrumb
     */
    private function getBreadcrumbHtml(string $curdir): string
    {
        $breadcrumb = [[
            'icon' => '<svg xmlns="http://www.w3.org/2000/svg" width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-folder-root preview-icon"><path d="M4 20h16a2 2 0 0 0 2-2V8a2 2 0 0 0-2-2h-7.93a2 2 0 0 1-1.66-.9l-.82-1.2A2 2 0 0 0 7.93 3H4a2 2 0 0 0-2 2v13c0 1.1.9 2 2 2"/><circle cx="12" cy="13" r="2"/><path d="M12 15v5"/></svg>',
            'name' => '根目录',
            'path' => '',
        ]];

        $path = '';

        foreach (array_filter(explode('/', $curdir), 'strlen') as $name) {
            $path = $path === '' ? $name : "$path/$name";
            $breadcrumb[] = ['name' => $name, 'path' => $path];
        }

        $html = '';

        foreach ($breadcrumb as $index => $item) {
            if ($index > 0) {
                $html .= '<span class="breadcrumb-separator" aria-hidden="true">
                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="m9 18 6-6-6-6"/></svg>
                </span>';
            }

            // JSON 编码保证路径中的引号等特殊字符不会破坏 Datastar 表达式
            $expression = '$search.value=$kword="";$curdir=' . json_encode(
                    $item['path'],
                    JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT
                );

            $html .= '<button class="breadcrumb-item" data-on:click="' . e($expression) . '">'
                . ($item['icon'] ?? '') . e($item['name']) . '</button>';
        }

        return '<nav id="breadcrumb-path" class="breadcrumb">' . $html . '</nav>';
    }

    /**
     * 解析真实路径，防止通过 ../ 或符号链接访问 files 目录以外的文件
     */
    private function resolvePath(string $path): string
    {
        $root = realpath(public_path($this->root));
        throw new \Exception('文件目录不存在');
        if (!$root) {
            throw new DatastarAlertException('文件目录不存在');
        }

        $file = realpath($root . DIRECTORY_SEPARATOR . urldecode($path));

        if (!$file || ($file !== $root && !str_starts_with($file, $root . DIRECTORY_SEPARATOR))) {
            throw new DatastarAlertException("非法文件路径：【{$path}】");
        }

        return $file;
    }
}