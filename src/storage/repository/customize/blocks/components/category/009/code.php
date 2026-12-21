<ul data-component="<?= $component['path'] ?>" class="flex flex-col gap-3 [&>li>a]:flex [&>li>a]:items-center [&>li>a]:gap-2 [&>li>a]:text-sm [&>li>a]:text-gray-500 [&>li>a:hover]:text-gray-900 [&>li>a]:before:size-2 [&>li>a]:before:rounded-full [&>li>a]:before:bg-gray-300 [&>li>a]:before:content-[''] [&>li[active]>a]:font-semibold [&>li[active]>a]:text-primary [&>li[active]>a]:before:bg-primary">
    <?php include dirname(__DIR__) . '/li-tpl.php' ?>
</ul>
