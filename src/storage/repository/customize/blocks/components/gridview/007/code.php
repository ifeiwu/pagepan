<div data-component="<?= $component['path'] ?>" class="columns-1 gap-6 sm:columns-2 lg:columns-3">
    <?php
    foreach ($items as $item):
        $pid = $item->pid;
        $item->path = "/files/dataset/{$item->dataset_id}/{$item->id}";
        $di = dataset_item($item, $block);
        $title = $di->getTitle();
        $image = $di->getImage();
        $created = $di->get('created');
        $link = $di->getLink();
        $category = $pid ? current(array_filter($categorys, fn($category) => $category->id == $pid)) : [];
    ?>
        <article class="mb-6 break-inside-avoid">
            <a href="<?= $link['url'] ?>" target="<?= $link['target'] ?>" class="group block">
                <img src="<?= $image ?>" alt="<?= $title ?>" class="w-full rounded-lg" loading="lazy">
                <h3 class="mt-3 font-medium"><?= $title ?></h3>
                <p class="mt-1 text-xs text-(--muted-foreground)"><?= $category->title ?? '' ?> · <?= date('Y', strtotime($created)) ?></p>
            </a>
        </article>
    <?php endforeach; ?>
</div>
