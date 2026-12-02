<div id="UploadContainer">
    <!-- 上传文件弹窗 -->
    <dialog id="upload-dialog" class="dialog" data-sp-static>
        <div class="dialog-panel min-w-2xl">

            <button type="button" id="close-upload" class="btn btn-ghost btn-xs btn-icon absolute top-3 right-3" data-sp-dismiss>
                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="size-4">
                    <path d="M18 6 6 18"/>
                    <path d="m6 6 12 12"/>
                </svg>
            </button>

            <div class="dialog-header">
                <h2 class="dialog-title">
                    上传文件到<span class="font-normal">【/<?= $curdir ?>】</span>
                    <input type="hidden" name="curdir" value="<?= $curdir ?>">
                </h2>
            </div>

            <div class="dialog-content scrollbar-sm max-h-[50vh] overflow-y-auto">

                <!-- 拖放区域 -->
                <div id="dropzone" class="flex min-h-50 cursor-pointer items-center justify-center rounded-xl border border-dashed bg-muted/20 text-sm text-muted-foreground transition-colors hover:border-primary hover:bg-muted/40">
                    拖放文件或文件夹到这里
                </div>

                <!-- 文件列表 -->
                <div id="file-table" class="table-container" hidden>
                    <table class="table">
                        <thead class="table-header">
                        <tr class="table-row">
                            <th class="table-head">文件名</th>
                            <th class="table-head w-25">文件大小</th>
                            <th class="table-head w-40">上传状态</th>
                            <th class="table-head w-15 text-right">操作</th>
                        </tr>
                        </thead>
                        <tbody id="file-list" class="table-body"></tbody>
                    </table>
                </div>

            </div>

            <div class="dialog-footer justify-between">
                <div>
                    <button type="button" id="upload-file-trigger" class="btn btn-secondary">
                        <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="size-4">
                            <path d="M12 3v12"/>
                            <path d="m17 8-5-5-5 5"/>
                            <path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"/>
                        </svg>
                        选择文件
                    </button>

                    <div class="dropdown *:relative *:overflow-hidden" data-sp-toggle="#upload-file-trigger" data-sp-placement="bottom-center">
                        <button type="button" class="dropdown-item">
                            <input type="file" class="choose" multiple>
                            选择文件
                        </button>
                        <button type="button" class="dropdown-item">
                            <input type="file" class="choose" multiple webkitdirectory>
                            选择文件夹
                        </button>
                    </div>
                </div>

                <div class="ml-auto flex gap-2">
                    <button type="button" id="clear-files" class="btn btn-outline">清空列表</button>
                    <button type="button" id="start-upload" class="btn">开始上传</button>
                </div>
            </div>
        </div>
    </dialog>

    <!-- 重复文件确认弹窗 -->
    <dialog id="duplicate-dialog" class="dialog" role="alertdialog" data-sp-static>
        <div class="dialog-panel min-w-2xl">

            <div class="dialog-header">
                <h2 class="dialog-title">发现重复文件</h2>
                <p class="dialog-description">服务器中已经存在以下文件，请选择处理方式。</p>
            </div>

            <div class="dialog-content">
                <div class="table-container scrollbar-sm max-h-[50vh] overflow-y-auto">
                    <table class="table">
                        <thead class="table-header">
                        <tr class="table-row">
                            <th class="table-head">文件路径</th>
                            <th class="table-head w-28">服务器大小</th>
                            <th class="table-head w-28">本地大小</th>
                        </tr>
                        </thead>
                        <tbody id="duplicate-list" class="table-body"></tbody>
                    </table>
                </div>
            </div>

            <div class="dialog-footer justify-end">
                <button type="button" class="btn btn-outline" data-duplicate-choice="cancel" data-sp-dismiss autofocus>取消上传</button>
                <button type="button" class="btn btn-secondary" data-duplicate-choice="skip" data-sp-dismiss>跳过重复文件</button>
                <button type="button" class="btn" data-duplicate-choice="overwrite" data-sp-dismiss>覆盖重复文件</button>
            </div>

        </div>
    </dialog>

    <style>
        [hidden] {
            display: none !important;
        }

        .choose {
            position: absolute;
            inset: 0;
            z-index: 1;
            width: 100%;
            height: 100%;
            opacity: 0;
            cursor: pointer;
        }
    </style>

    <script src="/assets/admin/js/files-upload.js"></script>
</div>