<nav data-component="<?= $component['path'] ?>" class="flex items-center justify-between text-sm">
    <?php
    $html = '';
    $prev_icon = '<svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-chevron-left preview-icon"><path d="m15 18-6-6 6-6"/></svg>';
    $next_icon = '<svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-chevron-right preview-icon"><path d="m9 18 6-6-6-6"/></svg>';

    if ($paginator->getPrevPage()) {
        $html .= '<a href="' . $paginator->getPrevUrl() . '" class="flex items-center gap-1 text-muted-foreground hover:text-foreground">' . $prev_icon . '上一页</a>';
    } else {
        $html .= '<a aria-disabled="true" class="flex items-center gap-1 text-muted-foreground opacity-40 pointer-events-none">' . $prev_icon . '上一页</a>';
    }

    $html .= '<div class="flex items-center gap-4">';

    if ($paginator->getNumPages() === 1) {
        $html .= '<a href="'.$paginator->getPageUrl(1).'" class="font-bold text-primary" aria-current="page">1</a>';
    }

    foreach ($paginator->getPages() as $page) {
        if ($page['url']) {
            $cls = $page['isCurrent'] ? 'font-bold text-primary' : 'text-muted-foreground';
            $html .= '<a href="' . $page['url'] . '" class="' . $cls . '">' . $page['num'] . '</a>';
        } else {
            $html .= '<span class="text-muted-foreground">' . $page['num'] . '</span>';
        }
    }
    $html .= '</div>';

    if ($paginator->getNextPage()) {
        $html .= '<a href="' . $paginator->getNextUrl() . '" class="flex items-center gap-1 text-muted-foreground hover:text-foreground">下一页' . $next_icon . '</a>';
    } else {
        $html .= '<a aria-disabled="true" class="flex items-center gap-1 text-muted-foreground opacity-40 pointer-events-none">下一页' . $next_icon . '</a>';
    }

    echo $html;
    ?>
</nav>
