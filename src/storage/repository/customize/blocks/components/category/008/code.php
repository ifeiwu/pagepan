<ul data-component="<?= $component['path'] ?>" class="flex w-full flex-nowrap gap-1 overflow-x-auto rounded-lg bg-gray-100 p-1 [&>li]:shrink-0 [&>li]:flex-1 [&>li>a]:block [&>li>a]:text-nowrap [&>li>a]:rounded-md [&>li>a]:px-3 [&>li>a]:py-2 [&>li>a]:text-center [&>li>a]:text-sm [&>li[active]>a]:font-semibold [&>li>a]:text-gray-600 [&>li[active]>a]:bg-white [&>li[active]>a]:text-primary [&>li[active]>a]:shadow-sm">
    <?php include dirname(__DIR__) . '/li-tpl.php' ?>
</ul>
