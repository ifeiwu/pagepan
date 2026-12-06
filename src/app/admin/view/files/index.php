<?php
$get_mode = get('mode') ?? '';
$get_media = get('media') ?? '';

$this->layout($get_mode === 'choose' ? 'iframe' : 'admin');
?>

<script src="/assets/admin/js/files.js"></script>

<div class="flex h-full">
    <aside class="sidebar-static border-r" style="--sidebar-width:15rem">
        <header class="sidebar-header">
            <!--<div class="brand">
                <span class="brand-logo rounded size-7 bg-gray-500">
                    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-folder-closed preview-icon"><path d="M20 20a2 2 0 0 0 2-2V8a2 2 0 0 0-2-2h-7.9a2 2 0 0 1-1.69-.9L9.6 3.9A2 2 0 0 0 7.93 3H4a2 2 0 0 0-2 2v13a2 2 0 0 0 2 2Z"/><path d="M2 10h20"/></svg>
                </span>
                <span class="brand-name font-bold text-[14px] text-gray-700">文件管理</span>
            </div>-->
            <div class="flex flex-col gap-2 pt-1 px-4">
                <div>
                    <button id="create-trigger" class="btn btn-outline w-full">
                        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-plus preview-icon"><path d="M5 12h14"/><path d="M12 5v14"/></svg>
                        新建
                    </button>
                    <div class="dropdown" data-sp-toggle="#create-trigger" data-sp-placement="bottom-center">
                        <button class="dropdown-item" data-on:click="@get('/admin/files/create/folder-dialog')">文件夹</button>
                        <button class="dropdown-item" data-on:click="@get('/admin/files/create/file-dialog')">空白文件</button>
                    </div>
                </div>
                <div>
                    <button class="btn w-full"
                            data-on:click="@get('/admin/files/upload/dialog')">
                        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-upload preview-icon"><path d="M12 3v12"/><path d="m17 8-5-5-5 5"/><path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"/></svg>
                        上传文件
                    </button>
                </div>
            </div>
            <div class="separator mt-3"></div>
        </header>
        <div class="sidebar-content">
            <div class="sidebar-group">
                <nav class="sidebar-menu">
                    <div class="sidebar-menu-item flex flex-col gap-2">
                        <button class="sidebar-menu-button" data-on:click="@get('/admin/files/query')">
                            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-folders preview-icon"><path d="M20 5a2 2 0 0 1 2 2v7a2 2 0 0 1-2 2H9a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h2.5a1.5 1.5 0 0 1 1.2.6l.6.8a1.5 1.5 0 0 0 1.2.6z"/><path d="M3 8.268a2 2 0 0 0-1 1.738V19a2 2 0 0 0 2 2h11a2 2 0 0 0 1.732-1"/></svg>
                            <span>全部文件</span>
                        </button>
                        <button class="sidebar-menu-button" data-on:click="@get('/admin/files/query/images')">
                            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-images preview-icon"><path d="m22 11-1.296-1.296a2.4 2.4 0 0 0-3.408 0L11 16"/><path d="M4 8a2 2 0 0 0-2 2v10a2 2 0 0 0 2 2h10a2 2 0 0 0 2-2"/><circle cx="13" cy="7" r="1" fill="currentColor"/><rect x="8" y="2" width="14" height="14" rx="2"/></svg>
                            <span>最近图片</span>
                        </button>
                        <button class="sidebar-menu-button" data-on:click="@get('/admin/files/query/videos')">
                            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-square-play preview-icon"><rect x="3" y="3" width="18" height="18" rx="2"/><path d="M9 9.003a1 1 0 0 1 1.517-.859l4.997 2.997a1 1 0 0 1 0 1.718l-4.997 2.997A1 1 0 0 1 9 14.996z"/></svg>
                            <span>最近视频</span>
                        </button>
                        <button class="sidebar-menu-button" data-on:click="@get('/admin/files/query/recent-upload')">
                            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-file-up preview-icon"><path d="M6 22a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h8a2.4 2.4 0 0 1 1.704.706l3.588 3.588A2.4 2.4 0 0 1 20 8v12a2 2 0 0 1-2 2z"/><path d="M14 2v5a1 1 0 0 0 1 1h5"/><path d="M12 12v6"/><path d="m15 15-3-3-3 3"/></svg>
                            <span>最近上传</span>
                        </button>
                        <button class="sidebar-menu-button" data-on:click="@get('/admin/files/query/recent-modified')">
                            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-clock-8 preview-icon"><circle cx="12" cy="12" r="10"/><path d="M12 6v6l-4 2"/></svg>
                            <span>最近修改</span>
                        </button>
                    </div>
                </nav>
            </div>
        </div>
        <footer class="sidebar-footer"
                data-init="@get('/admin/files/used-space')">
            <div class="flex p-2 rounded-sm bg-gray-100 text-gray-600">
                已使用空间：<span id="used-space"></span>
            </div>
        </footer>
    </aside>
    <main class="flex h-full flex-1 flex-col overflow-hidden">

        <header class="flex shrink-0 items-center gap-4 px-4 py-4">
            <div>
                <nav id="breadcrumb-path"></nav>
            </div>
            <div class="ml-auto">
                <div class="input-group sidebar-input">
                    <input class="input" type="search" placeholder="搜索名称或类型"
                           data-ref:search
                           data-on:input__debounce.500ms="$kword=$search.value"/>
                    <span class="input-group-addon">
                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="m21 21-4.34-4.34"/><circle cx="11" cy="11" r="8"/></svg>
                </span>
                </div>
            </div>
            <div>
                <div class="tab-list">
                    <button class="tab active" title="列表视图">
                        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-layout-list preview-icon"><rect width="7" height="7" x="3" y="3" rx="1"/><rect width="7" height="7" x="3" y="14" rx="1"/><path d="M14 4h7"/><path d="M14 9h7"/><path d="M14 15h7"/><path d="M14 20h7"/></svg>
                    </button>
                    <button class="tab" title="缩略图视图">
                        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-layout-grid preview-icon"><rect width="7" height="7" x="3" y="3" rx="1"/><rect width="7" height="7" x="14" y="3" rx="1"/><rect width="7" height="7" x="14" y="14" rx="1"/><rect width="7" height="7" x="3" y="14" rx="1"/></svg>
                    </button>
                    <button class="tab" title="平铺视图">
                        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-stretch-horizontal preview-icon"><rect width="20" height="6" x="2" y="4" rx="2"/><rect width="20" height="6" x="2" y="14" rx="2"/></svg>
                    </button>
                </div>
            </div>
        </header>

        <div id="list-container" class="scrollbar scrollbar-sm flex flex-1 flex-col gap-4 overflow-auto p-4 pt-0"
             data-indicator="fetching"
             data-signals="{mode:'<?= $get_mode ?>',media:'<?= $get_media ?>'}"
             data-on-signal-patch-filter='{include:/^(curdir|kword)$/}'
             data-on-signal-patch="@get('/admin/files/query')"
             data-on:reload="@get('/admin/files/query')"
             data-on:curdir="$curdir=evt.detail"
             data-init="$curdir=(new URLSearchParams(window.location.search)).get('curdir') || ''">

            <form id="form">
                <table id="table"></table>
                <!--<table id="table" class="table table-auto lg:table-fixed w-full"
                        data-indicator="fetching"
                        data-signals="{mode:'<?php /*= $get_mode */?>',media:'<?php /*= $get_media */?>'}"
                        data-on-signal-patch-filter='{include:/^(curdir|kword)$/}'
                        data-on-signal-patch="@get('/admin/files/query')"
                        data-on:reload="@get('/admin/files/query')"
                        data-on:curdir="$curdir=evt.detail"
                        data-init="$curdir=(new URLSearchParams(window.location.search)).get('curdir') || ''">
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
                    <tbody class="table-body"></tbody>
                </table>-->
            </form>

            <div class="text-center text-gray-500 mt-10" style="display:none" data-show="$nodata">没有找到相关记录</div>

            <div class="action-bar">
                <div class="tabular-nums px-2">
                    <span class="action-bar-count">0</span> 已选择
                </div>
                <div class="separator separator-vertical"></div>
                <button type="button" class="btn btn-ghost btn-sm"
                        data-on:click="@post('/admin/files/copy/dialog',{contentType:'form',selector:'#form'})">
                    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-download preview-icon"><path d="M12 15V3"/><path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"/><path d="m7 10 5 5 5-5"/></svg>
                    下载
                </button>
                <button type="button" class="btn btn-ghost btn-sm"
                        data-on:click="@post('/admin/files/copy/dialog',{contentType:'form',selector:'#form'})">
                    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-copy preview-icon"><rect width="14" height="14" x="8" y="8" rx="2" ry="2"/><path d="M4 16c-1.1 0-2-.9-2-2V4c0-1.1.9-2 2-2h10c1.1 0 2 .9 2 2"/></svg>
                    复制
                </button>
                <button type="button" class="btn btn-ghost btn-sm"
                        data-on:click="@post('/admin/files/move/dialog',{contentType:'form',selector:'#form'})">
                    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-folder-input preview-icon"><path d="M2 13h8"/><path d="M2 9V5a2 2 0 0 1 2-2h3.9a2 2 0 0 1 1.69.9l.81 1.2a2 2 0 0 0 1.67.9H20a2 2 0 0 1 2 2v10a2 2 0 0 1-2 2H4a2 2 0 0 1-2-2v-1"/><path d="m7 16 3-3-3-3"/></svg>
                    移动
                </button>
                <div class="separator separator-vertical"></div>
                <button type="button" class="btn btn-ghost btn-sm text-destructive hover:text-destructive"
                        data-on:click="@post('/admin/files/delete/dialog',{contentType:'form',selector:'#form'})">
                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M10 11v6"/><path d="M14 11v6"/><path d="M19 6v14a2 2 0 0 1-2 2H7a2 2 0 0 1-2-2V6"/><path d="M3 6h18"/><path d="M8 6V4a2 2 0 0 1 2-2h4a2 2 0 0 1 2 2v2"/></svg>
                    删除
                </button>
            </div>

        </div>
    </main>
</div>

<template id="UploadContainer"></template>
<template id="CreateFolderDialog"></template>
<template id="CreateFileDialog"></template>
<template id="DeleteDialog"></template>
<template id="RenameDialog"></template>