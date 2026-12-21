<nav data-component="<?= $component['path'] ?>" class="flex items-center justify-between gap-3 text-sm" aria-label="分页">
    <div class="text-muted-foreground">
        共 <span class="font-medium text-foreground"><?= $paginator->getTotalItems() ?></span> 条记录
    </div>

    <div class="flex items-center justify-center gap-1">
        <?php
        $html = '';
        $prev_icon = '<svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-chevron-left preview-icon"><path d="m15 18-6-6 6-6"/></svg>';
        $next_icon = '<svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-chevron-right preview-icon"><path d="m9 18 6-6-6-6"/></svg>';

        if ($paginator->getPrevPage()) {
            $html .= '<a href="' . $paginator->getPrevUrl() . '" class="flex size-9 items-center justify-center rounded-md border hover:border-primary">' . $prev_icon . '</a>';
        } else {
            $html .= '<a aria-disabled="true" class="flex size-9 items-center justify-center rounded-md border opacity-40 pointer-events-none">' . $prev_icon . '</a>';
        }

        if ($paginator->getNumPages() === 1) {
            $html .= '<a href="'.$paginator->getPageUrl(1).'" class="flex size-9 items-center justify-center rounded-md border-2 border-primary font-semibold text-primary" aria-current="page">1</a>';
        }

        foreach ($paginator->getPages() as $page) {
            if ($page['url']) {
                $cls = $page['isCurrent'] ? ' border-2 border-primary font-semibold text-primary' : ' border hover:border-primary';
                $html .= '<a href="' . $page['url'] . '" class="flex size-9 items-center justify-center rounded-md' . $cls . '">' . $page['num'] . '</a>';
            } else {
                $html .= '<span class="flex h-9 items-center border-y border-r px-3 text-muted-foreground">' . $page['num'] . '</span>';
            }
        }

        if ($paginator->getNextPage()) {
            $html .= '<a href="' . $paginator->getNextUrl() . '" class="flex size-9 items-center justify-center rounded-md border hover:border-primary">' . $next_icon . '</a>';
        } else {
            $html .= '<a aria-disabled="true" class="flex size-9 items-center justify-center rounded-md border opacity-40 pointer-events-none">' . $next_icon . '</a>';
        }

        echo $html;
        ?>
    </div>
</nav>
