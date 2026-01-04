<aside
    class="fixed inset-y-0 flex-wrap items-center justify-between block w-full p-0 my-4 overflow-y-auto antialiased transition-transform duration-200 -translate-x-full bg-white border-0 shadow-xl dark:shadow-none dark:bg-slate-850 max-w-64 ease-nav-brand z-990 xl:ml-6 rounded-2xl xl:left-0 xl:translate-x-0"
    aria-expanded="false">
    <div class="h-19">
        <i class="absolute top-0 right-0 p-4 opacity-50 cursor-pointer fas fa-times dark:text-white text-slate-400 xl:hidden"
            sidenav-close></i>
        <a class="block px-8 py-6 m-0 text-sm whitespace-nowrap dark:text-white text-slate-700"
            href="https://demos.creative-tim.com/argon-dashboard-tailwind/pages/dashboard.html" target="_blank">
            <span class="ml-1 font-semibold transition-all duration-200 ease-nav-brand">Travel Gank</span>
        </a>
    </div>

    <hr
        class="h-px mt-0 bg-transparent bg-gradient-to-r from-transparent via-black/40 to-transparent dark:bg-gradient-to-r dark:from-transparent dark:via-white dark:to-transparent" />

    @php
        $isVisitor = auth()->user()->role === 'pengunjung';
    @endphp

    <div class="items-center block w-auto max-h-screen overflow-auto h-sidenav grow basis-full">
        <ul class="flex flex-col pl-0 mb-0">
            <!-- Dashboard -->
            <li class="mt-0.5 w-full">
                <a class="py-2.7 bg-blue-500/13 text-sm ease-nav-brand mx-2 flex items-center rounded-lg px-4 font-semibold text-slate-700 dark:text-white dark:opacity-80 transition-colors"
                    href="{{ route('dashboard') }}">
                    <div class="mr-2 flex h-8 w-8 items-center justify-center rounded-lg text-blue-500">
                        <i class="ni ni-tv-2"></i>
                    </div>
                    <span class="ml-1">Dashboard</span>
                </a>
            </li>
            @unless(!$isVisitor)

            <li class="mt-0.5 w-full">
                <a href="beli-tiket"
                    class="py-2.7 text-sm ease-nav-brand mx-2 flex items-center rounded-lg px-4 text-slate-700 dark:text-white dark:opacity-80">
                    <div class="mr-2 flex h-8 w-8 items-center justify-center rounded-lg text-emerald-500">
                        <i class="ni ni-single-02"></i>
                    </div>
                    <span class="ml-1">Beli Tiket</span>
                </a>
            </li>
            @endunless
         

            @unless($isVisitor)
                <li class="mt-0.5 w-full">
                    <a href="{{ route('users.index') }}"
                        class="py-2.7 text-sm ease-nav-brand mx-2 flex items-center rounded-lg px-4 text-slate-700 dark:text-white dark:opacity-80">
                        <div class="mr-2 flex h-8 w-8 items-center justify-center rounded-lg text-emerald-500">
                            <i class="ni ni-single-02"></i>
                        </div>
                        <span class="ml-1">Users</span>
                    </a>
                </li>

                <li class="mt-0.5 w-full">
                    <a href="{{ route('orders.index') }}"
                        class="py-2.7 text-sm ease-nav-brand mx-2 flex items-center rounded-lg px-4 text-slate-700 dark:text-white dark:opacity-80">
                        <div class="mr-2 flex h-8 w-8 items-center justify-center rounded-lg text-orange-500">
                            <i class="ni ni-cart"></i>
                        </div>
                        <span class="ml-1">Orders</span>
                    </a>
                </li>

                <li class="mt-0.5 w-full">
                    <a href="{{ route('payments.index') }}"
                        class="py-2.7 text-sm ease-nav-brand mx-2 flex items-center rounded-lg px-4 text-slate-700 dark:text-white dark:opacity-80">
                        <div class="mr-2 flex h-8 w-8 items-center justify-center rounded-lg text-green-500">
                            <i class="ni ni-credit-card"></i>
                        </div>
                        <span class="ml-1">Payments</span>
                    </a>
                </li>

                <li class="mt-0.5 w-full">
                    <a href="{{ route('packages.index') }}"
                        class="py-2.7 text-sm ease-nav-brand mx-2 flex items-center rounded-lg px-4 text-slate-700 dark:text-white dark:opacity-80">
                        <div class="mr-2 flex h-8 w-8 items-center justify-center rounded-lg text-cyan-500">
                            <i class="ni ni-bullet-list-67"></i>
                        </div>
                        <span class="ml-1">Packages</span>
                    </a>
                </li>

                <li class="mt-0.5 w-full">
                    <a href="{{ route('destinations.index') }}"
                        class="py-2.7 text-sm ease-nav-brand mx-2 flex items-center rounded-lg px-4 text-slate-700 dark:text-white dark:opacity-80">
                        <div class="mr-2 flex h-8 w-8 items-center justify-center rounded-lg text-fuchsia-500">
                            <i class="ni ni-pin-3"></i>
                        </div>
                        <span class="ml-1">Destinations</span>
                    </a>
                </li>

                <li class="mt-0.5 w-full">
                    <a href="{{ route('articles.index') }}"
                        class="py-2.7 text-sm ease-nav-brand mx-2 flex items-center rounded-lg px-4 text-slate-700 dark:text-white dark:opacity-80">
                        <div class="mr-2 flex h-8 w-8 items-center justify-center rounded-lg text-indigo-500">
                            <i class="ni ni-single-copy-04"></i>
                        </div>
                        <span class="ml-1">Articles</span>
                    </a>
                </li>

                <li class="mt-0.5 w-full">
                    <a href="{{ route('testimonials.index') }}"
                        class="py-2.7 text-sm ease-nav-brand mx-2 flex items-center rounded-lg px-4 text-slate-700 dark:text-white dark:opacity-80">
                        <div class="mr-2 flex h-8 w-8 items-center justify-center rounded-lg text-yellow-500">
                            <i class="ni ni-satisfied"></i>
                        </div>
                        <span class="ml-1">Testimonials</span>
                    </a>
                </li>

                <li class="mt-0.5 w-full">
                    <a href="{{ route('tickets.index') }}"
                        class="py-2.7 text-sm ease-nav-brand mx-2 flex items-center rounded-lg px-4 text-slate-700 dark:text-white dark:opacity-80">
                        <div class="mr-2 flex h-8 w-8 items-center justify-center rounded-lg text-red-600">
                            <i class="ni ni-tag"></i>
                        </div>
                        <span class="ml-1">Tickets</span>
                    </a>
                </li>

                <li class="mt-0.5 w-full">
                    <a href="{{ route('discounts.index') }}"
                        class="py-2.7 text-sm ease-nav-brand mx-2 flex items-center rounded-lg px-4 text-slate-700 dark:text-white dark:opacity-80">
                        <div class="mr-2 flex h-8 w-8 items-center justify-center rounded-lg text-pink-500">
                            <i class="ni ni-badge"></i>
                        </div>
                        <span class="ml-1">Discounts</span>
                    </a>
                </li>

                <li class="mt-0.5 w-full">
                    <a href="{{ route('galleries.index') }}"
                        class="py-2.7 text-sm ease-nav-brand mx-2 flex items-center rounded-lg px-4 text-slate-700 dark:text-white dark:opacity-80">
                        <div class="mr-2 flex h-8 w-8 items-center justify-center rounded-lg text-purple-500">
                            <i class="ni ni-image"></i>
                        </div>
                        <span class="ml-1">Gallery</span>
                    </a>
                </li>

                <li class="mt-0.5 w-full">
                    <a href="{{ route('reviews.index') }}"
                        class="py-2.7 text-sm ease-nav-brand mx-2 flex items-center rounded-lg px-4 text-slate-700 dark:text-white dark:opacity-80">
                        <div class="mr-2 flex h-8 w-8 items-center justify-center rounded-lg text-blue-400">
                            <i class="ni ni-chat-round"></i>
                        </div>
                        <span class="ml-1">Reviews</span>
                    </a>
                </li>

                <li class="mt-0.5 w-full">
                    <a href="{{ route('banners.index') }}"
                        class="py-2.7 text-sm ease-nav-brand mx-2 flex items-center rounded-lg px-4 text-slate-700 dark:text-white dark:opacity-80">
                        <div class="mr-2 flex h-8 w-8 items-center justify-center rounded-lg text-pink-400">
                            <i class="ni ni-image"></i>
                        </div>
                        <span class="ml-1">Banners</span>
                    </a>
                </li>

                <li class="mt-0.5 w-full">
                    <a href="{{ route('categories.index') }}"
                        class="py-2.7 text-sm ease-nav-brand mx-2 flex items-center rounded-lg px-4 text-slate-700 dark:text-white dark:opacity-80">
                        <div class="mr-2 flex h-8 w-8 items-center justify-center rounded-lg text-lime-500">
                            <i class="ni ni-tag"></i>
                        </div>
                        <span class="ml-1">Categories</span>
                    </a>
                </li>
            @endunless
        </ul>
    </div>

    <div class="mx-4 mt-6">
        <div
            class="p-4 bg-gradient-to-r from-yellow-300 to-yellow-500 text-slate-800 rounded-xl shadow-md text-center">
            <h6 class="text-sm font-bold mb-1">Jelajahi Nusantara!</h6>
            <p class="text-xs opacity-80">Temukan destinasi wisata terbaik di Indonesia 🌴✨</p>
            <a href="#destinasi"
                class="mt-3 inline-block w-full px-4 py-2 text-xs font-bold text-center text-white bg-orange-500 hover:bg-orange-600 rounded-lg transition-all duration-200">
                Lihat Destinasi
            </a>
        </div>
    </div>
</aside>
