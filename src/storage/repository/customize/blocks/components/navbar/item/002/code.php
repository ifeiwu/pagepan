<ul class="nav flex
        gap-6 lg:gap-8
        [&_a]:text-[0.9375rem]
        [&_a]:font-bold
        [&_a]:text-current/80
        [&_a]:hover:text-primary
        [&_a.active]:text-primary">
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
