<?php $this->layout('admin');?>

<div class="flex h-full items-start">
    <aside class="sidebar-static border-r">
        <div class="sidebar-content">
            <div class="flex pt-4 justify-center gap-4">
                <div>
                    <button id="create-file-trigger" class="btn btn-outline">
                        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-folder-plus-corner preview-icon"><path d="M16 17h6"/><path d="M19 14v6"/><path d="M22 11.354V8a2 2 0 00-2-2h-7.9a2 2 0 01-1.69-.9L9.6 3.9A2 2 0 007.93 3H4a2 2 0 00-2 2v13a2 2 0 002 2h9.354"/></svg>
                        新建
                    </button>
                    <div class="dropdown" data-sp-toggle="#create-file-trigger" data-sp-placement="bottom-center">
                        <button class="dropdown-item">新建文件夹</button>
                        <button class="dropdown-item">新建空文件</button>
                    </div>
                </div>
                <div>
                    <button id="dialog-1-trigger" class="btn" data-init="el.click()">上传文件</button>
                    <!--<button id="upload-file-trigger" class="btn">
                        <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-upload preview-icon"><path d="M12 3v12"/><path d="m17 8-5-5-5 5"/><path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"/></svg>
                        上传
                    </button>
                    <div class="dropdown *:relative *:overflow-hidden" data-sp-toggle="#upload-file-trigger" data-sp-placement="bottom-center">
                        <button class="dropdown-item">
                            <input type="file" class="choose" accept="*" multiple style="position:absolute;z-index:1;width:200%;height:200%;opacity:1;cursor:pointer;">
                            上传文件
                        </button>
                        <button class="dropdown-item">
                            <input type="file" class="choose" accept="*" multiple webkitdirectory style="position:absolute;z-index:1;width:200%;height:200%;opacity:1;cursor:pointer;">
                            上传文件夹
                        </button>
                    </div>-->
                </div>
            </div>

            <div class="sidebar-group">
                <nav class="sidebar-menu">
                    <div class="sidebar-menu-item">
                        <a href="#" class="sidebar-menu-button">
                            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M10.268 21a2 2 0 0 0 3.464 0"/><path d="M3.262 15.326A1 1 0 0 0 4 17h16a1 1 0 0 0 .74-1.673C19.41 13.956 18 12.499 18 8A6 6 0 0 0 6 8c0 4.499-1.411 5.956-2.738 7.326"/></svg>
                            <span>最近上传</span>
                        </a>
                    </div>
                </nav>
            </div>
        </div>
    </aside>
    <main class="flex h-full flex-1 flex-col overflow-hidden">
        <header class="flex h-16 shrink-0 items-center gap-2 px-4">
            <nav class="breadcrumb text-sm">
                <a href="#" class="breadcrumb-link">所有文件</a>
                <span class="breadcrumb-separator" aria-hidden="true">
              <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="m9 18 6-6-6-6"/></svg>
            </span>
                <span class="breadcrumb-page">目录</span>
            </nav>
        </header>
        <div class="scrollbar scrollbar-sm flex flex-1 flex-col gap-4 overflow-y-auto p-4 pt-0">

            <table id="table" class="table table-lg"
                   data-init="@get('/admin/files/query')"
                   data-signals:ids="[]"
                   data-on:reload="@get('/admin/files/query')">
                <thead class="table-header sticky top-0 z-10 bg-white">
                <tr class="table-row *:font-bold">
                    <th class="table-head w-10">
                        <input type="checkbox" class="checkbox"
                               data-bind:checkall
                               data-on:change="
                                            $ids = $checkall
                                            ? [...document.querySelectorAll(`input[name='ids[]']`)].map(el => el.value)
                                            : Array($perpage).fill('')">
                    </th>
                    <th class="table-head">文件信息</th>
                    <th class="table-head w-25">图片尺寸</th>
                    <th class="table-head w-25">文件大小</th>
                    <th class="table-head w-15">文件类型</th>
                    <th class="table-head w-25 text-right">操作</th>
                </tr>
                </thead>
                <tbody class="table-body"></tbody>
            </table>

            <div class="text-center text-gray-500 mt-10" style="display:none" data-show="$nodata">没有找到相关记录</div>

            <div class="action-bar"
                 data-effect="$ids.some(id=>id!=='')?sp.actionBar(el).show():sp.actionBar(el).hide()">
                <div class="tabular-nums px-2">
                    <span id="action-bar-count" data-text="$ids.filter(Boolean).length">0</span> 已选择
                </div>
                <div class="separator separator-vertical"></div>
                <button class="btn btn-ghost btn-sm text-destructive hover:text-destructive"
                        data-on:click="confirm('确定要删除已选择的记录吗?') && @get('/admin/files/delete/checks')">
                    <svg class="icon-start" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M10 11v6"/><path d="M14 11v6"/><path d="M19 6v14a2 2 0 0 1-2 2H7a2 2 0 0 1-2-2V6"/><path d="M3 6h18"/><path d="M8 6V4a2 2 0 0 1 2-2h4a2 2 0 0 1 2 2v2"/></svg>
                    删除
                </button>
            </div>


        </div>
    </main>
