<dialog id="CreateFolderDialog" class="dialog" data-sp-static>
    <form class="dialog-panel"
          data-on:submit="@post('/admin/files/create/folder',{contentType:'form'})">
        <div class="dialog-header">
            <h2 class="dialog-title font-bold text-[17px]">创建文件夹</h2>
            <p class="dialog-description">支持多级目录创建，如：abc/123</p>
        </div>
        <div class="dialog-content">
            <div class="field">
                <label class="label">目录名称</label>
                <input class="input" name="newdir" required/>
            </div>
        </div>
        <div class="dialog-footer">
            <input type="hidden" name="curdir" value="<?= $curdir ?>">
            <button type="button" class="btn btn-outline" data-sp-dismiss>取消</button>
            <button type="submit" class="btn">确认</button>
        </div>
    </form>
</dialog>