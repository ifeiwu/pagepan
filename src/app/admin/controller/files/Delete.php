<?php

namespace app\admin\controller\files;

use app\exception\DatastarToastException;
use support\FileSystem;
use support\Request;

class Delete extends Base
{
    /**
     * 执行删除
     */
    public function index(Request $request): void
    {
        $ds = datastar();
        $paths = $this->normalizePaths(post('paths'));

        if (!$paths) {
            throw new DatastarToastException('未选择任何文件或文件夹');
        }

        foreach ($paths as $path) {
            try {
                $file = $this->resolvePath($path);
                $isDir = is_dir($file);

                // 只允许删除普通文件和目录
                $result = is_file($file)
                    ? unlink($file)
                    : ($isDir ? FileSystem::rrmdir($file) : false);

                if (!$result) {
                    throw new DatastarToastException('删除失败');
                }
            } catch (\Throwable $e) {
                throw new \RuntimeException("【{$path}】删除失败：" . $e->getMessage());
            }

            $ds->remove('#item-' . md5($path));
        }

        $ds->script('initTableCheckAll()')->close();
    }

    /**
     * 删除确认弹窗
     */
    public function dialog(): void
    {
        $ds = datastar();
        $path = get('path');

        // 优先处理单个文件，否则获取批量选择的路径
        $paths = $this->normalizePaths(
            is_string($path) && $path !== '' ? [$path] : post('paths')
        );

        if (!$paths) {
            throw new DatastarToastException('未选择任何文件或文件夹');
        }

        $dirs = $files = [];

        foreach ($paths as $path) {
            try {
                $file = $this->resolvePath($path);
            } catch (\Throwable $e) {
                throw new \RuntimeException('文件或文件夹不存在或路径无效');
            }

            if (is_file($file)) {
                $files[] = $path;
            } elseif (is_dir($file)) {
                $dirs[] = $path;
            }
        }

        if (!$dirs && !$files) {
            throw new DatastarToastException('没有可删除的文件或文件夹');
            return;
        }

        // 文件夹需要手动勾选确认
        $dirList = '';

        if ($dirs) {
            $dirList = '<li class="flex items-center gap-2 text-gray-500">
                <input type="checkbox" class="checkbox check-all">
                请勾选确认需要删除的文件夹
            </li>';

            foreach ($dirs as $index => $dir) {
                $value = e($dir);

                $dirList .= <<<HTML
                <li>
                    <div class="field field-horizontal gap-2">
                        <input type="checkbox" name="paths[]" value="{$value}" class="checkbox" id="delete-folder-checkbox-{$index}">
                        <label class="label" for="delete-folder-checkbox-{$index}">{$value}</label>
                    </div>
                </li>
                HTML;
            }
        }

        // 普通文件默认加入删除列表
        $fileList = '';

        if ($files) {
            $fileList = '<li class="text-gray-500 ' . ($dirList ? 'mt-3' : '') . '">请确认需要删除的文件</li>';

            foreach ($files as $file) {
                $value = e($file);

                $fileList .= <<<HTML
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
                        {$dirList}
                        {$fileList}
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

    /**
     * 整理并验证待处理的相对路径
     */
    private function normalizePaths(mixed $paths): array
    {
        if (!is_array($paths)) {
            return [];
        }

        $result = [];

        foreach ($paths as $path) {
            if (!is_string($path)) {
                throw new DatastarToastException('文件路径不合法');
            }

            $path = $this->normalizePath($path);

            if (!$this->validPath($path)) {
                throw new DatastarToastException('文件路径不合法');
            }

            $result[] = $path;
        }

        // 去重，并优先处理父目录，避免重复删除子文件
        $result = array_values(array_unique($result));
        usort($result, fn($a, $b) => substr_count($a, '/') <=> substr_count($b, '/'));

        $filtered = [];

        foreach ($result as $path) {
            foreach ($filtered as $parent) {
                if (str_starts_with($path, rtrim($parent, '/') . '/')) {
                    continue 2;
                }
            }

            $filtered[] = $path;
        }

        return $filtered;
    }
}