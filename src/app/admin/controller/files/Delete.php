<?php

namespace app\admin\controller\files;

use app\exception\DatastarAlertException;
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
            $paths = $ds->getSignals('paths');
        }
//        $file_path = public_path("files/$path");

        /*if (is_file($file_path)) {
            $html = view2()->render('files/delete-file-dialog', ['paths' => [$path]]);
            $selector = '#DeleteFileDialog';
        } else {
            $html = view2()->render('files/delete-folder-dialog', ['paths' => [$path]]);
            $selector = '#DeleteFolderDialog';
        }*/

        $html = view2()->render('files/delete-file-dialog', ['paths' => $paths]);
        $selector = '#DeleteFileDialog';

        $ds->element($html);
        $ds->script("sp.dialog(document.querySelector('$selector')).show()");
        $ds->close();
    }

    public function index(Request $request): Response
    {
        $ds = datastar();
        $path = get('path');
        $file_path = public_path("files/$path");

        if (is_file($file_path)) {
            if (!unlink($file_path)) {
                throw new DatastarAlertException("【{$path}】删除失败");
            }
        } else {
            // 删除目录
            if (!@rmdir($file_path)) {
                throw new DatastarAlertException("删除目录前，请先清空「{$path}」中的所有记录。");
            }
        }

        $ds->remove('#item-' . md5($path));
        $ds->close();
    }
}