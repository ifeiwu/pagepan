
<?php
return function (array $param): void {
    $ds = datastar();
    $block = $param['block'];
    $selector = '[data-block-id="' . $block['id'] . '"]';
    $pagenum = (int) ($param['pagenum'] ?? 0);

    $dataset = dataset($block);
    $items = $dataset->items($pagenum);

    // 没有数据时，结束加载并更新空状态
    if (empty($items)) {
        $nodata = $pagenum === 0;

        if ($nodata) {
            $ds->remove("$selector .skeleton-list");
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

        // 根据价格类型显示不同标签
        $badge = $item->price_type == 1
            ?
            '<span class="shrink-0 rounded-md p-1.25 leading-0 text-(--primary-foreground) bg-(--primary)">
                <svg width="16" height="16" fill="none" viewBox="0 0 24 24"><path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M12 4v16m8-8H4"/></svg>
            </span>'
            :
            '<span class="shrink-0 rounded-full px-2 py-0.5 text-xs text-white ' . $price_type['bg'] . '">' . $price_type['text'] . '</span>';

        $html .= <<<HTML
            <article class="min-w-0 overflow-hidden rounded-xl border border-(--border) bg-(--card)">
                <a href="{$link['url']}" target="{$link['target']}" class="block">
                    <div class="aspect-square">
                        <img src="{$image}" alt="{$title}" class="size-full object-cover" loading="lazy">
                    </div>
                </a>
                <div class="p-3 pt-2">
                    <h3 class="truncate text-sm">{$title}</h3>
                    <div class="mt-2 flex items-center justify-between gap-2">
                        <div class="font-semibold">
                            <span class="mr-0.5 text-xs font-normal text-red-600">¥</span>{$price}
                        </div>
                        {$badge}
                    </div>
                </div>
            </article>
        HTML;
    }

    $ds->append($html, "$selector .item-list");

    // 首次加载完成后移除骨架屏
    if ($pagenum === 0) {
        $ds->remove("$selector .skeleton-list");
    }

    $ds->signals([
        'pagenum' => ++$pagenum,
        'loadmore' => count($items) === $dataset->perpage
    ])->close();
};
