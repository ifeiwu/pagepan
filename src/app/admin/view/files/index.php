<?php $this->layout('admin');?>

<script src="/assets/admin/js/files.js"></script>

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
                        <button class="dropdown-item" data-on:click="@get('/admin/files/create/file-dialog')">新建文件夹</button>
                        <button class="dropdown-item" data-on:click="@get('/admin/files/create/folder-dialog')">新建空文件</button>
                    </div>
                </div>
                <div>
                    <button class="btn"
                        data-on:click="@get('/admin/files/upload/dialog')">
                        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-upload preview-icon"><path d="M12 3v12"/><path d="m17 8-5-5-5 5"/><path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"/></svg>
                        上传文件
                    </button>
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
                        <button class="sidebar-menu-button" data-on:click="@get('/admin/files/query')">
                            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-hard-drive preview-icon"><path d="M10 16h.01"/><path d="M2.212 11.577a2 2 0 0 0-.212.896V18a2 2 0 0 0 2 2h16a2 2 0 0 0 2-2v-5.527a2 2 0 0 0-.212-.896L18.55 5.11A2 2 0 0 0 16.76 4H7.24a2 2 0 0 0-1.79 1.11z"/><path d="M21.946 12.013H2.054"/><path d="M6 16h.01"/></svg>
                            <span>全部文件</span>
                        </button>
                        <button class="sidebar-menu-button" data-on:click="@get('/admin/files/query/recent')">
                            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-file-search preview-icon"><path d="M6 22a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h8a2.4 2.4 0 0 1 1.704.706l3.588 3.588A2.4 2.4 0 0 1 20 8v12a2 2 0 0 1-2 2z"/><path d="M14 2v5a1 1 0 0 0 1 1h5"/><circle cx="11.5" cy="14.5" r="2.5"/><path d="M13.3 16.3 15 18"/></svg>
                            <span>最近上传</span>
                        </button>
                    </div>
                </nav>
            </div>
        </div>
    </aside>
    <main class="flex h-full flex-1 flex-col overflow-hidden">
        <header class="flex h-16 shrink-0 items-center gap-2 px-4">
            <nav id="breadcrumb-path"></nav>
        </header>
        <div class="scrollbar scrollbar-sm flex flex-1 flex-col gap-4 overflow-y-auto p-4 pt-0">

            <form id="form-table">
                <table id="table" class="table"
                        data-signals="{}"
                        data-indicator="fetching"
                        data-on-signal-patch-filter='{include:/^(curdir|kword)$/}'
                        data-on-signal-patch="@get('/admin/files/query',{filterSignals:{include:/^(curdir|kword)$/}})"
                        data-on:reload="@get('/admin/files/query')"
                        data-on:curdir="$curdir = evt.detail"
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
                </table>

                <div class="text-center text-gray-500 mt-10" style="display:none" data-show="$nodata">没有找到相关记录</div>

                <div class="action-bar">
                    <div class="tabular-nums px-2">
                        <span class="action-bar-count">0</span> 已选择
                    </div>
                    <div class="separator separator-vertical"></div>
                    <button type="submit" class="btn btn-ghost btn-sm text-destructive hover:text-destructive"
                            data-on:click="@post('/admin/files/delete/dialog',{contentType:'form'})">
                        <svg class="icon-start" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M10 11v6"/><path d="M14 11v6"/><path d="M19 6v14a2 2 0 0 1-2 2H7a2 2 0 0 1-2-2V6"/><path d="M3 6h18"/><path d="M8 6V4a2 2 0 0 1 2-2h4a2 2 0 0 1 2 2v2"/></svg>
                        删除
                    </button>
                </div>
            </form>

        </div>
    </main>
</div>

<template id="UploadDialog"></template>
<template id="CreateFolderDialog"></template>
<template id="CreateFileDialog"></template>
<template id="DeleteDialog"></template>