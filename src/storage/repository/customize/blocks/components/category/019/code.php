<ul data-component="<?= $component['path'] ?>" class="flex flex-wrap gap-x-4 gap-y-3 [&>li>a]:block [&>li>a]:text-sm [&>li>a]:text-gray-600 [&>li[active]>a]:font-semibold [&>li[active]>a]:text-gray-900 [&>li[active]>a]:before:content-['【'] [&>li[active]>a]:after:content-['】'] [&>li[active]>a]:text-primary">
    <?php include dirname(__DIR__) . '/li-tpl.php' ?>
</ul>
