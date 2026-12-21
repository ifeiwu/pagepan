<ul data-component="<?= $component['path'] ?>" class="flex flex-col gap-1 [&>li>a]:flex [&>li>a]:items-center [&>li>a]:gap-3 [&>li>a]:rounded-md [&>li>a]:px-3 [&>li>a]:py-2 [&>li>a]:text-sm [&>li>a]:text-gray-600 [&>li>a]:before:h-5 [&>li>a]:before:w-1 [&>li>a]:before:rounded-full [&>li>a]:before:bg-transparent [&>li>a]:before:content-[''] [&>li[active]>a]:font-semibold [&>li[active]>a]:bg-primary-foreground [&>li[active]>a]:text-primary [&>li[active]>a]:before:bg-primary">
    <?php include dirname(__DIR__) . '/li-tpl.php' ?>
</ul>
