<ul data-component="<?= $component['path'] ?>" class="flex flex-wrap gap-x-5 gap-y-3 [&>li>a]:flex [&>li>a]:items-center [&>li>a]:gap-1.5 [&>li>a]:text-sm [&>li[active]>a]:font-semibold [&>li>a]:text-gray-600 [&>li[active]>a]:text-primary [&>li[active]>a]:before:size-1.5 [&>li[active]>a]:before:rounded-full [&>li[active]>a]:before:bg-primary [&>li[active]>a]:before:content-['']">
    <?php include dirname(__DIR__) . '/li-tpl.php' ?>
</ul>
