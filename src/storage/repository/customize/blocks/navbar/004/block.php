<section class="py-4 md:py-6">
    <div class="container-xl">
        <?php
        $setting = $config['setting'];
        $items = db()->table($setting['dataset.table'])->where('dataset_id', $setting['dataset.id'])->where('state', 1)->get()->toArray();
        $navs = array_filter($items, function($v) { return $v->type == ''; });
        $icons = array_filter($items, function($v) { return $v->type == 'icon'; });
        ?>
        <div class="flex flex-wrap items-center">
            <div class="self-baseline">
                <a href="<?=$setting['component.logo.url'] ?? '/'?>" class="logo">
                    <img src="<?=$setting['component.logo.image'] ?? ''?>" class="max-h-[30px]">
                </a>
            </div>

            <div class="self-baseline md:hidden ml-auto">
                <?php $this->component('navbar.menu', $config, ['navs' => $navs, 'icons' => $icons]);?>
            </div>

            <div class="hidden md:block flex-grow">
                <div class="flex items-center flex-wrap flex-row">
                    <div class="px-6">
                        <?php $this->component('navbar.item', $config, ['items' => $navs]);?>
                    </div>
                    <div>
                        <?php $this->component('navbar.icon', $config, ['items' => $icons]);?>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

