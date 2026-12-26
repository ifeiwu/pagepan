<ul data-component="<?= $component['path'] ?>" class="flex flex-wrap gap-x-4 gap-y-3 items-center [&>li>a]:block [&>li>a]:pr-4 [&>li>a]:text-sm [&>li>a]:text-gray-500 [&>li:not(:last-child)]:border-r [&>li:not(:last-child)]:border-gray-300 [&>li[active]>a]:font-semibold [&>li[active]>a]:text-primary">
    <?php include dirname(__DIR__) . '/li-tpl.php' ?>
</ul>
