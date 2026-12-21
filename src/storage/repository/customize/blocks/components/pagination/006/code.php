<nav data-component="<?= $component['path'] ?>" class="flex items-center justify-between gap-4" aria-label="分页">
    <div>
        <p class="text-xs text-muted-foreground">当前页码</p>
        <p class="text-2xl font-semibold tabular-nums">
            <?= sprintf('%02d', $paginator->getCurrentPage()) ?> <span class="text-sm font-normal text-muted-foreground">/ <?= sprintf('%02d', $paginator->getNumPages()) ?></span>
        </p>
    </div>

    <div class="flex items-center gap-2">
        <?php
        $html = '';
        $prev_icon = '<svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-chevron-left preview-icon"><path d="m15 18-6-6 6-6"/></svg>';
        $next_icon = '<svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-chevron-right preview-icon"><path d="m9 18 6-6-6-6"/></svg>';

        if ($paginator->getPrevPage()) {
            $html .= '<a href="' . $paginator->getPrevUrl() . '" class="flex size-9 items-center justify-center rounded-md border hover:bg-accent">' . $prev_icon . '</a>';
        } else {
            $html .= '<a aria-disabled="true" class="flex size-9 items-center justify-center rounded-md border opacity-40 pointer-events-none">' . $prev_icon . '</a>';
        }

        if ($paginator->getNextPage()) {
            $html .= '<a href="' . $paginator->getNextUrl() . '" class="flex size-9 items-center justify-center rounded-md border hover:bg-accent">' . $next_icon . '</a>';
        } else {
            $html .= '<a aria-disabled="true" class="flex size-9 items-center justify-center rounded-md border opacity-40 pointer-events-none">' . $next_icon . '</a>';
        }

        echo $html;
        ?>
    </div>
</nav>
