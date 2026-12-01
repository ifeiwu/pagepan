<dialog id="DeleteFolderDialog" class="dialog" role="alertdialog" data-sp-static>
    <div class="dialog-panel">
        <div class="dialog-header">
            <h2 class="dialog-title">请勾选确认删除的文件夹</h2>
            <p class="dialog-description"></p>
            <div class="field field-horizontal gap-2">
                <input type="checkbox" class="checkbox" id="delete-folder-checkbox" />
                <label class="label" for="delete-folder-checkbox"><?= $path ?></label>
            </div>
        </div>
        <div class="dialog-footer">
            <button class="btn btn-outline" data-sp-dismiss autofocus>取消</button>
            <button class="btn btn-destructive" data-sp-dismiss
                    data-on:click="@get('/admin/files/delete')">确认</button>
        </div>
    </div>
</dialog>