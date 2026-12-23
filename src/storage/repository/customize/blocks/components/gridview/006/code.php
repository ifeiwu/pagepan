<div data-component="<?= $component['path'] ?>" class="grid grid-cols-2 gap-3 sm:grid-cols-3 md:grid-cols-4 lg:grid-cols-5">
    <?php
    foreach ($items as $item):
        $item->path = "/files/dataset/{$item->dataset_id}/{$item->id}";
        $di = dataset_item($item, $block);
        $title = $di->getTitle();
        $image = $di->getImage();
        $link = $di->getLink();
        ?>
        <article>
            <a href="<?= $link['url'] ?>" target="<?= $link['target'] ?>" class="group block overflow-hidden rounded-lg">
                <img src="<?= $image ?>" alt="<?= $title ?>" class="aspect-square w-full object-cover transition duration-500 group-hover:scale-105" loading="lazy">
            </a>
        </article>
    <?php endforeach; ?>
</div>
