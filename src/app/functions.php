<?php

use Illuminate\Database\Connection;
use support\Dataset;
use support\DatasetItem;
use support\Datastar;
use support\View2;

function multi_app_path(string $path = ''): string
{
    return app_path(rtrim(request()->app . DIRECTORY_SEPARATOR . $path, DIRECTORY_SEPARATOR));
}

function storage_path(string $path = ''): string
{
    return base_path(rtrim('storage' . DIRECTORY_SEPARATOR . $path, DIRECTORY_SEPARATOR));
}

// post 请求
function post($name = null, $type = '*', $default = '')
{
    if (is_null($name)) {
        return request()->post();
    } else {
        return filter(request()->post($name, $default), $type);
    }
}

// get 请求
function get($name = null, $type = '*', $default = '')
{
    if (is_null($name)) {
        return request()->get();
    } else {
        return filter(request()->get($name, $default), $type);
    }
}

// 自定义视图
function view2(): View2
{
    return new View2();
}

function db(string $conn_name = 'default'): Connection
{
    return \support\Db::connection($conn_name);
}

function dataset(array $block = []): Dataset
{
    return new Dataset($block);
}

function dataset_item(array|object $item, array $block = []): DatasetItem
{
    return new DatasetItem($item, $block);
}

function datastar(array $headers = []): Datastar
{
    return new Datastar($headers);
}

function context($name, $data = null)
{
    if (func_num_args() === 1) {
        [$key, $field] = array_pad(explode('.', $name, 2), 2, null);
        $value = Webman\Context::get($key);

        return $field === null ? $value : (is_array($value) ? ($value[$field] ?? null) : ($value->$field ?? null));
    }

    Webman\Context::set($name, $data);
}

// 运行 PHP CLI 脚本
function run_script(string $filename, ...$args): array
{
    $script = base_path("scripts/$filename");

    $command = escapeshellarg(PHP_BINARY) . ' '
        . escapeshellarg($script);

    foreach ($args as $arg) {
        $command .= ' ' . escapeshellarg((string)$arg);
    }

    if (PHP_OS_FAMILY === 'Windows') {
        pclose(popen('start "" /B ' . $command . ' > NUL 2>&1', 'r'));
    } else {
        exec($command . ' > /dev/null 2>&1 &');
    }

    return $args;
}

// 购物车
/* function cart()
{
    return Cart::new(['cartMaxItem' => 0, 'itemMaxQuantity' => 99, 'useCookie' => false]);
} */

// 价格格式化
function price_format($number): string
{
    $price = number_format($number, 2, '.', ''); // 格式化为最多 2 位小数
    $price = rtrim($price, '0'); // 移除尾部的 0
    // 如果小数部分全部是 0，移除小数点
    return rtrim($price, '.');
}

// JSON 数组编码：默认不编码成 Unicode
function json_encode2(mixed $value, int $flags = 0, int $depth = 512): string
{
    $flags |= JSON_UNESCAPED_UNICODE;
    $json = \json_encode($value, $flags, $depth);
    if ($json === false) {
        throw new Exception(json_last_error_msg());
    }
    return $json;
}

// JSON 字符串解码：默认数组
function json_decode2(string $json, ?bool $associative = null, int $depth = 512, int $flags = 0): mixed
{
    $data = \json_decode($json, $associative ?? true, $depth, $flags);
    if ($data === null && json_last_error() !== JSON_ERROR_NONE) {
        throw new Exception(json_last_error_msg());
    }
    return $data;
}

// JSON 响应
function json_error(string $message = '', array $data = [], ...$params): \support\Response
{
    return json(array_merge(['code' => 1, 'message' => $message, 'data' => $data], ...$params));
}

function json_success(string $message = '', mixed $data = null, ...$params): \support\Response
{
    return json(array_merge(['code' => 0, 'message' => $message, 'data' => $data], ...$params));
}


/**
 * 类型转换与数据过滤函数
 *
 * @param mixed $value 要处理的值
 * @param string|callable $type 目标类型、正则表达式或回调
 * @param bool $trim 是否去除首尾空格（默认 true）
 * @return mixed
 */
