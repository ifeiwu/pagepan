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

    // 检查重复文件
    public function check(Request $request)
    {
        $data = json_decode($request->rawBody(), true) ?: [];
        $paths = $data['paths'] ?? [];

        $duplicates = [];

        foreach ($paths as $path) {
            $path = $this->safePath($path);

            if (is_file($this->root . DIRECTORY_SEPARATOR . str_replace('/', DIRECTORY_SEPARATOR, $path))) {
                $duplicates[] = $path;
            }
        }

        return json([
            'duplicates' => $duplicates
        ]);
    }

    // 上传单个文件
    public function index(Request $request)
    {
        $file = $request->file('file');
        $path = $this->safePath($request->post('path'));
        $overwrite = $request->post('overwrite') === '1';

        if (!$file || !$file->isValid()) {
            return json(['message' => '无效文件'], 400);
        }

        $target = $this->root . DIRECTORY_SEPARATOR
            . str_replace('/', DIRECTORY_SEPARATOR, $path);

        // 不允许覆盖已有文件
        if (is_file($target) && !$overwrite) {
            return json(['message' => '文件已经存在'], 409);
        }

        // 创建目录
        $directory = dirname($target);

        if (!is_dir($directory)) {
            mkdir($directory, 0755, true);
        }

        // 保存文件
        $file->move($target);

        return json([
            'success' => true,
            'path' => $path
        ]);
    }

    // 校验文件相对路径
    protected function safePath(string $path): string
    {
        $path = str_replace('\\', '/', $path);

        if (
            $path === '' ||
            str_starts_with($path, '/') ||
            preg_match('/[\x00-\x1f:]/', $path) ||
            preg_match('#(^|/)\.\.?(/|$)#', $path)
        ) {
            throw new \InvalidArgumentException('无效文件路径');
        }

        return $path;
    }
}