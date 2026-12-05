<?php

namespace app\admin\controller\builder;

use support\Request;
use support\Response;

class Index
{
    public function modal(Request $request): void
    {
        $page_id = $request->get('page_id');
        $edit_mode = request()->cookie('builder-edit-mode', 'design');

        $html = <<<HTML
        <ku-modal id="BuilderModal" style="--ku-border-radius:0;--ku-border-width: 0;--ku-body-spacing:0" no-header static-backdrop fullscreen hidden>
            <iframe src="/admin/builder/switch?edit_mode={$edit_mode}&page_id={$page_id}" class="w-full h-full"></iframe>
        </ku-modal>
        HTML;

        $ds = datastar();
        $ds->replace($html);
        $ds->script('BuilderModal.show()');
        $ds->close();
    }

    public function switch(Request $request): Response
    {
        $edit_mode = get('edit_mode', 'text', 'design');
        $page_id = get('page_id', 'int');

        $db = db();
        $page = $db->table('page')->where('id', $page_id)->first();
        $domain = $db->table('site')->where('name', 'domain')->value('value');

        $view = view2();
        $view->assign([
            'edit_mode' => $edit_mode,
            'domain' => $domain,
            'page' => $page,
            'page_url' => "{$domain}{$page->path}"
        ]);

        $response = $view->display("builder/$edit_mode");

        $response->cookie('builder-edit-mode', $edit_mode);

        return $response;
    }

}
