<header class="flex h-16 items-center justify-between gap-2 ml-4 max-w-md">
    <div>
        <nav class="breadcrumb text-sm">
            <a href="#" class="breadcrumb-link">站点</a>
            <span class="breadcrumb-separator" aria-hidden="true">
                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="m9 18 6-6-6-6"/></svg>
            </span>
            <span class="breadcrumb-page">WebApp</span>
        </nav>
    </div>
    <div>
        <div class="field field-horizontal">
            <button class="btn" type="submit" form="form">保 存</button>
        </div>
    </div>
</header>
<div class="scrollbar scrollbar-sm flex flex-1 flex-col gap-4 overflow-y-auto p-4 pt-0" >

    <?php
    $theme = json_decode2($site['theme']);
    $webapp = json_decode2($site['webapp']);
    ?>

    <form id="form" class="max-w-md mb-10"
        data-on:submit="@post('/admin/site/save-webapp',{contentType:'form'})">
        <div class="field-group">
            <div class="field">
                <label class="label">主屏图标</label>
                <?php $this->insert('forms/fields/upload-image/field', ['name' => 'webapp[icon]', 'value' => $webapp['icon'] ?? '', 'option' => ['path' => '/webapp', 'name' => 'icon']]) ?>
            </div>
            <div class="field">
                <label class="label">应用名称</label>
                <input type="text" name="webapp[name]" value="<?= $webapp['name'] ?? '' ?>" class="input" placeholder="" required />
            </div>
            <div class="field">
                <label class="label">应用简称</label>
                <input type="text" name="webapp[short_name]" value="<?= $webapp['short_name'] ?? '' ?>" class="input" placeholder="" required />
            </div>
            <div class="field">
                <label class="label">起始网址</label>
                <input type="text" name="webapp[start_url]" value="<?= $webapp['start_url'] ?? '' ?>" class="input" placeholder="/" required />
            </div>
        </div>
    </form>
</div>

<script src="/assets/admin/js/forms.js"></script>
