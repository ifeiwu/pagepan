<?php

namespace app\admin\controller\files;

use support\Request;
use support\Response;
use Symfony\Component\Filesystem\Filesystem;
use Symfony\Component\Finder\Finder as Finder;

class Query
{
    private string $basePath = '/files';

    public function index(Request $request): void
    {
        $ds = datastar();
        $signals = $ds->getSignals();

        $type = $signals['type'] ?? '';
        $curdir = $signals['curdir'] ?? '';
        $query = $signals['query'] ?? '';
        $file_types = [
            'image' => '(.*)\.(png|apng|jpg|jpe|jpeg|gif|bmp|webp|avif|ico|svg|tiff|tif)$',
            'media' => '(.*)\.(mp3|mp4|ogg|webm|swf|wav)$',
            'json' => '(.*)\.(json)$',
        ];

        $filesystem = new Filesystem();
        $finder_file = new Finder();
        $finder_dir = new Finder();

        $path = public_path("$this->basePath/$curdir");

        if (!$query) {
            $finder_file->in($path)->depth('== 0')->files();
            if ($type) {
                $finder_file->name('/' . $file_types[$type] . '/i');
            }
            $finder_dir->in($path)->depth('== 0')->directories();
        } else {
            $finder_file->in($path)->files();
            if ($type) {
                $finder_file->name('/' . $query . $file_types[$type] . '/i');
            } else {
                $finder_file->name('*' . $query . '*');
            }
            $finder_dir->in($path)->directories()->name('*' . $query . '*');
        }

        $finder_file->sortByChangedTime()->reverseSorting();
        $finder_dir->sortByChangedTime()->reverseSorting();
        $files = $this->_getFiles($finder_file, $filesystem);
        $dirs = $this->_getDirs($finder_dir, $filesystem);

        $items = array_merge($dirs, $files);

        if (count($items) === 0) {
            $ds->inner('', '#table>tbody');
            $ds->signals(['nodata' => true])->close();
            return;
        }

        $html = view2()->render('files/items', ['items' => $items]);
        $ds->replace('<tbody class="table-body">' . $html . '</tbody>', '#table>tbody');

        $ds->signals(['nodata' => false])->close();
    }

    // 返回所有目录

    private function _getFiles($finder, $filesystem): array
    {
        if (!$finder->hasResults()) {
            return [];
        }

        $i = 0;
        $files = [];
        foreach ($finder as $file) {
            $real_path = $file->getRealPath();
            $name = $file->getFilename();
            $path = $filesystem->makePathRelative($file->getPath(), public_path($this->basePath));
            $mime = mime_content_type($real_path);
            $ext = strtolower($file->getExtension());

            $files[$i]['path'] = $path != './' ? $path : '';
            $files[$i]['name'] = $name;
            $files[$i]['ext'] = $ext;
            $files[$i]['size'] = $file->getSize();
            $files[$i]['type'] = $file->getType();
            $files[$i]['mime'] = $mime;
            $files[$i]['mtime'] = $file->getMTime();

            if (str_contains($mime, 'image/')) {
                $imagesize = getimagesize($real_path);
                $files[$i]['width'] = $imagesize[0] ?: 0;
                $files[$i]['height'] = $imagesize[1] ?: 0;
            }
            $i++;
        }

        return $files;
    }

// 返回所有文件
    private function _getDirs($finder, $filesystem): array
    {
        if (!$finder->hasResults()) {
            return [];
        }

        $i = 0;
        $dirs = [];
        foreach ($finder as $file) {
            $path = $filesystem->makePathRelative($file->getPath(), public_path($this->basePath));
            $dirs[$i]['path'] = $path != './' ? $path : '';
            $dirs[$i]['name'] = $file->getFilename();
            $dirs[$i]['ext'] = '';
            $dirs[$i]['size'] = 0;
            $dirs[$i]['type'] = $file->getType();
            $dirs[$i]['minetype'] = '';
            $dirs[$i]['mtime'] = $file->getMTime();
            $i++;
        }

        return $dirs;
    }
}