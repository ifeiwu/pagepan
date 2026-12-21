<ul data-component="<?= $component['path'] ?>" class="flex gap-2 [&>li>a]:block [&>li>a]:px-1 [&>li>a]:py-2 [&>li>a]:text-sm [&>li>a]:text-gray-600 [&>li[active]>a]:font-semibold [&>li[active]>a]:text-gray-900 [&>li[active]>a]:before:content-['【'] [&>li[active]>a]:after:content-['】'] [&>li[active]>a]:text-primary">
    <?php include dirname(__DIR__) . '/li-tpl.php' ?>
</ul>
