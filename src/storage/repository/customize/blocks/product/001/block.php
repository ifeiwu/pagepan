<section class="<?= $block['class'] ?? 'py-10' ?>">
    <?php
    $setting = $block['setting'];
    $dataset = dataset($block);
    $categorys = $dataset->categorys();
    ?>
    <div class="<?= $setting['container.class'] ?? 'container-sm' ?>">
        <div class="<?= $setting['category.class'] ?? 'pb-5' ?>">
            <?php $this->component('category', $block, ['items' => $categorys]) ?>
        </div>
        <div class="<?= $setting['gridview.class'] ?? '' ?>">
            <div class="item-list grid grid-cols-2 gap-2 sm:gap-4 md:gap-6"></div>
            
            <div data-signals="{loadmore:true,nodata:false}" data-indicator="fetching" data-on-intersect="$loadmore && !$fetching && @post(`/page-block/query/<?= $block['id'] ?>`)"></div>

            <div class="skeleton-list grid grid-cols-2 gap-2 sm:gap-4 md:gap-6">
                <?php for ($i = 0; $i < 6; $i++): ?>
                    <article class="min-w-0 overflow-hidden rounded-xl border border-(--border) bg-(--card) animate-pulse">
                        <div class="aspect-square bg-(--muted)"></div>
                        <div class="p-3 pt-2">
                            <div class="h-4 w-3/4 rounded bg-(--muted)"></div>
                            <div class="mt-2 flex items-center justify-between gap-2">
                                <div class="h-5 w-12 rounded bg-(--muted)"></div>
                                <div class="h-5 w-12 rounded-full bg-(--muted)"></div>
                            </div>
                        </div>
                    </article>
                <?php endfor; ?>
            </div>
            
            <div class="flex justify-center my-5 text-gray-500 text-sm">
                <div data-show="$fetching && !$nodata">
                    <span class="text-muted-foreground">加载中...</span>
                </div>
                <div data-show="!$fetching && $nodata">没有找到相关记录</div>
                <div data-show="!$fetching && !$loadmore && !$nodata">已经到底了</div>
            </div>
        </div>
    </div>
</section>
