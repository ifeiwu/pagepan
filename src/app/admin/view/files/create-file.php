<dialog id="CreateFileDialog" class="dialog" data-sp-static>
    <form class="dialog-panel"
          data-on:submit="@post('/admin/files/create/file',{contentType:'form'})">
        <div class="dialog-header">
            <h2 class="dialog-title font-bold text-[17px]">创建空白文件</h2>
        </div>
        <div class="dialog-content">
            <div class="field">
                <label class="label">文件名称</label>
                <input class="input" name="newname" required/>
            </div>
        </div>
        <div class="dialog-footer">
            <input type="hidden" name="curdir" value="<?= $curdir ?>">
            <button type="button" class="btn btn-outline" data-sp-dismiss>取消</button>
            <button type="submit" class="btn">确认</button>
        </div>
    </form>
</dialog>