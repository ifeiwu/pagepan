<?php

namespace app\admin\controller\files;

use app\exception\DatastarToastException;
use support\Request;
use support\Response;

class Create extends Base
{
    /**
     * 创建文件夹对话框
     */
    public function folderDialog(): void
    {
        $ds = datastar();
        $curdir = (string) filter($ds->getSignals('curdir'), 'filepath');

        // 验证当前目录
        $this->currentDirectory($curdir);

        $html = <<<HTML
        <dialog id="CreateFolderDialog" class="dialog" data-sp-static>
            <form class="dialog-panel" data-on:submit="@post('/admin/files/create/folder',{contentType:'form'})">
                <div class="dialog-header">
                    <h2 class="dialog-title">创建文件夹</h2>
                    <p class="dialog-description">支持多级目录创建，如：abc/123</p>
                </div>
                <div class="dialog-content">
                    <div class="field">
                        <label class="label">目录名称</label>
                        <input class="input" name="newdir" maxlength="255" required/>
                    </div>
                </div>
                <div class="dialog-footer">
                    <input type="hidden" name="curdir" value="{$curdir}">
                    <button type="button" class="btn btn-outline" data-sp-dismiss>取消</button>
                    <button type="submit" class="btn" data-sp-dismiss>确认</button>
                </div>
            </form>
        </dialog>
        HTML;

        $ds->replace($html, '#CreateFolderDialog');
        $ds->script('sp.dialog(document.querySelector("#CreateFolderDialog")).show()');
        $ds->close();
    }

    /**
     * 创建文件对话框
     */
    public function fileDialog(): void
    {
        $ds = datastar();
        $curdir = (string) filter($ds->getSignals('curdir'), 'filepath');

        $this->currentDirectory($curdir);

        $html = <<<HTML
        <dialog id="CreateFileDialog" class="dialog" data-sp-static>
            <form class="dialog-panel" data-on:submit="@post('/admin/files/create/file',{contentType:'form'})">
                <div class="dialog-header">
                    <h2 class="dialog-title">创建空白文件</h2>
                </div>
                <div class="dialog-content">
                    <div class="field">
                        <label class="label">文件名称</label>
                        <input class="input" name="newname" maxlength="255" required/>
                    </div>
                </div>
                <div class="dialog-footer">
                    <input type="hidden" name="curdir" value="{$curdir}">
                    <button type="button" class="btn btn-outline" data-sp-dismiss>取消</button>
                    <button type="submit" class="btn" data-sp-dismiss>确认</button>
                </div>
            </form>
        </dialog>
        HTML;

        $ds->replace($html, '#CreateFileDialog');
        $ds->script('sp.dialog(document.querySelector("#CreateFileDialog")).show()');
        $ds->close();
    }

    /**
     * 创建文件夹，支持多级目录
     */
    public function folder(Request $request): Response
    {
        $curdir = post('curdir', 'filepath');
        $newdir = post('newdir', 'filepath');

        if (!is_string($curdir) || !is_string($newdir) || !$this->validPath($newdir)) {
            throw new DatastarToastException('无效目录名称');
        }

        $target = $this->targetPath($curdir === '' ? $newdir : "$curdir/$newdir");

        // 最终目录不能已经存在
        if (file_exists($target)) {
            throw new DatastarToastException("【{$newdir}】文件夹已存在");
        }

        // 递归创建目录，允许中间目录已经存在
        if (!mkdir($target, 0775, true) && !is_dir($target)) {
            throw new DatastarToastException('创建文件夹失败');
        }

        // 再次验证创建后的真实路径
        $relative = $curdir === '' ? $newdir : "$curdir/$newdir";
        $created = $this->resolvePath($relative);

        if (!is_dir($created)) {
            throw new DatastarToastException('创建文件夹失败');
        }

        return $this->success();
    }

    /**
     * 创建空白文件
     */
    public function file(Request $request): Response
    {
        $curdir = post('curdir', 'filepath');
        $newname = post('newname', 'filename');

        if (!is_string($curdir) || !is_string($newname) || !$this->validPath($newname)) {
            throw new DatastarToastException('无效文件名');
        }

        // 文件名只能是单个路径段
        if (str_contains($newname, '/')) {
            throw new DatastarToastException('无效文件名');
        }

        $path = $this->targetPath($curdir === '' ? $newname : "$curdir/$newname");

        // x 模式以独占方式创建，不会覆盖已有文件
        $file = @fopen($path, 'x');

        if ($file === false) {
            throw new DatastarToastException('文件已存在或创建失败');
        }

        fclose($file);

        return $this->success();
    }

    /**
     * 验证当前目录并返回真实路径
     */
    private function currentDirectory(string $curdir): void
    {
        $curdir = str_replace('\\', '/', $curdir);
        $curdir = rtrim($curdir, '/');

        if (!$this->validPath($curdir, true)) {
            throw new DatastarToastException('当前目录路径无效');
        }

        if ($curdir === '') {
            return;
        }

        try {
            $path = $this->resolvePath($curdir);
        } catch (\Throwable $e) {
            throw new DatastarToastException('当前目录不存在或路径无效');
        }

        if (!is_dir($path)) {
            throw new DatastarToastException('当前目录不存在');
        }

    }

    /**
     * 创建成功后刷新列表
     */
    private function success(): Response
    {
        $ds = datastar();
        $ds->event('reload', [], '#list-container');
        $ds->close();

        return response();
    }
}