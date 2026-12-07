<?php

namespace app\admin\controller\builder\page;

use support\Response;

/**
 * 页面内容块保存控制器。
 */
class SaveDesignBlocks
{
    public function index(): Response
    {
        $db = db();
        $page_id = post('page_id', 'int');

        $page = $db->table('page')->where('id', '=', $page_id)->first();
        if (empty($page)) {
            return json_error('获取页面失败');
        }

        try {
            $db->transaction(function () use ($db, $page_id) {
                $blocks = post('blocks', 'array');
                foreach ($blocks as $block) {
                    $res = $db->table('page_block')
                        ->where('id', $block['id'])
                        ->where('type', '')
                        ->update([
                            'content' => $block['content'],
                            'updated' => date('Y-m-d H:i:s')
                    ]);

                    if ($res === 0) {
                        throw new \RuntimeException('保存页面失败');
                    }
                }
            });

            return json_success('ok');
        } catch (\Throwable $ex) {
            return json_error($ex->getMessage());
        }
    }
}