<?php

namespace app\admin\controller\site;

use app\exception\DatastarToastException;
use support\Request;
use support\Response;

class Index
{
    public function index(Request $request): Response
    {
        $name = get('name', 'text', 'info');

        // 站点信息
        $site = array_filter(
            db()->table('site')->where('state', 1)->pluck('value', 'name')->toArray()
        );

        $view = view2();
        $view->assign('name', $name);
        $view->assign('site', $site);

        return $view->display('site/index');
    }

    public function save(Request $request): void
    {
        $site = $request->post();

        // 域名结尾自动加斜杠
        foreach (['domain', 'domain2'] as $name) {
            if (!empty($site[$name])) {
                $site[$name] = rtrim($site[$name], '/') . '/';
            }
        }

        // 添加更新时间
        $site['timestamp'] = time();
        // 保存站点数据
        foreach ($site as $name => $value) {
            // 名称是以下划线(_)开头的不保存
            if (!$name || stripos($name, '_') === 0) {
                continue;
            }

            if (is_array($value)) {
                $site[$name] = json_encode2($value);
            }
        }

        foreach ($site as $name => $value) {
            if (!db()->table('site')->updateOrInsert(['name' => $name], ['value' => $value])) {
                throw new DatastarToastException("保存失败：$name");
            }
        }

        $ds = datastar();
        $ds->script("sp.toast.success('保存成功')");
        $ds->close();
    }

    public function saveWebapp(Request $request): void
    {
        $site = $request->post();

        $site['manifest']['display'] = 'standalone';
        $site['manifest']['oriention'] = 'landscape';
        $site['manifest']['icons'] = [
            [
                'src' => 'icons/icon-192.png',
                'sizes' => '192x192',
                'type' => 'image/png'
            ],
            [
                'src' => 'icons/icon-512.png',
                'sizes' => '512x512',
                'type' => 'image/png'
            ]
        ];

        unset($site['manifest']['icon']);

        // 写入文件
        $content = json_encode($site['manifest'], JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
        if (file_put_contents(public_path('manifest/manifest.json'), $content) === false) {
            throw new DatastarToastException('写入文件失败：manifest/manifest.json');
        }

        $this->save($request);
    }
}
