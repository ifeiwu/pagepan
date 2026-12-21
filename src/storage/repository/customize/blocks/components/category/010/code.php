<ul data-component="<?= $component['path'] ?>" class="flex flex-col gap-1 [&>li>a]:block [&>li>a]:border-l-3 [&>li>a]:border-transparent [&>li>a]:px-4 [&>li>a]:py-2 [&>li>a]:text-sm [&>li>a]:text-gray-600 [&>li[active]>a]:font-semibold [&>li[active]>a]:border-primary [&>li[active]>a]:bg-primary-foreground [&>li[active]>a]:text-primary">
    <?php include dirname(__DIR__) . '/li-tpl.php' ?>
</ul>
