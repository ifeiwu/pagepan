<?php

namespace app\admin\controller\files;

use app\exception\DatastarAlertException;
use support\FileSystem;
use support\Request;
use support\Response;

class Delete
{
    public function dialog(): void
    {
        $ds = datastar();
        $path = get('path') ?? null;

        if ($path) {
            $paths = [$path];
        } else {
            $paths = post('paths');
        }

        $dirs = $files = [];
        foreach ($paths as $path) {
            $file_path = public_path("files/$path");
            if (is_file($file_path)) {
                $files[] = $path;
            } else {
                $dirs[] = $path;
            }
        }

        $html = view2()->render('files/delete-dialog', [
            'dirs' => $dirs,
            'files' => $files
        ]);

        $ds->replace($html, '#DeleteDialog');
        $ds->script("sp.dialog(document.querySelector('#DeleteDialog')).show()");
        $ds->close();
    }

    public function index(Request $request): void
    {
        $ds = datastar();
        $paths = post('paths');

        if (!$paths) {
            $ds->script("sp.toast.info('未选择任何文件或文件夹', {position:'top-center'})")->close();
            return;
        }

        foreach ($paths as $path) {
            $file_path = public_path("files/$path");

            if (is_file($file_path)) {
                if (!unlink($file_path)) {
                    throw new DatastarAlertException("【{$path}】删除文件失败");
                }
            } else {
                // 删除目录
                if (!FileSystem::rrmdir($file_path)) {
                    throw new DatastarAlertException("【{$path}】删除文件夹失败");
                }
            }

            $ds->remove('#item-' . md5($path));
        }

        $ds->script('initTableCheckAll()');
        $ds->close();
    }
}