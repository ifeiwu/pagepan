<div data-component="<?= $component['path'] ?>" class="space-y-12">
    <?php
    foreach ($items as $item):
        $pid = $item->pid;
        $item->path = "/files/dataset/{$item->dataset_id}/{$item->id}";
        $di = dataset_item($item, $block);
        $title = $di->getTitle();
        $subtitle = $di->getSubtitle();
        $image = $di->getImage();
        $image2 = $di->getImage('image2');
        $link = $di->getLink();
        $category = $pid ? current(array_filter($categorys, fn($category) => $category->id == $pid)) : [];
    ?>
        <article>
            <div class="grid md:grid-cols-2 gap-4">
                <a href="<?= $link['url'] ?>" target="<?= $link['target'] ?>" class="block overflow-hidden">
                    <img src="<?= $image ?>" alt="<?= $title ?>" class="block aspect-[3/2] w-full object-cover">
                </a>
                <a href="<?= $link['url'] ?>" target="<?= $link['target'] ?>" class="block overflow-hidden">
                    <img src="<?= $image2 ?>" alt="<?= $title ?>" class="block aspect-[3/2] w-full object-cover">
                </a>
            </div>

            <div class="mt-4 grid md:grid-cols-2 gap-4">
                <h3 class="text-xl font-semibold"><?= $title ?></h3>

                <div class="flex items-start justify-between gap-4">
                    <p class="text-sm leading-6 text-gray-600"><?= $subtitle ?></p>

                    <a href="<?= "/" . context('route.path') . "/category/{$category->id}" ?>" class="flex shrink-0 items-center gap-2 text-sm">
                        <?= $category->title ?? '' ?>
                        <span class="size-2 rounded-full bg-black"></span>
                    </a>
                </div>
            </div>
        </article>
    <?php endforeach; ?>
</div>
