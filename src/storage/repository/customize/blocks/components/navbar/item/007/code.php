<ul class="nav flex
        gap-6 lg:gap-8
        [&_a]:relative
        [&_a]:text-[0.9375rem]
        [&_a]:text-current/80
        [&_a]:font-bold
        [&_a::after]:content-['']
        [&_a::after]:absolute
        [&_a::after]:left-0 [&_a::after]:right-0
        [&_a::after]:-bottom-1
        [&_a::after]:mx-auto
        [&_a::after]:h-0 [&_a::after]:w-0
        [&_a::after]:border-x-4 [&_a::after]:border-b-4
        [&_a::after]:border-t-0
        [&_a::after]:border-solid
        [&_a::after]:border-transparent
        [&_a::after]:border-b-primary
        [&_a::after]:opacity-0
        [&_a.active::after]:opacity-100
        [&_a:hover]:text-primary
        [&_a.active]:text-primary
        [&_a]:after:text-primary">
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