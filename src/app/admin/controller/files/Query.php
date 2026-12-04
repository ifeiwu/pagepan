<?php

namespace app\admin\controller\files;

use support\FileSystem as FS;
use support\Request;
use Symfony\Component\Filesystem\Filesystem;
use Symfony\Component\Finder\Finder;

class Query
{
    private string $root = '/files';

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
            'image' => ['png', 'apng', 'jpg', 'jpe', 'jpeg', 'gif', 'bmp', 'webp', 'avif', 'ico', 'svg', 'tiff', 'tif'],
            'media' => ['mp3', 'mp4', 'ogg', 'webm', 'swf', 'wav'],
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

        // 使用 JSON 编码传递路径，避免特殊字符破坏 JavaScript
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
     * 返回目录列表
     */
    private function getDirs(Finder $finder, Filesystem $filesystem): array
    {
        $dirs = [];

        foreach ($finder as $dir) {
            $path = $this->getRelativePath($dir->getPath(), $filesystem);
            $name = $dir->getFilename();
            $size = FS::dirSize(public_path("$this->root/$path/$name"));

            $dirs[] = [
                'path' => $path,
                'name' => $name,
                'ext' => '',
                'size' => FS::format($size, 0),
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
            $mime = mime_content_type($realPath) ?: '';

            $item = [
                'path' => $this->getRelativePath($file->getPath(), $filesystem),
                'name' => $file->getFilename(),
                'ext' => strtolower($file->getExtension()),
                'size' => FS::format($file->getSize(), 0),
                'type' => $file->getType(),
                'mime' => $mime,
                'mtime' => $file->getMTime(),
            ];

            // 图片额外获取宽高信息
//            if (str_starts_with($mime, 'image/')) {
//                $size = @getimagesize($realPath);
//                $item['width'] = $size[0] ?? 0;
//                $item['height'] = $size[1] ?? 0;
//            }

            $files[] = $item;
        }

        return $files;
    }

    /**
     * 返回目录 Breadcrumb
     */
    private function getBreadcrumbHtml(string $curdir): string
    {
        $breadcrumb = [['name' => '根目录', 'path' => '']];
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
            $expression = '$search.value=$kword="";$curdir=' . json_encode($item['path'], JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT);

            $html .= '<button class="breadcrumb-item" data-on:click="' . e($expression) . '">' . e($item['name']) . '</button>';
        }

        return '<nav id="breadcrumb-path" class="breadcrumb">' . $html . '</nav>';
    }

    /**
     * 查询最近 7 天上传的文件
     */
    public function recentUpload(Request $request): void
    {
        $ds = datastar();
        $root = realpath(public_path($this->root));

        $items = [];

        if ($root && is_dir($root)) {
            $finder = Finder::create()
                ->in($root)
                ->files()
                ->date('since 7 days ago')
                ->sortByChangedTime()
                ->reverseSorting();

            $items = $this->getFiles($finder, new Filesystem(), 100);
        }

        $html = $items ? view2()->render('files/items', ['items' => $items]) : '';

        $ds->replace('<tbody class="table-body">' . $html . '</tbody>', '#table>tbody');
        $ds->element('<nav id="breadcrumb-path" class="breadcrumb"><button class="breadcrumb-item" data-on:click="$curdir=\'\'">最近上传</button></nav>');
        $ds->signals(['nodata' => !$items])->close();
    }

    /**
     * 查询最近修改的 100 个文件
     */
    public function recentChanged(Request $request): void
    {
        $ds = datastar();
        $root = realpath(public_path($this->root));

        $items = [];

        if ($root && is_dir($root)) {
            $finder = Finder::create()
                ->in($root)
                ->files()
                ->sortByChangedTime()
                ->reverseSorting();

            $items = $this->getFiles($finder, new Filesystem(), 100);
        }

        $html = $items ? view2()->render('files/items', ['items' => $items]) : '';

        $ds->replace('<tbody class="table-body">' . $html . '</tbody>', '#table>tbody');
        $ds->element('<nav id="breadcrumb-path" class="breadcrumb"><button class="breadcrumb-item" data-on:click="$curdir=\'\'">最近修改</button></nav>');
        $ds->signals(['nodata' => !$items])->close();
    }
}
