<div  data-component="<?= $component['path'] ?>" class="grid grid-cols-1 sm:grid-cols-2 gap-x-8 gap-y-12">
    <?php
    foreach ($items as $item):
        $item->path = "/files/dataset/{$item->dataset_id}/{$item->id}";
        $item = new \support\Item($item);
        $title = $item->getTitle();
        $subtitle = $item->getSubtitle();
        $image = $item->getImage();
        $link = $item->getLink();
        ?>
        <article class="min-w-0">
            <a href="<?= $link['url'] ?>" target="<?= $link['target'] ?>" class="group block overflow-hidden rounded-lg">
                <img src="<?= $image ?>" alt="<?= $title ?>" class="block aspect-[3/2] w-full object-cover transition-transform duration-500 group-hover:scale-105">
            </a>
            <div class="pt-4">
                <h3 class="text-lg font-semibold"><?= $title ?></h3>
                <p class="mt-2 text-sm leading-6 text-gray-500"><?= $subtitle ?></p>
            </div>
        </article>
    <?php endforeach; ?>
</div>
