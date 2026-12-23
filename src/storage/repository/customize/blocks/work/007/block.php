<section class="<?= $block['class'] ?? 'py-10' ?>">
    <?php
    $setting = $block['setting'];
    $dataset = dataset($block);
    $categorys = $dataset->categorys();
    $paginate = $dataset->paginate();
    ?>
    <div class="<?= $setting['container.class'] ?? 'container-lg' ?>">
        <div class="<?= $setting['category.class'] ?? 'pb-5' ?>">
            <?php $this->component('category', $block, ['items' => $categorys]) ?>
        </div>
        <div class="<?= $setting['gridview.class'] ?? '' ?>">
            <?php $this->component('gridview', $block, ['items' => $paginate->items(), 'categorys' => $categorys]) ?>
        </div>
        <div class="<?= $setting['pagination.class'] ?? 'pt-10' ?>">
            <?php $this->component('pagination', $block, ['paginator' => $dataset->paginator($paginate->total())]) ?>
        </div>
    </div>
</section>