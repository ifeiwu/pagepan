<?php $this->layout('admin');?>

<script src="/assets/admin/js/dataset.js"></script>

<div class="flex h-full">
    <aside class="sidebar-static border-r" style="--sidebar-width:15rem">
        <div class="sidebar-content">
            <div class="flex flex-col h-full">
                <div class="flex items-center pl-4 pr-3 py-2">
                    <div class="text-[13px] text-gray-600">数据源</div>
                    <div class="ml-auto">
                        <button id="datasets-action" class="btn btn-ghost p-1 h-auto">
                            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M5 12h14"/><path d="M12 5v14"/></svg>
                        </button>
                        <div class="dropdown" data-sp-toggle="#datasets-action" data-sp-placement="right-start">
                            <button type="button" class="dropdown-item"
                                    data-on:click="@get('/admin/datasets/edit')">新建数据源</button>
                            <!--<button type="button" class="dropdown-item">导入</button>-->
                        </div>
                    </div>
                </div>
                <div class="scrollbar scrollbar-sm scroll-fade" style="flex:1;width:100%;min-height:0;overflow-y:auto">
                    <nav id="sidebar_menus" class="sidebar-group pt-0 pb-8"
                         data-init="@get('/admin/datasets/menus?id=<?= $dataset->id ?>')"></nav>
                </div>
            </div>
        </div>
    </aside>
    <main class="flex h-full flex-1 flex-col overflow-hidden">
        <header class="flex h-16 items-center gap-2 px-4 mt-2">
            <div class="flex gap-2">
                <div class="flex items-center gap-2">
                    <div>
                        <div class="input-group w-full">
                            <input type="text" class="input" placeholder="<?= e($dataset->title) ?>"
                                   data-ref:search
                                   data-on:input__debounce.500ms="$pagenum=1;$kword=$search.value"/>
                            <span class="input-group-addon"><svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="m21 21-4.34-4.34"/><circle cx="11" cy="11" r="8"/></svg></span>
                            <span class="input-group-addon input-group-addon-end text-xs gap-1"><span data-text="$total"></span>个结果</span>
                        </div>
                    </div>
                </div>
            </div>
            <div class="ml-auto">
                <div class="flex gap-2">
                    <button id="dataset-action" class="btn btn-outline">
                        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-settings preview-icon"><path d="M9.671 4.136a2.34 2.34 0 0 1 4.659 0 2.34 2.34 0 0 0 3.319 1.915 2.34 2.34 0 0 1 2.33 4.033 2.34 2.34 0 0 0 0 3.831 2.34 2.34 0 0 1-2.33 4.033 2.34 2.34 0 0 0-3.319 1.915 2.34 2.34 0 0 1-4.659 0 2.34 2.34 0 0 0-3.32-1.915 2.34 2.34 0 0 1-2.33-4.033 2.34 2.34 0 0 0 0-3.831A2.34 2.34 0 0 1 6.35 6.051a2.34 2.34 0 0 0 3.319-1.915"/><circle cx="12" cy="12" r="3"/></svg>
                    </button>
                    <div class="dropdown" data-sp-toggle="#dataset-action">
                        <button type="button" class="dropdown-item"
                                data-on:click="@get('/admin/datasets/edit?id=<?= $dataset->id ?>')">修改</button>
                        <button type="button" class="dropdown-item text-red-600"
                                data-on:click="@get('/admin/datasets/delete/dialog?id=<?= $dataset->id ?>')">删除</button>
                    </div>
                    <button type="button" class="btn btn-outline"
                            data-on:click="@get('/admin/datasets/categories')">
                        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-list-tree preview-icon"><path d="M8 5h13"/><path d="M13 12h8"/><path d="M13 19h8"/><path d="M3 10a2 2 0 0 0 2 2h3"/><path d="M3 5v12a2 2 0 0 0 2 2h3"/></svg>
                        分类
                    </button>
                    <button type="button" class="btn"
                            data-on:click="@get('/admin/datasets/items/create')">
                        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-plus preview-icon"><path d="M5 12h14"/><path d="M12 5v14"/></svg>
                        新增记录
                    </button>
                </div>
            </div>
        </header>
        <div class="scrollbar scrollbar-sm flex flex-1 flex-col gap-4 overflow-y-auto p-4 pt-0">

            <form id="form-table">
                <table id="table" class="table table-auto lg:table-fixed table-lg w-full"
                       data-signals="{dataset_id:0,pagenum:1,perpage:10}"
                       data-indicator="fetching"
                       data-on-signal-patch-filter='{include:/^(dataset_id|kword|perpage|pagenum)$/}'
                       data-on-signal-patch="@get('/admin/datasets/items/query',{filterSignals:{include:/^(dataset_id|kword|perpage|pagenum)$/}})"
                       data-on:reload="@get('/admin/datasets/items/query')"
                       data-on:item-replace="@get(`/admin/datasets/items/replace?id=${evt.detail.id}`)"
                       data-init="$dataset_id=<?=$dataset->id?>">
                    <thead class="table-header sticky top-0 z-10 bg-white">
                    <tr class="table-row *:font-bold">
                        <th class="table-head w-10">
                            <input type="checkbox" class="checkbox check-all">
                        </th>
                        <th class="table-head">标题信息</th>
                        <th class="table-head w-25">发布时间</th>
                        <th class="table-head w-25">排序</th>
                        <th class="table-head w-15">状态</th>
                        <th class="table-head w-25 text-right">操作</th>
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
                    <button type="button" class="btn btn-ghost btn-sm text-destructive hover:text-destructive"
                            data-on:click="@post('/admin/datasets/items/delete/dialog?dataset_id=<?= $dataset->id ?>',{contentType:'form'})">
                        <svg class="icon-start" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M10 11v6"/><path d="M14 11v6"/><path d="M19 6v14a2 2 0 0 1-2 2H7a2 2 0 0 1-2-2V6"/><path d="M3 6h18"/><path d="M8 6V4a2 2 0 0 1 2-2h4a2 2 0 0 1 2 2v2"/></svg>
                        删除
                    </button>
                </div>
            </form>
        </div>

        <div class="flex w-full items-center gap-5 p-5">
            <div class="flex items-center gap-3">
                <select class="select select-sm w-18"
                        data-bind:perpage
                        data-on:change="$pagenum=1">
                    <option value="2">2</option>
                    <option value="10" selected>10</option>
                    <option value="20">20</option>
                    <option value="50">50</option>
                </select>
                <div class="text-[13px] text-gray-600">共 <span data-text="$pages"></span> 页</div>
            </div>
            <div class="ml-auto">
                <nav class="pagination"></nav>
            </div>
        </div>
    </main>
</div>

<template id="EditDialog"></template>
<template id="DeleteDialog"></template>
<template id="DeleteItemsDialog"></template>
<template id="ItemCategoryDialog"></template>