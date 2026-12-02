<?php

namespace app\admin\controller\files;

use app\exception\DatastarAlertException;
use support\FileSystem;
use support\Request;

class Delete
{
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
            $file_path = public_path(urldecode("files/$path"));
            if (is_file($file_path)) {
                $files[] = $path;
            } else {
                $dirs[] = $path;
            }
        }


//        $html = view2()->render('files/delete-dialog', [
//            'dirs' => $dirs,
//            'files' => $files
//        ]);

        $dir_list = '';
        if ($dirs) {
            $dir_list = '<li class="flex items-center gap-2 text-gray-500">
                            <input type="checkbox" class="checkbox check-all">请勾选确认需要删除的文件夹
                         </li>';
            foreach ($dirs as $index => $dir) {
                $dir = urldecode($dir);
                $dir_list .= <<<HTML
                <li>
                    <div class="field field-horizontal gap-2">
                        <input type="checkbox" name="paths[]" value="{$dir}" class="checkbox" id="delete-folder-checkbox-{$index}"/>
                        <label class="label" for="delete-folder-checkbox-{$index}">{$dir}</label>
                    </div>
                </li>
                HTML;
            }
        }

        $file_list = '';
        if ($files) {
            $file_list = '<li class="text-gray-500 ' . (empty($dirs) ?: 'mt-3') . '">请确认需要删除的文件</li>';
            foreach ($files as $file) {
                $file = urldecode($file);
                $file_list .= <<<HTML
                <li>
                    {$file} <input name="paths[]" type="hidden" value="{$file}"/>
                </li>
                HTML;
            }
        }


        $html = <<<HTML
        <dialog id="DeleteDialog" class="dialog" role="alertdialog" data-sp-static>
            <form class="dialog-panel"
                  data-on:submit="@post('/admin/files/delete',{contentType:'form'})">
                <div class="dialog-header">
                    <h2 class="dialog-title">确定要删除吗？</h2>
                </div>
                <div class="dialog-content scrollbar-sm max-h-[50vh] overflow-y-auto">
                    <ul class="flex flex-col gap-1">
                        {$dir_list}
                        {$file_list}
                    </ul>
                </div>
                <div class="dialog-footer">
                    <button type="button" class="btn btn-outline" data-sp-dismiss autofocus>取消</button>
                    <button type="submit" class="btn btn-destructive" data-sp-dismiss>确认</button>
                </div>
            </form>
            <script>initDeleteCheckAll();</script>
        </dialog>
        HTML;


        $ds->replace($html, '#DeleteDialog');
        $ds->script("sp.dialog(document.querySelector('#DeleteDialog')).show()");
        $ds->close();
    }
}