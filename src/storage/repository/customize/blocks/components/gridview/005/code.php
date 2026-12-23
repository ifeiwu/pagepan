<div data-component="<?= $component['path'] ?>" class="grid grid-cols-2 gap-x-4 gap-y-8 sm:grid-cols-3 lg:grid-cols-4">
    <?php
    foreach ($items as $item):
        $item->path = "/files/dataset/{$item->dataset_id}/{$item->id}";
        $di = dataset_item($item, $block);
        $title = $di->getTitle();
        $image = $di->getImage();
        $link = $di->getLink();
        ?>
        <article>
            <a href="<?= $link['url'] ?>" target="<?= $link['target'] ?>" class="group block">
                <div class="aspect-[3/4] overflow-hidden bg-(--muted)">
                    <img src="<?= $image ?>" alt="<?= $title ?>" class="size-full object-cover transition duration-500 group-hover:scale-105" loading="lazy">
                </div>
                <h3 class="mt-3 text-sm font-medium"><?= $title ?></h3>
            </a>
        </article>
    <?php endforeach; ?>
</div>
