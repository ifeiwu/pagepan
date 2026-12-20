<ol class="flex justify-center gap-x-4 icon [&_a]:text-gray-600 [&_a:hover]:text-gray-800">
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