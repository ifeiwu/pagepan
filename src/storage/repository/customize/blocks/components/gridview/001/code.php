<div data-component="<?= $component['path'] ?>" class="gridview grid grid-cols-2 lg:grid-cols-3 gap-x-3 sm:gap-x-6 xl:gap-x-12 gap-y-10 md:gap-y-15 [&_img]:transition-opacity [&_img]:duration-300 [&_a:hover_img:first-child]:opacity-0" data-markjs="">
    <?php
    foreach ($items as $item):
        $item->path = "/files/dataset/{$item->dataset_id}/{$item->id}";
        $di = dataset_item($item, $block);
        $title = $di->getTitle();
        $subtitle = $di->getSubtitle();
        $image = $di->getImage();
        $image2 = $di->getImage('image2');
        $link = $di->getLink();
        ?>
        <article>
            <a href="<?= $link['url'] ?>" target="<?= $link['target'] ?>" class="block relative text-center">
                <?php if ($image && $image2): ?>
                    <img src="<?= $image ?>" class="absolute" alt="<?= $title ?>" loading="lazy">
                    <img src="<?= $image2 ?>" alt="<?= $title ?>" loading="lazy">
                <?php else: ?>
                    <img src="<?= $image ?>" alt="<?= $title ?>" loading="lazy"/>
                <?php endif ?>
                <h2 class="mt-6 md:mt-10 text-sm font-bold"><?= $title ?></h2>
                <?php if ($subtitle): ?>
                    <h6 class="mt-6 text-xs text-gray-500"><?= $subtitle ?></h6>
                <?php endif ?>
            </a>
        </article>
    <?php endforeach; ?>
</div>
