<div class="w-full max-w-full px-3 mb-6 sm:w-1/2 xl:w-1/4">
    <div
        class="relative flex flex-col min-w-0 break-words bg-white shadow-xl dark:bg-slate-850 rounded-2xl bg-clip-border">
        <div class="flex-auto p-4">
            <div class="flex flex-row -mx-3">
                <div class="flex-none w-2/3 max-w-full px-3">
                    <div>
                        <p class="mb-0 text-sm font-semibold uppercase dark:text-white dark:opacity-60">
                            {{ $title }}</p>
                        <h5 class="mb-2 font-bold dark:text-white">{{ $value }}</h5>
                        <p class="mb-0 dark:text-white dark:opacity-60">
                            <span class="text-sm font-bold text-emerald-500">{{ $change }}</span>
                            {{ $subtitle }}
                        </p>
                    </div>
                </div>
                <div class="px-3 text-right basis-1/3">
                    <div
                        class="inline-block w-12 h-12 text-center rounded-circle bg-gradient-to-tl {{ $color }}">
                        <i class="ni text-lg text-white relative top-3.5 {{ $icon }}"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
