<nav data-component="<?= $component['path'] ?>" class="flex items-center justify-center gap-4" aria-label="分页">
    <span class="text-4xl font-light tabular-nums tracking-tight"><?= sprintf('%02d', $paginator->getCurrentPage()) ?></span>
    <span class="h-9 w-px bg-border"></span>
    <div class="flex flex-col gap-1">
        <span class="text-xs tracking-widest text-muted-foreground">PAGE / <?= sprintf('%02d', $paginator->getNumPages()) ?></span>
        <div class="flex gap-3">
            <?php
            $html = '';
            $prev_icon = '<svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-chevron-left preview-icon"><path d="m15 18-6-6 6-6"/></svg>';
            $next_icon = '<svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-chevron-right preview-icon"><path d="m9 18 6-6-6-6"/></svg>';

            if ($paginator->getPrevPage()) {
                $html .= '<a href="' . $paginator->getPrevUrl() . '">' . $prev_icon . '</a>';
            } else {
                $html .= '<a aria-disabled="true" class="opacity-40 pointer-events-none">' . $prev_icon . '</a>';
            }

            if ($paginator->getNextPage()) {
                $html .= '<a href="' . $paginator->getNextUrl() . '">' . $next_icon . '</a>';
            } else {
                $html .= '<a aria-disabled="true" class="opacity-40 pointer-events-none">' . $next_icon . '</a>';
            }

            echo $html;
            ?>
        </div>
    </div>
</nav>
