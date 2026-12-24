<section class="<?= $block['class'] ?? 'py-10' ?>">
    <?php
    $setting = $block['setting'];
    $dataset = dataset($block);
    $categorys = $dataset->categorys();
    $items = $paginate->items();
    $paginate = $dataset->paginate();
    ?>
    <div class="<?= $setting['container.class'] ?? 'container-sm' ?>">
        <div class="<?= $setting['category.class'] ?? 'pb-5' ?>">
            <?php $this->component('category', $block, ['items' => $categorys]) ?>
        </div>
        <div class="<?= $setting['gridview.class'] ?? '' ?>">
            <div class="grid grid-cols-2 gap-2">
                <?php
                foreach ($items as $item):
                    $item->path = "/files/dataset/{$item->dataset_id}/{$item->id}";
                    $di = dataset_item($item, $block);
                    $title = $di->getTitle();
                    $subtitle = $di->getSubtitle();
                    $image = $di->getImage();
                    $image2 = $di->getImage('image2');
                    $link = $di->getLink();
                    $price = $di->get('price');
                ?>
                <article class="min-w-0 overflow-hidden rounded-xl border border-(--border) bg-(--card)">
                    <a href="<?= $link['url'] ?>" target="<?= $link['target'] ?>" class="block">
                        <div class="aspect-square">
                            <img src="<?= $image ?>" alt="<?= $title ?>" class="size-full object-cover" loading="lazy">
                        </div>
                    </a>
                    <div class="p-3 pt-2">
                        <h3 class="truncate text-sm"><?= $title ?></h3>
                        <div class="mt-2 flex items-center justify-between gap-2">
                            <div class="font-semibold"><span class="mr-0.5 text-xs font-normal text-red-600">¥</span><?= $price ?></div>
                            <span class="shrink-0 rounded-full bg-blue-600 px-2 py-0.5 text-xs text-white">面议</span>
                        </div>
                    </div>
                </article>
                <?php endforeach; ?>
            </div>
        </div>
        <div class="<?= $setting['pagination.class'] ?? 'pt-10' ?>">
            <?php $this->component('pagination', $block, ['paginator' => $dataset->paginator($paginate->total())]) ?>
        </div>
    </div>
</section>
