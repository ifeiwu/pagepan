<?php
return function (array $param) {
    $ds = datastar();

    $block = $param['block'];
    $selector = '[data-block-id="' . $block['id'] . '"]';
    $pagenum = intval($param['pagenum'] ?? 0);

    $dataset = dataset($block);
    $items = $dataset->items($pagenum);

    if (empty($items)) {
        if ($pagenum == 0) {
            $nodata = true;
            $ds->remove("$selector .skeleton-items");
        }

        $ds->signals(['loadmore' => false, 'nodata' => $nodata])->close();

        return;
    }

    $html = '';
    foreach ($items as $item) {
        $item->path = "/files/dataset/{$item->dataset_id}/{$item->id}";
        $di = dataset_item($item, $block);
        $title = $di->getTitle();
        $image = $di->getImage();
        $link = $di->getLink();
        $price = $di->get('price');
        $price_type = $di->getPriceType();

        $html .= <<<HTML
            <article class="min-w-0 overflow-hidden rounded-xl border border-(--border) bg-(--card)">
                <a href="{$link['url']}" target="{$link['target']}" class="block">
                    <div class="aspect-square">
                        <img src="{$image}" alt="<?= $title ?>" class="size-full object-cover" loading="lazy">
                    </div>
                </a>
                <div class="p-3 pt-2">
                    <h3 class="truncate text-sm">{$title}</h3>
                    <div class="mt-2 flex items-center justify-between gap-2">
                        <div class="font-semibold"><span class="mr-0.5 text-xs font-normal text-red-600">¥</span>{$price}</div>
                        <span class="shrink-0 rounded-full px-2 py-0.5 text-xs text-white {$price_type['bg']}">{$price_type['text']}</span>
                    </div>
                </div>
            </article>
        HTML;
    }

    $ds->append($html, "$selector .items");

    if ($pagenum == 0) {
        $ds->remove("$selector .skeleton-items");
    }

    $ds->signals(['pagenum' => ++$pagenum, 'loadmore' => count($items) == $dataset->perpage]);
    $ds->close();
};
