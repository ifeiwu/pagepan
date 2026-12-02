<?php

namespace app\admin\controller\files;

use support\Request;
use support\Response;

class Upload
{
    protected string $root;

    public function __construct()
    {
        $this->root = public_path('/files');
    }

    public function dialog(Request $request): void
    {
        // 初始化 Datastar 响应
        $ds = datastar();

        // 渲染编辑弹窗
        $html = view2()->render('files/upload-dialog', [
            'curdir' => $ds->getSignals('curdir')
        ]);

        // 更新页面内容并显示弹窗
        $ds->replace($html, '#UploadContainer');
        $ds->script('sp.dialog(document.querySelector("#upload-dialog")).show()');

        $ds->close();
    }

    // 检查重复文件
    public function check(Request $request): Response
    {
        $data = json_decode($request->rawBody(), true);

        if (!is_array($data) || !is_array($data['files'] ?? null)) {
            return json(['success' => false, 'message' => '无效请求']);
        }

        $duplicates = [];

        foreach ($data['files'] as $item) {
            $path = $item['path'] ?? '';

            if (!is_string($path) || !$this->validPath($path)) {
                return json(['success' => false, 'message' => '文件路径不合法：' . (string) $path]);
            }

            $target = $this->targetPath("{$data['curdir']}/$path");

            if (is_file($target)) {
                $duplicates[] = [
                    'path' => $path,
                    'existing_size' => filesize($target),
                    'incoming_size' => (int) ($item['size'] ?? 0)
                ];
            }
        }

        return json([
            'success' => true,
            'duplicates' => $duplicates
        ]);
    }

    // 上传单个文件
    public function file(Request $request): Response
    {
        $file = $request->file('file');
        $path = $request->post('path', '');
        $curdir = $request->post('curdir', '');
        $overwrite = $request->post('overwrite') === '1';

        if (!$file || !$this->validPath($path)) {
            return json(['success' => false, 'message' => '文件或路径无效']);
        }

        $target = $this->targetPath("$curdir/$path");

        // 已存在的文件不允许覆盖
        if (file_exists($target) && !$overwrite) {
            return json(['success' => false, 'message' => '文件已经存在']);
        }

        // 创建目录
        $directory = dirname($target);

        if (!is_dir($directory) && !mkdir($directory, 0755, true) && !is_dir($directory)) {
            return json(['success' => false, 'message' => '创建目录失败']);
        }

        // 保存文件
        try {
            $file->move($target);
        } catch (\Throwable $e) {
            return json(['success' => false, 'message' => '文件保存失败']);
        }

        return json(['success' => true]);
    }

    // 检查文件相对路径是否合法
    private function validPath(string $path): bool
    {
        $path = str_replace('\\', '/', $path);

        return $path !== ''
            && !str_contains($path, "\0")
            && !str_starts_with($path, '/')
            && !preg_match('/^[a-zA-Z]:/', $path)
            && !preg_match('#(^|/)(\.|\.\.)(/|$)#', $path);
    }

    // 获取安全的目标路径
    private function targetPath(string $path): string
    {
        return $this->root . DIRECTORY_SEPARATOR . str_replace('/', DIRECTORY_SEPARATOR, $path);
    }
}