<?php

namespace app\admin\controller\builder\page;

use support\Response;

class Setting
{
    public function save(): Response
    {
        $block_id = post('block_id');
        $name = post('name');
        $value = post('value');

        $db = db();
        $page_block = $db->table('page_block')->where('id', $block_id)->first(['setting']);

        $setting = $page_block->setting ? json_decode2($page_block->setting) : [];
        $setting[$name] = $value;

        if ($db->table('page_block')->where('id', $block_id)->update([
                'setting' => json_encode2($setting)
            ]) === 0) {
            return json_error('更新设置失败');
        }

        return json_success('ok');
    }
}