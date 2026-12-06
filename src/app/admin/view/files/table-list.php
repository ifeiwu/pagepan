<table id="table" class="table table-auto lg:table-fixed w-full">
    <thead class="table-header sticky top-0 z-10 bg-white">
    <tr class="table-row *:font-bold">
        <th class="table-head w-10">
            <input type="checkbox" class="checkbox check-all">
        </th>
        <th class="table-head">文件名称</th>
        <th class="table-head w-25">大小</th>
        <th class="table-head w-36">修改时间</th>
        <th class="table-head w-15 text-right">操作</th>
    </tr>
    </thead>
    <tbody class="table-body">
    <?php
    $icons = [
            'dir' => '<svg viewBox="0 0 48 48" width="48" height="48"><path fill="#FFA000" d="M38 12H22l-4-4H8c-2.2 0-4 1.8-4 4v24c0 2.2 1.8 4 4 4h31c1.7 0 3-1.3 3-3V16c0-2.2-1.8-4-4-4z"/><path fill="#FFCA28" d="M42.2 18H15.3c-1.9 0-3.6 1.4-3.9 3.3L8 40h31.7c1.9 0 3.6-1.4 3.9-3.3l2.5-14c.5-2.4-1.4-4.7-3.9-4.7z"/></svg>',
            'pdf' => '<svg viewBox="0 0 48 48" width="48" height="48"><path fill="#FF5722" d="M40 45H8V3h22l10 10z"/><path fill="#FBE9E7" d="M38.5 14H29V4.5z"/><path fill="#FFEBEE" d="M15.81 29.5V33H13.8v-9.953h3.391c.984 0 1.77.306 2.355.916s.878 1.403.878 2.379-.29 1.745-.868 2.311-1.381.847-2.407.847H15.81zm0-1.675h1.381c.383 0 .679-.125.889-.376s.314-.615.314-1.094c0-.497-.107-.892-.321-1.187a1.032 1.032 0 00-.861-.447H15.81v3.104zM21.764 33v-9.953h2.632c1.162 0 2.089.369 2.778 1.107.691.738 1.043 1.75 1.057 3.035v1.613c0 1.308-.346 2.335-1.035 3.079-.692.747-1.643 1.119-2.855 1.119h-2.577zm2.009-8.278v6.61h.602c.67 0 1.142-.177 1.415-.53.273-.353.417-.962.431-1.828v-1.729c0-.93-.13-1.578-.39-1.944-.26-.367-.702-.56-1.326-.578h-.732zm11.034 4.217h-3.124V33h-2.01v-9.953h5.51v1.675h-3.5v2.55h3.124v1.667z"/></svg>',
            'txt' => '<svg viewBox="0 0 48 48" width="48" height="48"><path fill="#ff9100" d="M40 45H8V3h22l10 10z"/><path fill="#ffe0b2" d="M38.5 14H29V4.5zM17.393 31.331h4.102V33h-6.453v-1.211l4.06-7.066H15v-1.676h6.419v1.184l-4.026 7.1zM24.83 33h-2.01v-9.953h2.01V33zm3.698-3.5V33h-2.01v-9.953h3.391c.984 0 1.769.305 2.354.916.586.611.879 1.404.879 2.379s-.29 1.744-.868 2.31c-.579.566-1.381.848-2.406.848h-1.34zm0-1.676h1.381c.383 0 .679-.125.889-.375.209-.25.315-.615.315-1.094 0-.496-.107-.891-.321-1.188a1.03 1.03 0 00-.861-.445H28.53v3.102z"/></svg>',
            '7z' => '<svg viewBox="0 0 48 48" width="48" height="48"><path fill="#ff9100" d="M40 45H8V3h22l10 10z"/><path fill="#ffe0b2" d="M38.5 14H29V4.5zM24.022 24.152L20.878 33h-2.044l3.158-8.359H18v-1.594h6.022v1.105zm3.439 7.254h2.926V33h-5.223v-1.199l2.857-4.584h-2.789v-1.613h5.113v1.17l-2.884 4.632z"/></svg>',
            'rar' => '<svg viewBox="0 0 48 48" width="48" height="48"><path fill="#ff9100" d="M40 45H8V3h22l10 10z"/><path fill="#ffe0b2" d="M38.5 14H29V4.5zM16.008 29.363h-.998V33H13v-9.953h3.206c1.008 0 1.785.262 2.335.781.549.524.823 1.266.823 2.227 0 1.32-.481 2.246-1.442 2.775l1.743 4.074V33h-2.16l-1.497-3.637zm-.998-1.675h1.142c.401 0 .702-.133.902-.398.201-.266.301-.625.301-1.07 0-.998-.39-1.496-1.169-1.496H15.01v2.964zm10.486 3.275h-2.741L22.222 33h-2.126l3.11-9.953h1.839L28.176 33H26.03l-.534-2.037zm-2.304-1.674h1.859l-.93-3.549-.929 3.549zm8.816.074h-.998V33H29v-9.953h3.206c1.008 0 1.785.262 2.335.781.549.524.823 1.266.823 2.227 0 1.32-.48 2.246-1.442 2.775l1.743 4.074V33h-2.16l-1.497-3.637zm-.998-1.675h1.142c.401 0 .702-.133.902-.398.2-.266.301-.625.301-1.07 0-.998-.39-1.496-1.169-1.496H31.01v2.964z"/></svg>',
            'tar' => '<svg viewBox="0 0 48 48" width="48" height="48"><path fill="#ff9100" d="M40 45H8V3h22l10 10z"/><path fill="#ffe0b2" d="M38.5 14H29V4.5zM19.897 24.723h-2.461V33H15.42v-8.277H13v-1.676h6.897v1.676zm5.086 6.24h-2.741L21.709 33h-2.126l3.11-9.953h1.839L27.663 33h-2.146l-.534-2.037zm-2.303-1.674h1.859l-.93-3.549-.929 3.549zm8.928.074h-.998V33H28.6v-9.953h3.206c1.007 0 1.785.262 2.334.781.55.524.824 1.266.824 2.227 0 1.32-.481 2.246-1.442 2.775l1.743 4.074V33h-2.16l-1.497-3.637zm-.999-1.675h1.142c.4 0 .701-.133.902-.398.2-.266.301-.625.301-1.07 0-.998-.39-1.496-1.169-1.496h-1.176v2.964z"/></svg>',
            'video' => '<svg viewBox="0 0 48 48" width="48" height="48"><path fill="#90CAF9" d="M40 45H8V3h22l10 10z"/><path fill="#E1F5FE" d="M38.5 14H29V4.5z"/><path fill="#1976D2" d="M30 28l-10-6v12z"/></svg>',
            'audio' => '<svg viewBox="0 0 48 48" width="48" height="48"><path fill="#90CAF9" d="M40 45H8V3h22l10 10z"/><path fill="#E1F5FE" d="M38.5 14H29V4.5z"/><g fill="#1976D2"><path d="M23 26a4 4 0 100 8 4 4 0 100-8z"/><path d="M30 21l-5-2v11h2v-7.1l3 1.1z"/></g></svg>',
            'file' => '<svg viewBox="0 0 48 48" width="48" height="48"><path fill="#90CAF9" d="M40 45H8V3h22l10 10z"/><path fill="#E1F5FE" d="M38.5 14H29V4.5z"/><path fill="#1976D2" d="M16 21h17v2H16zm0 4h13v2H16zm0 4h17v2H16zm0 4h13v2H16z"/></svg>',
    ];

    foreach ($items as $index => $item):
        $path = $item['path'];
        $name = $item['name'];
        $type = $item['type'];
        $size = $item['size'];
        $ext = strtolower($item['ext']);
        $mime = $item['mime'] ?? '';
        $mtime = $item['mtime'] ?? 0;

        $curPath = trim($path . '/' . $name, '/');
        $fileUrl = implode('/', array_map('rawurlencode', explode('/', $curPath)));
        $fileUrl2 = '/files/' . $fileUrl;
        $safePath = e($curPath);
        $safeName = e($name);
