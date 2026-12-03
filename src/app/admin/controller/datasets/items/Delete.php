<?php

namespace app\admin\controller\datasets\items;

use app\exception\DatastarAlertException;
use support\FileSystem;
use support\Request;

class Delete
{
    public function index(Request $request): void
    {
        $ds = datastar();
        $db = db();

        $dataset_id = post('dataset_id', 'int');
        $ids = post('ids', 'array', []);

        $dataset = $db->table('dataset')->where('id', $dataset_id)->first();
        if (!$dataset) {
            throw new DatastarAlertException('无效数据源');
        }

        if ($ids && $db->table($dataset->table)->whereIn('id', $ids)->delete()) {
            foreach ($ids as $id) {
                // 删除上传目录
                $upload_path = public_path("/files/dataset/$dataset_id/$id");
                if (is_dir($upload_path)) {
                    FileSystem::rrmdir($upload_path);
                }
            }

            // 重新加载表格数据
            $ds->event('reload', [], '#table');
        }

        $ds->close();
    }

    public function dialog(): void
    {
        $ds = datastar();
        $db = db();

        $dataset_id = get('dataset_id', 'int', null);
        $id = get('id', 'int', null);

        if ($id) {
            $ids = [$id];
        } else {
            $ids = post('ids');
        }

        $dataset = $db->table('dataset')->where('id', $dataset_id)->first();
        if (!$dataset) {
            throw new DatastarAlertException('无效数据源');
        }

        $items = $db->table($dataset->table)->whereIn('id', $ids)->get(['id', 'title']);

        $list = '';
        foreach ($items as $index => $item) {
            $title = e($item->title);
            $list .= <<<HTML
            <li>{$title}<input name="ids[]" type="hidden" value="{$item->id}"/></li>
            HTML;
        }

        $html = <<<HTML
        <dialog id="DeleteItemsDialog" class="dialog" role="alertdialog" data-sp-static>
            <form class="dialog-panel"
                  data-on:submit="@post('/admin/datasets/items/delete',{contentType:'form'})">
                <div class="dialog-header">
                    <h2 class="dialog-title">确定要删除吗？</h2>
                </div>
                <div class="dialog-content scrollbar-sm max-h-[50vh] overflow-y-auto">
                    <ul class="flex flex-col gap-1">
                        {$list}
                    </ul>
                </div>
                <div class="dialog-footer">
                    <input type="hidden" name="dataset_id" value="<?= $dataset_id ?>">
                    <button type="button" class="btn btn-outline" data-sp-dismiss autofocus>取消</button>
                    <button type="submit" class="btn btn-destructive" data-sp-dismiss>确认</button>
                </div>
            </form>
        </dialog>
        HTML;

        $ds->replace($html, '#DeleteItemsDialog');
        $ds->script("sp.dialog(document.querySelector('#DeleteItemsDialog')).show()");
        $ds->close();
    }
}