function filter(mixed $value, string|callable $type = '*', bool $trim = true): mixed
{
    // 自定义回调
    if (is_callable($type)) {
        return $type($value);
    }

    // 处理 null
    if ($value === null) {
        return match ($type) {
            'int', 'integer', 'number' => 0,
            'float', 'double' => 0.0,
            'bool', 'boolean' => false,
            'string', 'text', 'plain', 'escape', 'html',
            'filename', 'filepath', 'keyword', 'username',
            'realname', 'alnum', 'alpha', 'upper', 'lower',
            'phone', 'ip', 'ipv4', 'ipv6', 'email', 'url' => '',
            'array' => [],
            'object' => (object)[],
            default => null,
        };
    }

    // 预处理
    if ($trim && is_string($value)) {
        $value = trim($value);
    }

    $string = is_scalar($value) ? (string)$value : '';

    return match ($type) {
        // 类型转换
        'int', 'integer' => filter_var($value, FILTER_VALIDATE_INT) !== false ? (int)$value : 0,
        'float', 'double' => filter_var($value, FILTER_VALIDATE_FLOAT) !== false ? (float)$value : 0.0,
        'bool', 'boolean' => filter_var($value, FILTER_VALIDATE_BOOLEAN, FILTER_NULL_ON_FAILURE) ?? false,
        'string' => $string,
        'array' => is_array($value) ? $value : (array)$value,
        'object' => is_object($value) ? $value : (object)$value,

        // 数字：仅保留数字
        'number' => preg_replace('/[^0-9]/', '', $string),

        // 字母数字
        'alnum' => preg_replace('/[^0-9a-zA-Z]/', '', $string),

        // 英文标识：字母、数字、下划线、横线
        'slug' => preg_replace('/[^A-Za-z0-9_-]/u', '', $string),

        // 仅字母
        'alpha' => preg_replace('/[^A-Za-z]/', '', $string),

        // 大写字母
        'upper' => preg_replace('/[^A-Z]/', '', $string),

        // 小写字母
        'lower' => preg_replace('/[^a-z]/', '', $string),

        // HTML 转义
        'escape', 'html' => htmlspecialchars($string, ENT_QUOTES | ENT_HTML5, 'UTF-8'),

        // 纯文本：去除 HTML 标签
        'text', 'plain' => strip_tags($string),

        // 中文姓名：仅保留汉字
        'realname' => preg_replace('/[^\p{Han}]/u', '', $string),

        // 用户名：中文、字母、数字、下划线、横线
        'username' => preg_replace('/[^\p{Han}A-Za-z0-9_-]/u', '', $string),

        // 安全文件名
        'filename' => rtrim(preg_replace('~[<>:"/\\\\|?*\x00-\x1F]~u', '', $string), ' .'),

        // 安全目录路径
        'filepath' => (function ($v) {
            $v = str_replace('\\', '/', $v);
            $parts = [];
            foreach (explode('/', $v) as $part) {
                $part = rtrim(preg_replace('~[<>:"|?*\x00-\x1F]~u', '', $part), ' .');
                if ($part === '' || $part === '.' || $part === '..') {
                    continue;
                }
                $parts[] = $part;
            }
            return implode('/', $parts);
        })($string),

        // 搜索关键字：去除 HTML 标签及首尾空格
        'keyword' => trim(strip_tags($string)),

        // URL：清理字符，不代表 URL 安全
        'url' => filter_var($string, FILTER_SANITIZE_URL),

        // Email：清理字符，不代表邮箱有效
        'email' => filter_var($string, FILTER_SANITIZE_EMAIL),

        // 中国手机号
        'phone' => (function ($v) {
            $v = preg_replace('/\D/', '', $v);
            return preg_match('/^1[3-9]\d{9}$/', $v) ? $v : '';
        })($string),

        // JSON：验证并解析，失败返回 null
        'json' => (function ($v) {
            if ($v === '') {
                return null;
            }

            $decoded = json_decode($v, true);
            return json_last_error() === JSON_ERROR_NONE ? $decoded : null;
        })($string),

        // IP 地址
        'ip' => filter_var($string, FILTER_VALIDATE_IP) !== false ? $string : '',

        // IPv4
        'ipv4' => filter_var($string, FILTER_VALIDATE_IP, FILTER_FLAG_IPV4) !== false ? $string : '',

        // IPv6
        'ipv6' => filter_var($string, FILTER_VALIDATE_IP, FILTER_FLAG_IPV6) !== false ? $string : '',

        // 自定义正则：匹配部分替换为空
        default => str_starts_with($type, '/') || str_starts_with($type, '~')
            ? (preg_replace($type, '', $string) ?? $string)
            : $value,
    };
}

// 获取类型的文字
function getTypeText($type): string
{
    $text = '其它';
    switch ($type) {
        case 'guide':
            $text = '引导';
            break;
        case 'home':
            $text = '主页';
            break;
        case 'inside':
            $text = '内页';
            break;
        case 'pro':
            $text = '专页';
            break;
        case 'graphic':
            $text = '图文';
            break;
        case 'layout':
            $text = '布局';
            break;
        case 'dataset':
            $text = '数据源';
            break;
        case '404':
            $text = '404';
            break;
    }
    return $text;
}

// 获取类型的颜色
function getTypeColor($type): string
{
    $color = '#f5fbff';
    switch ($type) {
        case 'guide':
            $color = '#fcfff5';
            break;
        case 'home':
            $color = '#f5f8ff';
            break;
        case 'pro':
            $color = '#fff5fe';
            break;
        case 'graphic':
            $color = '#f7fbfd';
            break;
        case 'layout':
            $color = '#fffaf5';
            break;
        case 'dataset':
            $color = '#eeffe7';
            break;
        case '404':
            $color = '#fff5f5';
            break;
    }
    return $color;
}
