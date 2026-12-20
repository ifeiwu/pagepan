<nav data-component="<?= $component['path'] ?>" class="flex flex-wrap items-center justify-between gap-3 text-sm">
    <div class="text-muted-foreground">
        共 <span class="font-medium text-foreground"><?= $paginator->getTotalItems() ?></span> 条记录
    </div>
    <div class="pagination flex items-center gap-1">
        <?php
        $html = '';
        if ($paginator->getPrevPage()) {
            $html .= '<a href="' . $paginator->getPrevUrl() . '" class="inline-flex h-7 items-center rounded-full border px-3 hover:bg-accent">上一页</a>';
        } else {
            $html .= '<a aria-disabled="true" class="inline-flex h-7 items-center rounded-full border px-3 opacity-40 pointer-events-none">上一页</a>';
        }

        if ($paginator->getNumPages() === 1) {
            $html .= '<a href="'.$paginator->getPageUrl(1).'" class="flex h-7 px-3.5 items-center justify-center rounded-full bg-primary text-primary-foreground" aria-current="page">1</a>';
        }

        foreach ($paginator->getPages() as $page) {
            if ($page['url']) {
                $cls = $page['isCurrent'] ? ' bg-primary text-primary-foreground' : ' hover:bg-accent';
                $html .= '<a href="' . $page['url'] . '" class="flex h-7 px-3.5 items-center justify-center rounded-full' . $cls . '">' . $page['num'] . '</a>';
            } else {
                $html .= '<span class="px-2 text-muted-foreground">' . $page['num'] . '</span>';
            }
        }

        if ($paginator->getNextPage()) {
            $html .= '<a href="' . $paginator->getNextUrl() . '" class="inline-flex h-7 items-center rounded-full border px-3 hover:bg-accent">下一页</a>';
        } else {
            $html .= '<a aria-disabled="true" class="inline-flex h-7 items-center rounded-full border px-3 opacity-40 pointer-events-none">下一页</a>';
        }

        echo $html;
        ?>
    </div>
</nav>
