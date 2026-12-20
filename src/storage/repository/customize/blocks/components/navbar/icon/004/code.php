<ol class="flex justify-center gap-x-3 leading-none [&>li]:rounded-full [&>li]:border [&>li]:border-gray-300 [&>li]:p-1 [&>li>a]:text-gray-600 [&>li>a:hover]:text-gray-800">
    <?php
    foreach ($items as $item):
        $item = new \support\Item($item);
        ?>
        <li>
            <a href="<?= $item->get('link_url') ?>" target="<?= $item->get('link_target') ?>">
                <?= $item->getIcon() ?>
            </a>
        </li>
    <?php endforeach; ?>
</ol>