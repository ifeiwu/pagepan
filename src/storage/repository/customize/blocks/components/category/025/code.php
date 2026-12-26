<ul data-component="<?= $component['path'] ?>" class="flex flex-wrap items-center gap-2 [&>li>a]:block [&>li>a]:rounded-full [&>li>a]:border-2 [&>li>a]:px-3.5 [&>li>a]:py-1 [&>li>a]:text-sm [&>li>a]:text-gray-800 [&>li>a]:transition-colors [&>li>a:hover]:bg-gray-200 [&>li[active]>a]:border-primary [&>li[active]>a]:bg-primary [&>li[active]>a]:text-white">
    <?php include dirname(__DIR__) . '/li-tpl.php' ?>
</ul>
