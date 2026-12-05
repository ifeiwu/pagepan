<?php

namespace app\admin\controller\files;

use app\exception\DatastarToastException;
use support\FileSystem as FS;
use support\Request;
use Symfony\Component\Filesystem\Filesystem;
use Symfony\Component\Finder\Finder;

class Query extends Base
{
    private const IMAGE_EXTENSIONS = [
        'png', 'apng', 'jpg', 'jpe', 'jpeg', 'gif', 'bmp',
        'webp', 'avif', 'ico', 'svg', 'tiff', 'tif',
    ];

    private const VIDEO_EXTENSIONS = [
        'mp4', 'm4v', 'mov', 'avi', 'mkv', 'webm',
        'ogv', '3gp', 'mpeg', 'mpg', 'ts', 'mts', 'm2ts',
    ];

    private string $mode = '';

    /**
     * 查询当前目录
     */
    public function index(Request $request): void
    {
        $ds = datastar();
        $signals = $ds->getSignals();

        $this->mode = $signals['mode'] ?? '';
        $type = $signals['type'] ?? '';
        $curdir = $signals['curdir'] ?? '';
        $kword = trim((string) ($signals['kword'] ?? ''));
        var_dump($type);

        if (!is_string($type) || !is_string($curdir)) {
            $ds->inner('', '#table>tbody');
            $ds->signals(['nodata' => true])->close();
            return;
        }

        $curdir = trim(str_replace('\\', '/', $curdir), '/');

        // 解析当前目录，验证路径及符号链接
        try {
            $path = $curdir === '' ? $this->root : $this->resolvePath($curdir);

            if (!is_dir($path)) {
                throw new DatastarToastException('目录不存在');
            }
        } catch (\Throwable $e) {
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

        // 有关键词时递归搜索当前目录，否则只显示当前层级
        if ($kword !== '') {
            $filter = static fn($item) => mb_stripos($item->getFilename(), $kword) !== false;

            $finderFile->filter($filter);
            $finderDir->filter($filter);
        } else {
            $finderFile->depth('== 0');
            $finderDir->depth('== 0');
        }

        if ($extensions) {
            $finderFile->name('/\.(' . implode('|', $extensions) . ')$/i');
        }

        $finderFile->sortByModifiedTime()->reverseSorting();
        $finderDir->sortByModifiedTime()->reverseSorting();

        $filesystem = new Filesystem();

        // 文件夹始终排在文件前面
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

        $this->renderTable($items, $ds);
        $ds->close();
    }

    /**
     * 更新目录大小
     */
    public function dirSize(): void
    {
        $path = get('path');

        try {
            $size = FS::dirSize($this->resolvePath($path));
            datastar()->inner(FS::format($size, 0), '#item-' . md5($path) . '>.size')->close();
        } catch (\Throwable $e) {
            datastar()->close();
        }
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
     * 查询最近修改的文件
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
        $finder->in($this->root)
            ->files()
            ->sortByModifiedTime()
            ->reverseSorting();

        $items = $this->getFiles($finder, new Filesystem(), 100);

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
     * 渲染文件列表
     */
    private function renderItems(array $items, string $title): void
    {
        $ds = datastar();

        $ds->element(
            '<nav id="breadcrumb-path" class="breadcrumb"><div class="breadcrumb-item">' . e($title) . '</div></nav>'
        );

        $this->renderTable($items, $ds);
        $ds->close();
    }

    /**
     * 更新文件列表及状态
     */
    private function renderTable(array $items, $ds): void
    {
        $html = $items ? view2()->render('files/items', ['items' => $items, 'mode' => $this->mode]) : '';

        $ds->replace('<tbody class="table-body">' . $html . '</tbody>', '#table>tbody');
        $ds->script('initTableCheckAll()');
        $ds->signals(['nodata' => !$items]);
    }

    /**
     * 返回目录列表
     */
    private function getDirs(Finder $finder, Filesystem $filesystem): array
    {
        $dirs = [];

        foreach ($finder as $dir) {
            // 不允许将符号链接作为普通目录展示
            if (is_link($dir->getPathname())) {
                continue;
            }

            $realPath = $dir->getRealPath();

            if (!$realPath || !$this->isInsideRoot($realPath)) {
                continue;
            }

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
        $path = $filesystem->makePathRelative($path, $this->root);

        return $path === './' ? '' : rtrim($path, '/');
    }

    /**
     * 返回文件列表
     */
    private function getFiles(Finder $finder, Filesystem $filesystem, int $limit = 0): array
    {
        $files = [];

        foreach ($finder as $file) {
            if ($limit > 0 && count($files) >= $limit) {
                break;
            }

            // 排除符号链接及根目录之外的文件
            if (is_link($file->getPathname())) {
                continue;
            }

            $realPath = $file->getRealPath();

            if (!$realPath || !$this->isInsideRoot($realPath)) {
                continue;
            }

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

            // JSON 编码防止路径中的特殊字符破坏 Datastar 表达式
            $expression = '$search.value=$kword="";$curdir=' . json_encode(
                    $item['path'],
                    JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT
                );

            $html .= '<button class="breadcrumb-item" data-on:click="' . e($expression) . '">'
                . ($item['icon'] ?? '') . e($item['name']) . '</button>';
        }

        return '<nav id="breadcrumb-path" class="breadcrumb">' . $html . '</nav>';
    }
}