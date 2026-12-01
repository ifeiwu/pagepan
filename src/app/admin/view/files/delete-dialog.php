<dialog id="DeleteDialog" class="dialog" role="alertdialog" data-sp-static>
    <form class="dialog-panel"
          data-on:submit="@post('/admin/files/delete',{contentType:'form'})">
        <div class="dialog-header">
            <h2 class="dialog-title">确定要删除吗？</h2>
        </div>
        <div class="dialog-content scrollbar-sm max-h-[50vh] overflow-y-auto">
            <ul class="flex flex-col gap-1">
                <?php
                echo $dirs ? '<li class="flex items-center gap-2 text-gray-500">
                                <input type="checkbox" class="checkbox check-all">
                                请勾选确认需要删除的文件夹
                              </li>' : '';
                foreach ($dirs as $index => $dir): ?>
                    <li>
                        <div class="field field-horizontal gap-2">
                            <input type="checkbox" name="paths[]" value="<?= $dir ?>" class="checkbox" id="delete-folder-checkbox-<?= $index ?>"/>
                            <label class="label" for="delete-folder-checkbox-<?= $index ?>"><?= urldecode($dir) ?></label>
                        </div>
                    </li>
                <?php endforeach; ?>

                <?php
                echo $files ? '<li class="text-gray-500">请确认需要删除的文件</li>' : '';
                foreach ($files as $index => $file):
                    ?>
                    <li>
                        <?= urldecode($file) ?>
                        <input name="paths[]" type="hidden" value="<?= $file ?>"/>
                    </li>
                <?php endforeach; ?>
            </ul>
        </div>
        <div class="dialog-footer">
            <button type="button" class="btn btn-outline" data-sp-dismiss autofocus>取消</button>
            <button type="submit" class="btn btn-destructive" data-sp-dismiss>确认</button>
        </div>
    </form>
    <script>
		initDeleteCheckAll()
    </script>
</dialog>