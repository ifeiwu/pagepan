<?php

namespace app\admin\controller\files;

abstract class Base
{
    protected string $root;

    final public function __construct()
    {
        $this->root = realpath(public_path('files'));

        if (!$this->root || !is_dir($this->root)) {
            throw new \RuntimeException('根目录不存在：/files');
        }
    }

    /**
     * 验证相对路径，禁止绝对路径、路径穿越及非法文件名
     */
    protected function validPath(string $path, bool $allowEmpty = false): bool
    {
        $path = $this->normalizePath($path);
        $path = str_replace('\\', '/', $path);

        if ($path === '') {
            return $allowEmpty;
        }

        if (
            str_contains($path, "\0")
            || str_starts_with($path, '/')
            || preg_match('/^[a-zA-Z]:/', $path)
            || preg_match('/[\x00-\x1F<>:"|?*]/', $path)
        ) {
            return false;
        }

        foreach (explode('/', $path) as $segment) {
            if ($segment === '' || $segment === '.' || $segment === '..') {
                return false;
            }
        }

        return true;
    }

    /**
     * 检查路径是否位于文件根目录内
     */
    protected function isInsideRoot(string $path): bool
    {
        return $path === $this->root
            || str_starts_with($path, $this->root . DIRECTORY_SEPARATOR);
    }

    /**
     * 获取安全的目标路径（允许目标文件尚不存在）
     */
    protected function targetPath(string $path): string
    {
        $path = ltrim($path, '/');
        if (!$this->validPath($path)) {
            throw new \InvalidArgumentException("非法文件路径：【{$path}】");
        }

        $current = $this->root;
        $segments = explode('/', str_replace('\\', '/', $path));

        foreach ($segments as $i => $segment) {
            $current .= DIRECTORY_SEPARATOR . $segment;

            // 禁止通过符号链接访问其他位置
            if (is_link($current)) {
                throw new \InvalidArgumentException("不允许访问符号链接：【{$path}】");
            }

            if (file_exists($current)) {
                $real = realpath($current);

                if (!$real || !$this->isInsideRoot($real)) {
                    throw new \InvalidArgumentException("非法文件路径：【{$path}】");
                }

                // 中间路径必须是目录
                if ($i < count($segments) - 1 && !is_dir($real)) {
                    throw new \InvalidArgumentException("目录不存在：【{$path}】");
                }

                $current = $real;
            }
        }

        return $current;
    }

    /**
     * 获取已存在文件或目录的真实路径
     */
    protected function resolvePath(string $path): string
    {
        $path = $this->normalizePath($path);
        $file = $this->targetPath($path);
        $real = realpath($file);

        if (!$real || !$this->isInsideRoot($real)) {
            throw new \InvalidArgumentException("文件不存在或路径非法：【{$path}】");
        }

        return $real;
    }

    /**
     * 规范化相对路径
     */
    protected function normalizePath(string $path): string
    {
        return rawurldecode($path);
    }
}