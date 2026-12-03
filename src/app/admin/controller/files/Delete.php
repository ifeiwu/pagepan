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
        $paths = post('paths') ?: [];

        if (!$paths) {
            $ds->script("sp.toast.info('未选择任何文件或文件夹', {position:'top-center'})")->close();
            return;
        }

        foreach ($paths as $path) {
            $file_path = $this->resolvePath($path);

            // 删除文件或文件夹
            $result = is_file($file_path)
                ? unlink($file_path)
                : (is_dir($file_path) && FileSystem::rrmdir($file_path));

            if (!$result) {
                $type = is_dir($file_path) ? '文件夹' : '文件';
                throw new DatastarAlertException("【{$path}】删除{$type}失败");
            }

            $ds->remove('#item-' . md5($path));
        }

        $ds->script('initTableCheckAll()');
        $ds->close();
    }

    public function dialog(): void
    {
        $ds = datastar();
        $path = get('path');

        // 优先处理单个文件，否则获取批量选择的路径
        $paths = $path ? [$path] : (post('paths') ?: []);

        if (!$paths) {
            $ds->script("sp.toast.info('未选择任何文件或文件夹', {position:'top-center'})")->close();
            return;
        }

        $dirs = $files = [];

        foreach ($paths as $path) {
            $file_path = $this->resolvePath($path);
            if (is_file($file_path)) {
                $files[] = $path;
            } elseif (is_dir($file_path)) {
                $dirs[] = $path;
            }
        }

        // 生成文件夹确认列表
        $dir_list = '';
        if ($dirs) {
            $dir_list = '<li class="flex items-center gap-2 text-gray-500">
                <input type="checkbox" class="checkbox check-all">
                请勾选确认需要删除的文件夹
            </li>';

            foreach ($dirs as $index => $dir) {
                $value = e(urldecode($dir));
                $dir_list .= <<<HTML
                <li>
                    <div class="field field-horizontal gap-2">
                        <input type="checkbox" name="paths[]" value="{$value}" class="checkbox" id="delete-folder-checkbox-{$index}">
                        <label class="label" for="delete-folder-checkbox-{$index}">{$value}</label>
                    </div>
                </li>
                HTML;
            }
        }

        // 生成文件确认列表
        $file_list = '';
        if ($files) {
            $file_list = '<li class="text-gray-500 ' . ($dir_list ? 'mt-3' : '') . '">请确认需要删除的文件</li>';
            foreach ($files as $file) {
                $value = e(urldecode($file));
                $file_list .= <<<HTML
                <li>
                    {$value}
                    <input name="paths[]" type="hidden" value="{$value}">
                </li>
                HTML;
            }
        }

        // 构建删除确认对话框
        $html = <<<HTML
        <dialog id="DeleteDialog" class="dialog" role="alertdialog" data-sp-static>
            <form class="dialog-panel" data-on:submit="@post('/admin/files/delete',{contentType:'form'})">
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

    // 解析真实路径，防止通过 ../ 或符号链接访问 files 目录以外的文件。
    private function resolvePath(string $path): string
    {
        $base = realpath(public_path('files'));

        if (!$base) {
            throw new DatastarAlertException('文件目录不存在');
        }

        $file = realpath($base . DIRECTORY_SEPARATOR . urldecode($path));

        if (!$file || ($file !== $base && !str_starts_with($file, $base . DIRECTORY_SEPARATOR))) {
            throw new DatastarAlertException("非法文件路径：【{$path}】");
        }

        return $file;
    }
}
