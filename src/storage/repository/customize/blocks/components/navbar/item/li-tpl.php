<?php
foreach ($items as $item):
    $di = dataset_item($item, $block);
    $url = $di->get('link_url');
?>
<li>
    <a href="<?= $url ?>" target="<?= $di->get('link_target') ?>" class="<?= $this->active($url); ?>">
        <?= $di->getTitle() ?>
    </a>
</li>
<?php endforeach; ?>
