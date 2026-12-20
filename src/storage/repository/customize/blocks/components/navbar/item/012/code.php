<ul class="nav flex
        [&_li]:relative
        [&>li]:px-4 lg:[&>li]:px-6
        [&_li::after]:content-['']
        [&_li::after]:absolute
        [&_li::after]:top-0
        [&_li::after]:bottom-0
        [&_li::after]:my-auto
        [&_li::after]:-right-0.5
        [&_li::after]:size-1
        [&_li::after]:rounded
        [&_li::after]:bg-current/40
        [&_li:last-child::after]:content-none
        [&_a]:text-[0.9375rem]
        [&_a]:font-bold
        [&_a]:text-current/80
        [&_a:hover]:text-primary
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