<?php
/**
 * This file is part of webman.
 *
 * Licensed under The MIT License
 * For full copyright and license information, please see the MIT-LICENSE.txt
 * Redistributions of files must retain the above copyright notice.
 *
 * @author    walkor<walkor@workerman.net>
 * @copyright walkor<walkor@workerman.net>
 * @link      http://www.workerman.net/
 * @license   http://www.opensource.org/licenses/mit-license.php MIT License
 */

use Webman\Route;
use support\Request;
use support\Response;

// 图片占位符
Route::any('/imgph/bg', [app\controller\Imgph::class, 'bg']);
Route::any('/imgph/block', [app\controller\Imgph::class, 'block']);

// 内容块实现其它功能 post 请求
Route::post('/page-block/{action:\w+}/{id:\w+}', function (Request $request, string $action, string $id) {
    $block = (array)db()->table('page_block')->where('id', $id)->first(['id', 'repo', 'path', 'setting']);

    if ($block['setting']) {
        $block['setting'] = json_decode2($block['setting']);
    }
    
    $param = $request->all();
    $param['block'] = $block;

    $callback = require storage_path("repository/{$block['repo']}/{$block['path']}/$action.php");

    return $callback($param);
});

// 自定义页面请求
$exclude = 'admin|api|assets|data';

Route::group('/{path:(?!(?:' . $exclude . ')(?:/|$))(?!.*\.[^/]+$).*}', function () {

    Route::get('/id/{id:\d+}', function (Request $request) {
        return page_main($request);
    });

    Route::get('/category/{cid:\d+}', function (Request $request) {
        return page_main($request);
    });

    Route::get('/category/{cid:\w+}/page/{page:\d+}', function (Request $request) {
        return page_main($request);
    });

    Route::get('/tag/{tag:\w+}', function (Request $request) {
        return page_main($request);
    });

    Route::get('/search/{search:\w+}', function (Request $request) {
        return page_main($request);
    });

    Route::get('', function (Request $request) {
        return page_main($request);
    });
});

function page_main(Request $request): Response
{
    $db = db();
    $route_path = $request->route->param('path', '');

    // 指定页面别名
    if ($route_path) {
        $page = $db->table('page')->where([['state', '=', 1], ['path', '=', $route_path]])->first();
    }
    // 未指定页面别名自动寻找页面
    else {
        $page = $db->table('page')->where([['state', '=', 1], ['type', '=', 'guide']])->first(); // 引导页
        if (!$page) {
            $page = $db->table('page')->where([['state', '=', 1], ['type', '=', 'home']])->first(); // 首页
        }
        // 专页
        if (!$page) {
            // 查询专页首页，别名可以是空字符串或 index
            $page = $db->table('page')->where([['state', '=', 1], ['type', '=', 'pro'], ['path', 'IN', ['index', '']]])->first();
            $page['path'] = 'index';
        }
    }

    if (!$page) {
        return not_found();
    }

    $page = (array)$page;
    $page_path = "page/" . ($page['path'] ?: 'index');
    $page_file = app_path("view/{$page_path}.phtml");
    if (!is_file($page_file)) {
        if ($request->expectsJson()) {
            return json(['code' => 404, 'msg' => '404 not found']);
        }
        return response()->withStatus(404);
    }

    // 站点信息
    $site = array_filter(
        $db->table('site')->where('state', 1)->pluck('value', 'name')->toArray()
    );

    $view = view2();
    $view->setExtensionName('.phtml');
    $view->assign('site', $site);
    $view->assign('seo', []);
    $view->assign('pagevar', [
        'root_url' => '',
        'base_url' => '',
        'domain' => $request->host(),
        'domain3' => '',
        'timestamp' => $site['timestamp'],
    ]);

    context('site', $site);
    context('page', $page);

    $params = $request->route->param();
    context('route', [
        'path' => $route_path,
        'id' => $params['id'] ?? '',
        'cid' => $params['cid'] ?? 'all',
        'tag' => $params['tag'] ?? '',
        'search' => $params['search'] ?? '',
        'page' => $params['page'] ?? 1
    ]);

    $layout_path = $page['layout'];
    // 使用页面布局
    if ($layout_path) {
        $layout_path = app_path("view/layout/{$layout_path}.phtml");
        $layout_content = file_get_contents($layout_path);
        $page_content = $view->render($page_path);
        // 默认页面内容，表示页面有些内容块没有添加布局属性，如: <div layout-content></div>
        if ($page_content) {
            $view->addSection('content', $page_content);
        }
        // 页面内容添加到布局页面
        $page_content = $view->parse($layout_content);
    }
    else {
        $page_content = $view->render($page_path);
    }

    // 页面内容添加到页面框架布局
    if ($page_content) {
        $view->addSection('content', $page_content);
    }

    return response($view->render('layout/frame'));
}
