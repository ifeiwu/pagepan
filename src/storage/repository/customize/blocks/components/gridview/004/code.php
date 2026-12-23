<div data-component="<?= $component['path'] ?>" class="grid grid-cols-1 gap-6 sm:grid-cols-2 lg:grid-cols-3">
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
        <article>
            <a href="<?= $link['url'] ?>" target="<?= $link['target'] ?>" class="group block">
                <div class="aspect-[4/3] overflow-hidden rounded-xl bg-(--muted)">
                    <img src="<?= $image ?>" alt="<?= $title ?>" class="size-full object-cover transition duration-500 group-hover:scale-105" loading="lazy">
                </div>
                <h3 class="mt-4 font-semibold"><?= $title ?></h3>
                <p class="mt-1 text-xs text-(--muted-foreground)"><?= $category->title ?? '' ?> · <?= date('Y-m-d', strtotime($created)) ?></p>
            </a>
        </article>
    <?php endforeach; ?>
</div>
