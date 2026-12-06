<?php

namespace app\admin\controller\datasets\categories;

use support\Request;

class Index
{
    public function index(Request $request): void
    {
        $html = <<<HTML
        <dialog id="ItemCategoryDialog" class="dialog">
          <div class="dialog-panel max-w-7xl bg-gray-200">
            <button class="btn btn-ghost btn-xs btn-icon absolute top-3 right-3" aria-label="Close" data-sp-dismiss>
              <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="size-4"><path d="M18 6 6 18"/><path d="m6 6 12 12"/></svg>
            </button>
            <div class="dialog-header">
              <h2 class="dialog-title">选择文件</h2>
            </div>
            <div class="dialog-content h-[80vh] w-full">
              <iframe src="/admin/files?mode=choose&media=image" class="w-full h-full rounded-2xl overflow-hidden"></iframe>
            </div>
          </div>
        </dialog>
        HTML;

        $ds = datastar();
        $ds->element($html);
        $ds->script('sp.dialog(document.querySelector("#ItemCategoryDialog")).show()');
        $ds->close();
    }
}