</div>



<dialog class="dialog" data-sp-toggle="#dialog-1-trigger" data-sp-static>
    <div class="dialog-panel min-w-2xl">

        <button type="button" id="close-upload"
                class="btn btn-ghost btn-xs btn-icon absolute top-3 right-3"
                data-sp-dismiss>
            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24"
                 fill="none" stroke="currentColor" stroke-width="2"
                 stroke-linecap="round" stroke-linejoin="round" class="size-4">
                <path d="M18 6 6 18"/>
                <path d="m6 6 12 12"/>
            </svg>
        </button>

        <div class="dialog-header">
            <h2 class="dialog-title">上传文件</h2>
        </div>

        <div class="dialog-content scrollbar-sm max-h-[50vh] overflow-y-auto">

            <!-- 拖放区域 -->
            <div id="dropzone"
                 class="flex min-h-50 cursor-pointer items-center justify-center rounded-xl border border-dashed bg-muted/20 text-sm text-muted-foreground transition-colors hover:border-primary hover:bg-muted/40">
                拖放文件或文件夹到这里
            </div>

            <!-- 文件列表 -->
            <div id="file-table" class="table-container hidden">
                <table class="table">
                    <thead class="table-header">
                    <tr class="table-row">
                        <th class="table-head">文件名</th>
                        <th class="table-head w-25">文件大小</th>
                        <th class="table-head w-25">上传状态</th>
                        <th class="table-head w-15 text-right">操作</th>
                    </tr>
                    </thead>
                    <tbody id="file-list" class="table-body"></tbody>
                </table>
            </div>

        </div>

        <div class="dialog-footer justify-between">

            <div>
                <button type="button" id="upload-file-trigger"
                        class="btn btn-secondary">
                    <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16"
                         viewBox="0 0 24 24" fill="none" stroke="currentColor"
                         stroke-width="2" stroke-linecap="round"
                         stroke-linejoin="round" class="size-4">
                        <path d="M12 3v12"/>
                        <path d="m17 8-5-5-5 5"/>
                        <path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"/>
                    </svg>
                    选择文件
                </button>

                <div class="dropdown *:relative *:overflow-hidden"
                     data-sp-toggle="#upload-file-trigger"
                     data-sp-placement="bottom-center">

                    <button type="button" class="dropdown-item">
                        <input type="file" class="choose"
                               accept="*" multiple>
                        选择文件
                    </button>

                    <button type="button" class="dropdown-item">
                        <input type="file" class="choose"
                               accept="*" multiple webkitdirectory>
                        选择文件夹
                    </button>

                </div>
            </div>

            <div class="ml-auto flex gap-2">
                <button type="button" id="clear-files" class="btn btn-outline">
                    清空列表
                </button>

                <button type="button" id="start-upload" class="btn">
                    开始上传
                </button>
            </div>

        </div>
    </div>
</dialog>


<script src="/assets/admin/js/files.js"></script>