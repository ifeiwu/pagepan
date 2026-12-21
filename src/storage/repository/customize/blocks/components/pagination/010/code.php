<nav data-component="<?= $component['path'] ?>" class="flex items-center justify-center gap-3 text-sm" aria-label="分页">
    <?php
    $html = '';
    $prev_icon = '<svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-chevron-left preview-icon"><path d="m15 18-6-6 6-6"/></svg>';

    if ($paginator->getPrevPage()) {
        $html .= '<a href="' . $paginator->getPrevUrl() . '" class="text-muted-foreground hover:text-foreground">' . $prev_icon . '</a>';
    } else {
        $html .= '<a aria-disabled="true" class="text-muted-foreground opacity-40 pointer-events-none">' . $prev_icon . '</a>';
    }

    echo $html;
    ?>
    <span class="tabular-nums">
        <strong><?= sprintf('%02d', $paginator->getCurrentPage()) ?></strong><span class="text-muted-foreground"> / <?= sprintf('%02d', $paginator->getNumPages()) ?></span>
    </span>
    <?php
    $html = '';
    $next_icon = '<svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-chevron-right preview-icon"><path d="m9 18 6-6-6-6"/></svg>';

    if ($paginator->getNextPage()) {
        $html .= '<a href="' . $paginator->getNextUrl() . '" class="text-muted-foreground hover:text-foreground">' . $next_icon . '</a>';
    } else {
        $html .= '<a aria-disabled="true" class="text-muted-foreground opacity-40 pointer-events-none">' . $next_icon . '</a>';
    }

    echo $html;
    ?>
</nav>
