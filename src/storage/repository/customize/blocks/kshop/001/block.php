<section class="<?= $block['class'] ?? 'py-10' ?>">
    <div class="<?= $setting['container.class'] ?? 'container-md' ?>">
        <?php $setting = $block['setting']; ?>
        <div class="w-full max-w-xl bg-white p-2.5 pt-6">
            <!-- 顶部信息 -->
            <div class="flex items-center justify-between">
                <!-- 品牌信息 -->
                <div class="flex items-center gap-2.5">
                    <img src="/images/logo.png" alt="美食达" class="size-9 object-contain">
                    <div class="flex flex-col gap-0.5">
                        <span class="text-xs text-gray-500"><?= $setting['block.welcome'] ?? '欢迎光临' ?></span>
                        <span class="text-base font-semibold leading-5 text-gray-900">美食达</span>
                    </div>
                </div>

                <!-- 营业时间 -->
                <div class="flex flex-col items-end gap-0.5">
                    <span class="text-sm font-semibold text-gray-900">营业时间</span>
                    <span class="flex items-center gap-1 text-xs text-gray-500">
                        <svg xmlns="http://www.w3.org/2000/svg" class="size-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5">
                            <circle cx="12" cy="12" r="9"/>
                            <path d="M12 7v5l3 2"/>
                        </svg>
                        全天
                    </span>
                </div>
            </div>

            <!-- 主标题 -->
            <h2 class="mt-5 text-xl font-bold leading-7 text-gray-900">
                订购新鲜食材，并将它们直接<br>
                送到您家门口。
            </h2>
        </div>
    </div>
</section>
