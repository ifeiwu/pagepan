<?php

namespace app\admin\controller\files;

use support\Request;
use support\FileSystem as FS;
use Symfony\Component\Filesystem\Filesystem;
use Symfony\Component\Finder\Finder;

class Query
{
    private string $root = '/files';

    public function index(Request $request): void
    {
        $ds = datastar();
        $signals = $ds->getSignals();

        $type = $signals['type'] ?? '';
        $curdir = trim(str_replace('\\', '/', $signals['curdir'] ?? ''), '/');
        $query = trim($signals['query'] ?? '');

        $root = public_path($this->root);
        $path = public_path("$this->root/$curdir");

        // 防止通过 ../ 访问文件管理目录以外的路径
        $realRoot = realpath($root);
        $realPath = realpath($path);

        if (!$realRoot || !$realPath || !str_starts_with($realPath . DIRECTORY_SEPARATOR, $realRoot . DIRECTORY_SEPARATOR)) {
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

        $finderFile = new Finder();
        $finderDir = new Finder();

        $finderFile->in($realPath)->files();
        $finderDir->in($realPath)->directories();

        if ($query) {
            $finderFile->name('*' . $query . '*');
            $finderDir->name('*' . $query . '*');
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

        $html = view2()->render('files/breadcrumb', [
            'items' => $this->getBreadcrumb($curdir)
        ]);

        $ds->element($html);

        $ds->script("(function () {
            const url = new URL(window.location.href);
            url.searchParams.set('curdir', '$curdir');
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
     * 查询最近上传的文件
     */
    public function recent(Request $request): void
    {
        $ds = datastar();

        $finder = Finder::create()
            ->in(public_path($this->root))
            ->files()
            ->date('since 7 days ago')
            ->sortByChangedTime()
            ->reverseSorting();

        $items = $this->getFiles($finder, new Filesystem(), 100);

        $html = $items
            ? view2()->render('files/items', ['items' => $items])
            : '';

        $ds->replace('<tbody class="table-body">' . $html . '</tbody>', '#table>tbody');
        $ds->element(view2()->render('files/breadcrumb', [
            'items' => [['name' => '最近上传', 'path' => '']]
        ]));
        $ds->signals(['nodata' => !$items])->close();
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

            $realPath = $file->getRealPath();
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
                'path' => $this->getRelativePath($dir->getPath(), $filesystem),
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
     * 返回目录 Breadcrumb
     */
    private function getBreadcrumb(string $curdir): array
    {
        $breadcrumb = [
            ['name' => '根目录', 'path' => '']
        ];

        $path = '';

        foreach (array_filter(explode('/', trim($curdir, '/'))) as $name) {
            $path = $path === '' ? $name : "$path/$name";
            $breadcrumb[] = [
                'name' => $name,
                'path' => $path,
            ];
        }

        return $breadcrumb;
    }
}