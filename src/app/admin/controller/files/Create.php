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
        $curdir = $ds->getSignals('curdir');

        $html = view2()->render('files/create-folder', ['curdir' => $curdir]);
        $ds->element($html);
        $ds->script('sp.dialog(document.querySelector("#CreateFolderDialog")).show()');
        $ds->close();
    }

    public function fileDialog(): void
    {
        $ds = datastar();
        $curdir = $ds->getSignals('curdir');

        $html = view2()->render('files/create-file', ['curdir' => $curdir]);
        $ds->element($html);
        $ds->script('sp.dialog(document.querySelector("#CreateFileDialog")).show()');
        $ds->close();
    }

    public function folder(Request $request): Response
    {
        $ds = datastar();

        $curdir = post('curdir');
        $newdir = trim(post('newdir'));
        $newdir = preg_replace('/[<>:"|?*]+/', '', $newdir);

        if (!$newdir) {
            throw new DatastarAlertException('无效名称');
        }

        $fullpath = public_path("files/$curdir/$newdir");
        if (is_dir($fullpath)) {
            throw new DatastarAlertException("【{$newdir}】文件夹已存在");
        }

        if (!mkdir($fullpath, 0775, true)) {
            throw new DatastarAlertException("创建文件夹失败");
        }

        $ds->close();
    }

    public function file(Request $request): Response
    {
        $ds = datastar();

        $curdir = post('curdir');
        $newname = trim(post('newname'));

        if (!$newname) {
            throw new DatastarAlertException('无效名称');
        }

        $fullpath = public_path("files/$curdir/$newname");
        if (is_file($fullpath)) {
            throw new DatastarAlertException("【{$newname}】文件已存在");
        }

        if (file_put_contents($fullpath, '') === false) {
            throw new DatastarAlertException("创建文件失败");
        }

        $ds->close();
    }
}