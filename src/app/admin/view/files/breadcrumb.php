<nav id="breadcrumb-path" class="breadcrumb">
    <?php foreach ($items as $index => $item): ?>
        <?php if ($index > 0): ?>
            <span class="breadcrumb-separator" aria-hidden="true">
                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="m9 18 6-6-6-6"/></svg>
            </span>
        <?php endif; ?>

        <button class="breadcrumb-item <?= $index === array_key_last($items) ? 'font-semibold' : '' ?>"
                data-on:click="$curdir='<?= htmlspecialchars($item['path']) ?>'">
            <?= htmlspecialchars($item['name']) ?>
        </button>
    <?php endforeach; ?>
</nav>