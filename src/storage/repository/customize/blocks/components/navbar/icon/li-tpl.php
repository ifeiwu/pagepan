<?php
foreach ($items as $item):
    $di = dataset_item($item, $block);
?>
<li>
    <a href="<?= $di->get('link_url') ?>" target="<?= $di->get('link_target') ?>">
        <?= $di->getIcon() ?>
    </a>
</li>
<?php endforeach; ?>
