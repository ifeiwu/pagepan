<ul class="nav flex
        gap-2 lg:gap-4
        [&_a]:rounded-full
        [&_a]:px-4
        [&_a]:py-1.5
        [&_a]:font-bold
        [&_a]:text-current/80
        [&_a]:text-[0.9375rem]
        [&_a:hover:not(.active)]:text-primary
        [&_a.active]:bg-primary
        [&_a.active]:text-primary-foreground">
    <?php
    foreach ($items as $item):
        $item = new \support\Item($item);
        $url = $item->get('link_url');
        ?>
        <li>
            <a href="<?= $url ?>" target="<?= $item->get('link_target') ?>" class="<?= $this->active($url); ?>">
                <?= $item->getTitle() ?>
            </a>
        </li>
    <?php endforeach; ?>
</ul>