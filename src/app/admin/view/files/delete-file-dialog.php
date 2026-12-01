<dialog id="DeleteFileDialog" class="dialog" role="alertdialog" data-sp-static>
    <div class="dialog-panel">
        <div class="dialog-header">
            <h2 class="dialog-title">请确认需要删除的文件</h2>
            <ul class="flex flex-col gap-1 mt-2">
                <?php
                foreach ($paths as $path) {
                    $file_path = public_path("files/$path");
                    if (is_file($file_path)) {
                        echo "<li>$path</li>";
                    }
                }
                ?>
            </ul>
<!--            <p class="dialog-description">确定要删除文件【--><?php //= $path ?><!--】吗?</p>-->
        </div>
        <div class="dialog-footer">
            <button class="btn btn-outline" data-sp-dismiss autofocus>取消</button>
            <button class="btn btn-destructive" data-sp-dismiss
                    data-on:click="@get('/admin/files/delete?path=<?=$path?>')">确认</button>
        </div>
    </div>
</dialog>