//        $safeUrl = e($fileUrl);

        $text = '';
        $size_init = null;
        $click = null;

        if ($type === 'dir') {
            $icon = $icons['dir'];
            $click = '$curdir=`' . $curPath . '`';
            $size_init = "data-init=\"@get('/admin/files/query/dir-size?path=$fileUrl')\"";
        } elseif (isset($icons[$ext])) {
            $icon = $icons[$ext];
        } elseif (str_starts_with($mime, 'image/')) {
//            $icon = '<div style="background-image:url(' . e($fileUrl2) . ')" class="block size-12 bg-contain bg-no-repeat bg-center bg-gray-100" data-title="查看原图"></div>';
//            e($fileUrl2);
            $image_url = e('/files/' . $fileUrl);
            $icon = <<<HTML
            <div style="background-image:url('{$image_url}')" class="block size-12 bg-contain bg-no-repeat bg-center bg-gray-100" data-title="查看原图"></div>
            HTML;

        } elseif (str_starts_with($mime, 'video/')) {
            $icon = $icons['video'];
        } elseif (str_starts_with($mime, 'audio/')) {
            $icon = $icons['audio'];
        } else {
            $icon = $icons['file'];
        }

        if ($mode === 'choose' && $type !== 'dir') {
            $click = "alert('实现选择文件')";
        }
        ?>
        <tr id="item-<?= md5($curPath) ?>" class="table-row">
            <td class="table-cell">
                <input type="checkbox" name="paths[]" class="checkbox" value="<?= $fileUrl ?>">
            </td>
            <td class="table-cell">
                <?php if ($click): ?>
                    <button type="button" class="flex items-center gap-2 w-full min-w-0 text-left" title="<?= $safeName ?>"
                            data-on:click="<?= $click ?>">
                        <div class="shrink-0"><?= $icon ?></div>
                        <div class="min-w-0 flex-1 truncate"><?= $safeName ?></div>
                    </button>
                <?php else: ?>
                    <div class="flex items-center gap-2 min-w-0" title="<?= $safeName ?>">
                        <div class="shrink-0"><?= $icon ?></div>
                        <div class="min-w-0 truncate"><?= $safeName ?></div>
                    </div>
                <?php endif; ?>
            </td>
            <td class="table-cell size" <?= $size_init ?? ''?>><?= $size ?></td>
            <td class="table-cell"><?= $mtime ? date('Y-m-d H:i', $mtime) : '' ?></td>
            <td class="table-cell text-right">
                <button id="dd-item-<?= $index ?>-trigger" class="btn btn-ghost">
                    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-ellipsis preview-icon">
                        <circle cx="12" cy="12" r="1"/>
                        <circle cx="19" cy="12" r="1"/>
                        <circle cx="5" cy="12" r="1"/>
                    </svg>
                </button>
                <div class="dropdown" data-sp-toggle="#dd-item-<?= $index ?>-trigger">
                    <?php if ($type !== 'dir'): ?>
                        <button type="button" class="dropdown-item"
                                data-on:click="copyTextToClipboard(`<?= $fileUrl2 ?>`)">复制链接</button>
                    <?php endif;?>
                    <button type="button" class="dropdown-item"
                            data-on:click="@get('/admin/files/rename/dialog?<?= "oldname=".rawurlencode($name) ?>')">重命名
                    </button>
                    <button type="button" class="dropdown-item text-red-500"
                            data-on:click="@get('/admin/files/delete/dialog?path=<?= $fileUrl ?>')">删除
                    </button>
                </div>
            </td>
        </tr>
    <?php endforeach; ?>
    </tbody>
</table>