<?php

namespace app\admin\controller\builder\page;

use support\Response;

class Settings
{
    public function index(): Response
    {
        $block_id = get('block_id');

        $page_block = db()->table('page_block')->where('id', $block_id)->first(['id', 'path', 'setting']);
        $page_block->setting = $page_block->setting ? json_decode2($page_block->setting) : [];
        $page_block->settings = [];

        if ($page_block->path) {
            $settings_file = storage_path("repository/{$page_block->path}/settings.php");
            if (is_file($settings_file)) {
                $page_block->settings = include $settings_file;
            }
        }

        return json_success('ok', $page_block);
    }
}