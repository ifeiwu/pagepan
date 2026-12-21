<ul data-component="<?= $component['path'] ?>" class="flex flex-wrap gap-5 [&>li>a]:flex [&>li>a]:items-center [&>li>a]:gap-1.5 [&>li>a]:text-sm [&>li>a]:text-gray-600 [&>li>a]:before:size-3 [&>li>a]:before:rounded-full [&>li>a]:before:border [&>li>a]:before:border-gray-300 [&>li>a]:before:content-[''] [&>li[active]>a]:font-semibold [&>li[active]>a]:text-primary [&>li[active]>a]:before:border-4 [&>li[active]>a]:before:border-primary">
    <?php include dirname(__DIR__) . '/li-tpl.php' ?>
</ul>
