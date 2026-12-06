<?php

namespace app\admin\controller\files;

use app\exception\DatastarToastException;
use support\Request;
use Symfony\Component\Filesystem\Filesystem;

class Rename extends Base
{
    /**
     * 执行重命名
     */
    public function index(Request $request): void
    {
        $curdir = trim(str_replace('\\', '/', post('curdir', 'filepath')), '/');
        $oldname = post('oldname', 'filename');
        $newname = post('newname', 'filename');

        if ($oldname === $newname) {
            throw new DatastarToastException('未重命名');
        }

        // 文件名必须是合法的单个路径片段
        foreach ([$oldname, $newname] as $name) {
            if (
                !is_string($name) || !$this->validPath($name)
                || str_contains($name, '/') || str_contains($name, '\\')
            ) {
                throw new DatastarToastException('无效文件名称');
            }
        }

        try {
            // 获取当前目录真实路径，根目录允许为空
            $directory = $curdir !== '' ? $this->resolvePath($curdir) : $this->root;

            if (!is_dir($directory)) {
                throw new DatastarToastException('当前目录不存在');
            }

            // 解析原文件真实路径，防止符号链接逃逸
            $oldpath = $this->resolvePath($curdir !== '' ? "$curdir/$oldname" : $oldname);

            if (!$this->isInsideRoot($oldpath)) {
                throw new DatastarToastException('原文件路径非法');
            }

            // 生成新文件路径
            $newpath = $directory . DIRECTORY_SEPARATOR . $newname;

            if (file_exists($newpath) || is_link($newpath)) {
                throw new DatastarToastException("【{$newname}】在当前目录已存在");
            }

            // 禁止覆盖已有文件
            (new Filesystem())->rename($oldpath, $newpath, false);
        } catch (\Throwable $e) {
            throw new DatastarToastException($e->getMessage());
        }

        $ds = datastar();
        $ds->event('reload', [], '#list-container');
        $ds->close();
    }

    /**
     * 显示重命名弹窗
     */
    public function dialog(): void
    {
        $ds = datastar();
        $curdir = filter($ds->getSignals('curdir'), 'filepath');
        $oldname = get('oldname', 'filename');

        $html = sprintf(
            <<<'HTML'
            <dialog id="RenameDialog" class="dialog" data-sp-static>
                <form class="dialog-panel" data-on:submit="@post('/admin/files/rename',{contentType:'form'})">
                    <div class="dialog-content">
                        <div class="field">
                            <label class="label">重命名</label>
                            <input class="input" name="newname" value="%s" required autofocus/>
                        </div>
                    </div>
                    <div class="dialog-footer">
                        <input type="hidden" name="curdir" value="%s">
                        <input type="hidden" name="oldname" value="%s">
                        <button type="button" class="btn btn-outline" data-sp-dismiss>取消</button>
                        <button type="submit" class="btn" data-sp-dismiss>确认</button>
                    </div>
                </form>
            </dialog>
            HTML,
            e($oldname),
            e($curdir),
            e($oldname)
        );

        $ds->replace($html, '#RenameDialog');
        $ds->script('sp.dialog(document.querySelector("#RenameDialog")).show()');
        $ds->close();
    }
}