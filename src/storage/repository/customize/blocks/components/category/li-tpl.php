<?php
$alltext = $this->setting['category.alltext'] ?? '';
$allicon = $this->setting['category.allicon'] ?? '';
if ($alltext != '-' && $items) {
    $items = [(object) ['id' => null, 'title' => $alltext ?: '全部', 'icon' => $allicon ?: ''], ...$items];
}

foreach ($items as $item):
    $id = $item->id;
    $di = dataset_item($item, $block);

    if ($id) {
        $url = $di->getCategoryUrl();
        $active = $id == $route_cid ? 'active' : '';
    } else {
        $route_path = context('route.path');
        $route_cid = context('route.cid');
        $route_tag = context('route.tag');

        $url = "/$route_path";
        $active = ('all' == $route_cid && ! $route_tag) ? 'active' : '';
    }
    ?>
    <li <?= $active ?>>
        <a href="<?= $url ?>"><?= $di->getTitle() ?></a>
    </li>
<?php endforeach; ?>
