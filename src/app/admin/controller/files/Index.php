<?php

namespace app\admin\controller\files;

use support\FileSystem;
use support\Request;
use support\Response;

class Index
{
    public function index(Request $request): Response
    {

        // 初始化视图实例
        $view = view2();

        // 将数据源数据分配给视图模板
        $view->assign([
        ]);

        // 渲染数据源管理首页模板并返回响应
        return $view->display('files/index');
    }

    public function usedSpace(Request $request): Response
    {
        $ds = datastar();

        $size = FileSystem::dirSize(public_path('/files'));
        $size = FileSystem::format($size);

        $ds->inner($size, '#used-space');
        $ds->close();
    }

}