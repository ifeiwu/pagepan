<?php

define('ROOT_PATH', dirname(__DIR__));

require ROOT_PATH . '/vendor/autoload.php';
require ROOT_PATH . '/support/bootstrap.php';

use support\Log;
use support\FileSystem;
use HeadlessChromium\Page;
use HeadlessChromium\BrowserFactory;
use HeadlessChromium\Clip;

$host = rtrim($argv[1] ?? '', '/');
$page_path = trim($argv[2] ?? '', '/');

if (!$host || str_contains($page_path, '..')) {
    exit(1);
}

$page_url = "$host/$page_path";

$browser = null;

try {
    $browser = (new BrowserFactory())->createBrowser([
        'windowSize' => [1040, 768],
        'headless' => true,
        'enableImages' => true,
        'disableNotifications' => true,
        'noProxyServer' => true,
    ]);

    $page = $browser->createPage();
    $page->addPreScript("
        document.addEventListener('DOMContentLoaded', () => {
            document.body.style.fontFamily = 'system-ui, -apple-system, Tahoma, Arial, PingFang SC, Hiragino Sans GB, Microsoft YaHei, sans-serif';
        });
    ");
    $page->navigate($page_url)->waitForNavigation(Page::NETWORK_IDLE, 20000);

    // 等待加载生成骨架文件
//    $page->addScriptTag([
//        'url' => '/assets/js/skeleton.js'
//    ])->waitForResponse();

    // 隐藏滚动条
    $page->evaluate('
        const style = document.createElement("style");
        style.textContent = `
            html {
                scrollbar-width: none !important;
            }
            html::-webkit-scrollbar,
            body::-webkit-scrollbar {
                display: none !important;
                width: 0 !important;
                height: 0 !important;
            }
        `;
        document.head.appendChild(style);
    ');

    // 获取 body 第一个子元素内容块的位置和尺寸
    $rect = $page->evaluate('(() => {
        const block = document.querySelector("body > [data-block-path]");
        const container = block.querySelector("div");
        const r = container.getBoundingClientRect();

        return {
            path: block.dataset.blockPath,
            x: r.x,
            y: r.y,
            width: r.width,
            height: r.height
        };
    })()')->getReturnValue();

    if (!$rect || $rect['width'] <= 0 || $rect['height'] <= 0) {
        throw new \Exception('未找到可截图的元素');
    }

    $file_path = base_path("storage/repository/customize/blocks/{$rect['path']}/cover.webp");

    $save_path = dirname($file_path);
    if (!FileSystem::rmkdir($save_path)) {
        throw new \Exception("目录创建失败: {$save_path}");
    }

    $page->screenshot([
        'captureBeyondViewport' => true,
        'clip' => new Clip(
            $rect['x'],
            $rect['y'],
            $rect['width'],
            $rect['height']
        ),
        'format' => 'webp',
        'quality' => 90,
        'optimizeForSpeed' => false,
    ])->saveToFile($file_path);
    
} catch (\Throwable $e) {
    Log::error('截图任务执行失败', [
        'message' => $e->getMessage(),
        'file' => $e->getFile(),
        'line' => $e->getLine(),
        'trace' => $e->getTraceAsString(),
    ]);

    exit(1);
} finally {
    $browser?->close();
}
