<ul data-component="<?= $component['path'] ?>" class="flex flex-wrap gap-x-6 gap-y-4 [&>li>a]:flex [&>li>a]:flex-col [&>li>a]:items-center [&>li>a]:gap-2 [&>li>a]:text-sm [&>li>a]:text-gray-500 [&>li>a]:before:h-[2px] [&>li>a]:before:w-full [&>li>a]:before:rounded-full [&>li>a]:before:bg-gray-200 [&>li>a]:before:content-[''] [&>li[active]>a]:font-semibold [&>li[active]>a]:text-primary [&>li[active]>a]:before:bg-primary">
    <?php include dirname(__DIR__) . '/li-tpl.php' ?>
</ul>
