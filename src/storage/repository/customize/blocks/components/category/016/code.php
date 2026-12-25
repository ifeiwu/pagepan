<ul data-component="<?= $component['path'] ?>" class="flex flex-wrap gap-x-6 gap-y-3 [&>li>a]:flex [&>li>a]:flex-col [&>li>a]:items-center [&>li>a]:gap-0.5 [&>li>a]:text-sm [&>li>a]:text-gray-500 [&>li>a]:after:size-1 [&>li>a]:after:rounded-full [&>li>a]:after:bg-transparent [&>li>a]:after:content-[''] [&>li[active]>a]:font-semibold [&>li[active]>a]:text-primary [&>li[active]>a]:after:bg-primary">
    <?php include dirname(__DIR__) . '/li-tpl.php' ?>
</ul>
