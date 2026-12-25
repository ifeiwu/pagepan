<ul data-component="<?= $component['path'] ?>" class="flex flex-wrap gap-x-6 gap-y-3 [&>li>a]:flex [&>li>a]:items-center [&>li>a]:gap-1 [&>li>a]:text-sm [&>li>a]:text-gray-600 [&>li[active]>a]:font-semibold [&>li[active]>a]:text-primary [&>li[active]>a]:after:content-['✓']">
    <?php include dirname(__DIR__) . '/li-tpl.php' ?>
</ul>
