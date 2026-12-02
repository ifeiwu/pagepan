<?php

namespace app\admin\controller\files;

use app\exception\DatastarAlertException;
use support\Request;
use support\Response;

class Create
{
    public function folderDialog(): void
    {
        $ds = datastar();
        $curdir = htmlspecialchars($ds->getSignals('curdir'), ENT_QUOTES, 'UTF-8');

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
                        <input class="input" name="newdir" required/>
                    </div>
                </div>
                <div class="dialog-footer">
                    <input type="hidden" name="curdir" value="$curdir">
                    <button type="button" class="btn btn-outline" data-sp-dismiss>取消</button>
                    <button type="submit" class="btn">确认</button>
                </div>
            </form>
        </dialog>
        HTML;

        $ds->replace($html, '#CreateFolderDialog');
        $ds->script('sp.dialog(document.querySelector("#CreateFolderDialog")).show()');
        $ds->close();
    }

    public function fileDialog(): void
    {
        $ds = datastar();
        $curdir = htmlspecialchars($ds->getSignals('curdir'), ENT_QUOTES, 'UTF-8');

        $html = <<<HTML
        <dialog id="CreateFileDialog" class="dialog" data-sp-static>
            <form class="dialog-panel" data-on:submit="@post('/admin/files/create/file',{contentType:'form'})">
                <div class="dialog-header">
                    <h2 class="dialog-title">创建空白文件</h2>
                </div>
                <div class="dialog-content">
                    <div class="field">
                        <label class="label">文件名称</label>
                        <input class="input" name="newname" required/>
                    </div>
                </div>
                <div class="dialog-footer">
                    <input type="hidden" name="curdir" value="$curdir">
                    <button type="button" class="btn btn-outline" data-sp-dismiss>取消</button>
                    <button type="submit" class="btn">确认</button>
                </div>
            </form>
        </dialog>
        HTML;

        $ds->replace($html, '#CreateFileDialog');
        $ds->script('sp.dialog(document.querySelector("#CreateFileDialog")).show()');
        $ds->close();
    }

    public function folder(Request $request): Response
    {
        $curdir = post('curdir');
        $newdir = trim(post('newdir'));

        if (!$newdir) {
            throw new DatastarAlertException('无效名称');
        }

        $segments = $this->parsePath($newdir);
        $path = $this->resolveDirectory($curdir);

        // 逐级创建目录，并检查每一级是否存在符号链接
        foreach ($segments as $i => $segment) {
            $path .= DIRECTORY_SEPARATOR . $segment;

            if (is_link($path)) {
                throw new DatastarAlertException('不允许通过符号链接创建目录');
            }

            if (file_exists($path)) {
                if (!is_dir($path) || $i === array_key_last($segments)) {
                    throw new DatastarAlertException("【{$newdir}】文件夹已存在");
                }

                $this->assertInsideRoot($path);
                continue;
            }

            if (!mkdir($path, 0775)) {
                throw new DatastarAlertException('创建文件夹失败');
            }

            $this->assertInsideRoot($path);
        }

        return $this->success('CreateFolderDialog');
    }

    public function file(Request $request): Response
    {
        $curdir = post('curdir');
        $newname = trim(post('newname'));

        // 文件名只能是单个路径段，不允许创建多级文件
        $segments = $this->parsePath($newname);

        if (count($segments) !== 1) {
            throw new DatastarAlertException('无效文件名');
        }

        $path = $this->resolveDirectory($curdir) . DIRECTORY_SEPARATOR . $segments[0];

        if (file_exists($path) || is_link($path)) {
            throw new DatastarAlertException("【{$newname}】文件已存在");
        }

        // x 模式以独占方式创建，避免覆盖已有文件
        $file = @fopen($path, 'x');

        if ($file === false) {
            throw new DatastarAlertException('创建文件失败');
        }

        fclose($file);

        return $this->success('CreateFileDialog');
    }

    /**
     * 获取 files 根目录
     */
    private function rootPath(): string
    {
        $root = realpath(public_path('files'));

        if ($root === false || !is_dir($root)) {
            throw new DatastarAlertException('文件目录不存在');
        }

        return $root;
    }

    /**
     * 解析相对路径，拒绝绝对路径和非法路径段
     */
    private function parsePath(string $path): array
    {
        if ($path === '' || str_contains($path, "\0")) {
            throw new DatastarAlertException('无效路径');
        }

        // 统一 Windows 和 Unix 路径分隔符
        $path = str_replace('\\', '/', $path);

        if (str_starts_with($path, '/')) {
            throw new DatastarAlertException('不允许使用绝对路径');
        }

        $segments = explode('/', $path);

        foreach ($segments as $segment) {
            if ($segment === '' || $segment === '.' || $segment === '..'
                || preg_match('/[<>:"|?*\x00-\x1F]/', $segment)) {
                throw new DatastarAlertException('包含非法路径名称');
            }
        }

        return $segments;
    }

    /**
     * 验证当前目录，并确保所有路径均位于 files 根目录内
     */
    private function resolveDirectory(string $curdir): string
    {
        $root = $this->rootPath();
        $path = $root;

        if ($curdir === '') {
            return $root;
        }

        foreach ($this->parsePath($curdir) as $segment) {
            $path .= DIRECTORY_SEPARATOR . $segment;

            if (is_link($path) || !is_dir($path)) {
                throw new DatastarAlertException('目录不存在或路径无效');
            }

            $this->assertInsideRoot($path);
        }

        return $path;
    }

    /**
     * 检查真实路径是否仍在 files 根目录内
     */
    private function assertInsideRoot(string $path): void
    {
        $root = $this->rootPath();
        $real = realpath($path);

        if ($real === false) {
            throw new DatastarAlertException('路径无效');
        }

        $prefix = rtrim($root, DIRECTORY_SEPARATOR) . DIRECTORY_SEPARATOR;

        $valid = DIRECTORY_SEPARATOR === '\\'
            ? strncasecmp($real, $prefix, strlen($prefix)) === 0
            : str_starts_with($real, $prefix);

        if (!$valid && $real !== $root) {
            throw new DatastarAlertException('非法访问路径');
        }
    }

    /**
     * 创建成功后刷新列表并关闭对话框
     */
    private function success(string $dialog): Response
    {
        $ds = datastar();
        $ds->event('reload', [], '#table');
        $ds->script("sp.dialog(document.querySelector('#$dialog')).hide()");
        $ds->close();

        return response();
    }
}
