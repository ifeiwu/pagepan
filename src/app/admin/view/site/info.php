<header class="flex h-16 items-center justify-between gap-2 ml-4 max-w-md">
    <div>
        <nav class="breadcrumb text-sm">
            <a href="#" class="breadcrumb-link">站点</a>
            <span class="breadcrumb-separator" aria-hidden="true">
                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="m9 18 6-6-6-6"/></svg>
            </span>
            <span class="breadcrumb-page">站点信息</span>
        </nav>
    </div>
    <div>
        <div class="field field-horizontal">
            <button class="btn" type="submit" form="form">保 存</button>
        </div>
    </div>
</header>
<div class="scrollbar scrollbar-sm flex flex-1 flex-col gap-4 overflow-y-auto p-4 pt-0" >

    <form id="form" class="max-w-md mb-10"
        data-on:submit="@post('/admin/site/save',{contentType:'form'})">
        <div class="field-group">
            <div class="field">
                <label class="label">网站首页</label>
                <input type="text" name="domain" value="<?= $site['domain'] ?? '' ?>" class="input" placeholder="https://" required />
            </div>
            <div class="field">
                <label class="label">静态加速</label>
                <input type="text" name="domain2" value="<?= $site['domain2'] ?? '' ?>" class="input" placeholder="https://" required />
            </div>
            <div class="field">
                <label class="label">网站名称</label>
                <input type="text" name="name" value="<?= $site['name'] ?? '' ?>" class="input" placeholder="小飞页" required />
            </div>
            <div class="field">
                <label class="label">网站标志</label>
                <?php $this->insert('forms/fields/upload-image/field', ['name' => 'logo', 'value' => $site['logo'] ?? '', 'option' => ['name' => 'logo']]) ?>
            </div>
            <div class="field">
                <label class="label">网站图标</label>
                <?php $this->insert('forms/fields/upload-image/field', ['name' => 'favicon', 'value' => $site['favicon'] ?? '', 'option' => ['name' => 'favicon']]) ?>
            </div>
            <div class="field">
                <label class="label">应用图标</label>
                <?php $this->insert('forms/fields/upload-image/field', ['name' => 'touchicon', 'value' => $site['touchicon'] ?? '', 'option' => ['name' => 'touch-icon']]) ?>
            </div>
        </div>
    </form>
</div>

<script src="/assets/admin/js/forms.js"></script>
