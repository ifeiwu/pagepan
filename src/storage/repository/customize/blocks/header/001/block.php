<header class="pb-12">
    <style>
        @scope {
            .sns > li {
                position: relative;
            }

            .sns > li::before {
                content: "";
                display: block;
                height: 13px;
                width: 1px;
                background: #aaa;
                transform: rotate(15deg) translateY(-50%);
                position: absolute;
                top: 50%;
                right: 1px;
            }

            .sns li:last-child:before {
                display: none;
            }
        }
    </style>

    <div class="container-fluid">
        <div class="relative h-44 bg-cover bg-center bg-no-repeat lg:h-64 bg-[url(https://uikit.pagepan.test/assets/photo/4000/13.png)]">
            <div class="absolute bottom-0 left-1/2 -translate-x-1/2">
                <img src="https://uikit.pagepan.test/assets/photo/12-5.png" class="size-16 rounded-full lg:size-20 translate-y-1/2" alt="">
            </div>
        </div>

        <div class="px-2.5">
            <h1 class="mt-16 text-center font-bold text-xl lg:mt-20">Ray 个人商店</h1>

            <p class="mx-auto mt-4 mb-4 max-w-xl text-center leading-[1.8] text-[15px]">
                为用户提供可视化网页设计，构建更好的基于响应式的网站用户体验。这是一个非常强大的网页设计组件，即能拼装成套轻质网页。
            </p>

            <ul class="sns mb-0 flex flex-wrap justify-center">
                <li class="mb-2.5 px-3 md:mb-0">
                    <a href="#" class="text-[13px] md:text-sm">Twitter</a>
                </li>
                <li class="mb-2.5 px-3 md:mb-0">
                    <a href="#" class="text-[13px] md:text-sm">Instagram</a>
                </li>
                <li class="mb-2.5 px-3 md:mb-0">
                    <a href="#" class="text-[13px] md:text-sm">YouTube</a>
                </li>
            </ul>
        </div>
    </div>
</header>