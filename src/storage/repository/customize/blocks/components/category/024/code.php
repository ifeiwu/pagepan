<ul data-component="<?= $component['path'] ?>" class="flex flex-wrap items-center gap-x-4 gap-y-3 [&>li]:relative [&>li:not(:last-child)]:after:absolute [&>li:not(:last-child)]:after:right-0 [&>li:not(:last-child)]:after:top-1/2 [&>li:not(:last-child)]:after:h-1/2 [&>li:not(:last-child)]:after:w-px [&>li:not(:last-child)]:after:-translate-y-1/2 [&>li:not(:last-child)]:after:bg-gray-300 [&>li>a]:block [&>li>a]:pr-4 [&>li>a]:text-sm [&>li>a]:text-gray-500 [&>li[active]>a]:font-semibold [&>li[active]>a]:text-primary">
    <?php include dirname(__DIR__) . '/li-tpl.php' ?>
</ul>
