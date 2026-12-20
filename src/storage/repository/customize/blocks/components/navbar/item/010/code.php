<ul class="nav flex
        [&>li]:relative
        [&>li]:px-4 lg:[&>li]:px-6
        [&_a]:text-[0.9375rem]
        [&_a]:font-bold
        [&_a]:text-current/80
        [&>li:not(:last-child)]:after:absolute
        [&>li:not(:last-child)]:after:top-1/2
        [&>li:not(:last-child)]:after:right-1
        [&>li:not(:last-child)]:after:block
        [&>li:not(:last-child)]:after:h-3.75
        [&>li:not(:last-child)]:after:w-px
        [&>li:not(:last-child)]:after:bg-gray-400
        [&>li:not(:last-child)]:after:content-['']
        [&>li:not(:last-child)]:after:transform-[rotate(30deg)_translateY(-50%)]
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