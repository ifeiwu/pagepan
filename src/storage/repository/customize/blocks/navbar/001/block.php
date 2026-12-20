<section class="py-4 lg:py-6">
    <div class="container-lg">
        <?php $setting = $config['setting']; ?>
        <div class="flex flex-col lg:flex-row items-center">
            <div class="mb-6 lg:mb-0">
                <a href="<?= $setting['component.logo.url'] ?? '/' ?>">
                    <img src="<?= $setting['component.logo.image'] ?? '' ?>" class="max-h-[30px]">
                </a>
            </div>
            <div class="w-full">
                <?php
                $navs = db()->table($setting['dataset.table'])->where('dataset_id', $setting['dataset.id'])->where('state', 1)->whereNull('type')->get();
                $this->component('navbar.item', $config, ['items' => $navs]);
                ?>
            </div>
        </div>
    </div>
</section>

