<button type="button" class="menubtn py-0 px-2
            text-[var(--menubtn-color,var(--mix-10))]
            hover:text-[var(--menubtn-active-color,var(--mix))]
            [&.active]:text-[var(--menubtn-active-color,var(--mix))]
            [&_rect]:transition-transform
            [&_rect]:duration-[250ms]
            [&.active_svg>rect:nth-child(2)]:-translate-x-[5px]
            [&.active_svg>rect:nth-child(3)]:-translate-x-[15px]" title="菜单">
    <svg width="24" height="24" viewbox="0 0 24 24" fill="currentColor">
        <rect x="0" y="3" width="24" height="1"></rect>
        <rect x="0" y="11" width="24" height="1"></rect>
        <rect x="0" y="19" width="24" height="1"></rect>
    </svg>
</button>

<div class="menuopen absolute left-0 right-0 z-50 w-full py-6 bg-white/50 backdrop-blur-xs
            h-0 opacity-0 invisible
            transition-opacity duration-300 ease-[ease]
            [&.show]:h-auto
            [&.show]:opacity-100
            [&.show]:visible
            group/menuopen">
    <div class="content -translate-y-2.5 transition-transform duration-500 ease-[ease] group-[.show]/menuopen:translate-y-0 [&_ul]:flex-col [&_ul]:items-center [&_ul]:gap-4">
        <?php $this->component('navbar.item', $block, ['items' => $navs]); ?>
        <div class="mt-5">
            <?php $this->component('navbar.icon', $block, ['items' => $icons]); ?>
        </div>
    </div>
</div>

<script>
    (function () {
        const block = document.currentScript.closest('section');
        const menubtn = block.querySelector('.menubtn');
        if (menubtn) {
            menubtn.addEventListener('click', function () {
                const menuopen = block.querySelector('.menuopen');
                const navbar = block.querySelector('.navbar') || block;
                if (menuopen) {
                    menubtn.classList.toggle('active')
                    menuopen.style.top = navbar.offsetHeight + 'px';
                    menuopen.classList.toggle('show');
                }
            });
        }
    })();
</script>