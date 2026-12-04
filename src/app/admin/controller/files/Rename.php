<?php

namespace app\admin\controller\files;

use app\exception\DatastarAlertException;
use app\exception\DatastarToastException;
use support\Request;
use Symfony\Component\Filesystem\Filesystem;

class Rename
{
    public function index(Request $request): void
    {
        $curdir = post('curdir', 'filepath');
        $oldname = post('oldname', 'filename');
        $newname = post('newname', 'filename');

        if ($oldname === $newname) {
            throw new DatastarToastException('未重命名');
        }

        if (!$oldname || !$newname || basename($oldname) !== $oldname || basename($newname) !== $newname) {
            throw new DatastarAlertException('无效名称');
        }

        $fullpath = $this->resolvePath($curdir);
        $oldpath = $fullpath . DIRECTORY_SEPARATOR . $oldname;
        $newpath = $fullpath . DIRECTORY_SEPARATOR . $newname;

        if (!file_exists($oldpath)) {
            throw new DatastarAlertException('原文件不存在');
        }

        if (file_exists($newpath)) {
            throw new DatastarAlertException("【{$newname}】文件在当前目录已存在");
        }

        try {
            (new Filesystem())->rename($oldpath, $newpath);
        } catch (\Throwable $e) {
            throw new DatastarAlertException('重命名失败：' . $e->getMessage());
        }

        $ds = datastar();
        $ds->event('reload', [], '#table');
        $ds->close();
    }

    public function dialog(): void
    {
        $ds = datastar();
        $curdir = filter($ds->getSignals('curdir'), 'filepath');
        $oldname = get('oldname', 'filename');

        $html = <<<HTML
        <dialog id="RenameDialog" class="dialog" data-sp-static>
            <form class="dialog-panel" data-on:submit="@post('/admin/files/rename',{contentType:'form'})">
                <div class="dialog-content">
                    <div class="field">
                        <label class="label">重命名</label>
                        <input class="input" name="newname" value="$oldname" required/>
                    </div>
                </div>
                <div class="dialog-footer">
                    <input type="hidden" name="curdir" value="$curdir">
                    <input type="hidden" name="oldname" value="$oldname">
                    <button type="button" class="btn btn-outline" data-sp-dismiss>取消</button>
                    <button type="submit" class="btn" data-sp-dismiss>确认</button>
                </div>
            </form>
        </dialog>
        HTML;

        $ds->replace($html, '#RenameDialog');
        $ds->script('sp.dialog(document.querySelector("#RenameDialog")).show()');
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