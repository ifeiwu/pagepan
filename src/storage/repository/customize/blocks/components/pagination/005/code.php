<nav data-component="<?= $component['path'] ?>" class="flex items-center justify-between gap-3 text-sm" aria-label="分页">
    <div class="text-muted-foreground">
        共 <span class="font-medium text-foreground"><?= $paginator->getTotalItems() ?></span> 条记录
    </div>

    <div class="flex items-center justify-center gap-1.5 text-sm">
        <?php
        $html = '';
        $prev_icon = '<svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-chevron-left preview-icon"><path d="m15 18-6-6 6-6"/></svg>';
        $next_icon = '<svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-chevron-right preview-icon"><path d="m9 18 6-6-6-6"/></svg>';

        if ($paginator->getPrevPage()) {
            $html .= '<a href="' . $paginator->getPrevUrl() . '" class="flex size-9 items-center justify-center rounded-md bg-card shadow-sm hover:bg-accent">' . $prev_icon . '</a>';
        } else {
            $html .= '<a aria-disabled="true" class="flex size-9 items-center justify-center rounded-md bg-card shadow-sm opacity-40 pointer-events-none">' . $prev_icon . '</a>';
        }

        if ($paginator->getNumPages() === 1) {
            $html .= '<a href="'.$paginator->getPageUrl(1).'" class="flex size-9 items-center justify-center rounded-md bg-primary text-primary-foreground shadow-sm" aria-current="page">1</a>';
        }

        foreach ($paginator->getPages() as $page) {
            if ($page['url']) {
                $cls = $page['isCurrent'] ? ' bg-primary text-primary-foreground shadow-sm' : ' bg-card shadow-sm hover:bg-accent';
                $html .= '<a href="' . $page['url'] . '" class="flex size-9 items-center justify-center rounded-md' . $cls . '">' . $page['num'] . '</a>';
            } else {
                $html .= '<span class="flex size-9 items-center justify-center rounded-md bg-card shadow-sm">' . $page['num'] . '</span>';
            }
        }

        if ($paginator->getNextPage()) {
            $html .= '<a href="' . $paginator->getNextUrl() . '" class="flex size-9 items-center justify-center rounded-md bg-card shadow-sm hover:bg-accent">' . $next_icon . '</a>';
        } else {
            $html .= '<a aria-disabled="true" class="flex size-9 items-center justify-center rounded-md bg-card shadow-sm opacity-40 pointer-events-none">' . $next_icon . '</a>';
        }

        echo $html;
        ?>
    </div>
</nav>
