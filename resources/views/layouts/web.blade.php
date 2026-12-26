<!doctype html>
<html lang="bn" class="scroll-smooth">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=5.0">
    <title>@yield('title', 'এক্সপ্রেস নিউজ — সর্বশেষ সংবাদ ও ব্রেকিং আপডেট')</title>

    {{-- Google Fonts: Bengali Editorial + UI --}}
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Hind+Siliguri:wght@400;500;600;700&family=Noto+Serif+Bengali:wght@600;700;800&display=swap" rel="stylesheet">

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-[#fafafa] text-neutral-900 antialiased flex flex-col min-h-screen selection:bg-red-700 selection:text-white">

    {{-- Cold Reading Progress Bar --}}
    <div id="scroll-progress" class="fixed top-0 left-0 right-0 h-[3px] bg-gradient-to-r from-red-800 via-red-600 to-rose-400 origin-left scale-x-0 z-50"></div>

    {{-- =========================================================
         LIVE BREAKING TICKER
    ========================================================== --}}
    <div class="bg-neutral-950 text-white text-xs sm:text-[13px] border-b border-red-900/50 ticker-wrap overflow-hidden">
        <div class="max-w-7xl mx-auto flex items-center">
            <span class="shrink-0 bg-red-700 text-white font-bold px-3 py-2 flex items-center gap-1.5 z-10 shadow-md">
                <span class="w-2 h-2 rounded-full bg-white animate-ping"></span>
                লাইভ
            </span>
            <div class="animate-ticker py-2 divide-x divide-neutral-700">
                <div class="flex items-center gap-6 px-6 whitespace-nowrap">
                    <a href="#" class="hover:text-rose-300 transition">নতুন এক্সপ্রেস রেল করিডোরে পরীক্ষামূলক ট্রেন সফলভাবে সম্পন্ন</a>
                    <a href="#" class="hover:text-rose-300 transition">কেন্দ্রীয় ব্যাংকের নতুন সাইবার নির্দেশনা: অ্যাপ লেনদেনে বাড়তি সুরক্ষা</a>
                    <a href="#" class="hover:text-rose-300 transition">স্বর্ণের বাজারে বড় দরপতন, ভরিতে কমলো কত?</a>
                </div>
                <div class="flex items-center gap-6 px-6 whitespace-nowrap" aria-hidden="true">
                    <a href="#" class="hover:text-rose-300 transition">নতুন এক্সপ্রেস রেল করিডোরে পরীক্ষামূলক ট্রেন সফলভাবে সম্পন্ন</a>
                    <a href="#" class="hover:text-rose-300 transition">কেন্দ্রীয় ব্যাংকের নতুন সাইবার নির্দেশনা: অ্যাপ লেনদেনে বাড়তি সুরক্ষা</a>
                    <a href="#" class="hover:text-rose-300 transition">স্বর্ণের বাজারে বড় দরপতন, ভরিতে কমলো কত?</a>
                </div>
            </div>
        </div>
    </div>

    {{-- =========================================================
         TOP MASTHEAD HEADER
    ========================================================== --}}
    <header class="w-full bg-white border-b border-neutral-200/90">
        <div class="max-w-7xl mx-auto px-3 sm:px-6 py-3.5 sm:py-5 flex items-center justify-between gap-2 sm:gap-4">

            {{-- Left: Drawer + Date --}}
            <div class="flex items-center gap-2 sm:gap-3 min-w-0">
                <button id="menu-open-btn" type="button"
                    class="p-2 text-neutral-800 hover:bg-neutral-100 active:scale-95 rounded-lg transition cursor-pointer"
                    aria-label="মেনু খুলুন">
                    <svg class="w-5 h-5 sm:w-6 sm:h-6" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M4 6h16M4 12h16M4 18h16"/>
                    </svg>
                </button>
                <div class="hidden sm:flex flex-col leading-tight">
                    <span class="text-xs font-semibold text-neutral-900">বৃহস্পতিবার, ২৪ ডিসেম্বর ২০২৬</span>
                    <span class="text-[11px] text-neutral-500">চট্টগ্রাম ও নোয়াখালী সংস্করণ</span>
                </div>
            </div>

            {{-- Center: Iconic Masthead --}}
            <a href="{{ url('/') }}" class="masthead-logo shrink-0 text-center group select-none">
                <div class="inline-flex items-baseline gap-1">
                    <span class="font-editorial text-2xl sm:text-4xl md:text-[42px] font-extrabold tracking-tight text-neutral-950">
                        এক্সপ্রেস
                    </span>
                    <span class="font-editorial text-2xl sm:text-4xl md:text-[42px] font-extrabold text-red-700">
                        নিউজ
                    </span>
                </div>
                <div class="hidden sm:block h-[2px] w-0 group-hover:w-full bg-red-700 transition-all duration-300 mx-auto"></div>
            </a>

            {{-- Right: Action Pills + Mobile Search --}}
            <div class="flex items-center gap-2">
                <div class="hidden lg:flex flex-col items-end gap-1.5">
                    <div class="flex items-center gap-2">
                        <a href="#" class="px-3 py-1 text-xs font-semibold border border-neutral-300 rounded-md text-neutral-700 hover:border-red-700 hover:text-red-700 transition">
                            আজকের পত্রিকা
                        </a>
                        <a href="#" class="px-3 py-1 text-xs font-semibold bg-red-700 text-white rounded-md hover:bg-red-800 transition">
                            ই-পেপার
                        </a>
                    </div>
                    <div class="flex items-center gap-3 text-[11px] font-medium text-neutral-500">
                        <a href="#" class="hover:text-blue-600 transition">ফেসবুক</a>
                        <a href="#" class="hover:text-red-600 transition">ইউটিউব</a>
                        <a href="#" class="hover:text-pink-600 transition">ইনস্টাগ্রাম</a>
                    </div>
                </div>

                <button id="mobile-search-btn" type="button"
                    class="lg:hidden p-2 text-neutral-700 hover:bg-neutral-100 rounded-lg transition cursor-pointer"
                    aria-label="অনুসন্ধান">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="m21 21-4.35-4.35M17 11a6 6 0 1 1-12 0 6 6 0 0 1 12 0z"/>
                    </svg>
                </button>
            </div>
        </div>
    </header>

    {{-- =========================================================
         STICKY CATEGORY BAR
    ========================================================== --}}
    <nav id="main-navbar" class="sticky top-0 z-40 bg-white/90 backdrop-blur-md border-b border-neutral-200 transition-shadow">
        <div class="max-w-7xl mx-auto px-3 sm:px-6 h-12 flex items-center justify-between gap-3">
            <ul class="flex items-center gap-4 sm:gap-6 overflow-x-auto no-scrollbar snap-x text-sm sm:text-[15px] font-semibold text-neutral-800 whitespace-nowrap py-1">
                <li class="snap-start"><a href="{{ url('/') }}" class="text-red-700 border-b-2 border-red-700 pb-3">সর্বশেষ</a></li>
                <li class="snap-start"><a href="#video-section" class="hover:text-red-700 transition">ভিডিও</a></li>
                <li class="snap-start"><a href="#news-feed" class="hover:text-red-700 transition">জাতীয়</a></li>
                <li class="snap-start"><a href="#news-feed" class="hover:text-red-700 transition">রাজনীতি</a></li>
                <li class="snap-start"><a href="#news-feed" class="hover:text-red-700 transition">অর্থনীতি</a></li>
                <li class="snap-start"><a href="#news-feed" class="hover:text-red-700 transition">আন্তর্জাতিক</a></li>
                <li class="snap-start"><a href="#news-feed" class="hover:text-red-700 transition">সারাদেশ</a></li>
                <li class="snap-start"><a href="#news-feed" class="hover:text-red-700 transition">খেলা</a></li>
                <li class="snap-start"><a href="#news-feed" class="hover:text-red-700 transition">বিনোদন</a></li>
                <li class="snap-start"><a href="#news-feed" class="hover:text-red-700 transition">চাকরি</a></li>
            </ul>

            <button id="search-toggle-btn" type="button"
                class="hidden lg:inline-flex items-center gap-1.5 px-3 py-1.5 text-xs font-semibold text-neutral-600 hover:text-red-700 bg-neutral-100 rounded-full transition cursor-pointer shrink-0">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="m21 21-4.35-4.35M17 11a6 6 0 1 1-12 0 6 6 0 0 1 12 0z"/>
                </svg>
                খুঁজুন
            </button>
        </div>

        {{-- Expandable Search Bar --}}
        <div id="search-panel" class="hidden border-t border-neutral-200 bg-white/95 backdrop-blur-md">
            <form action="#" method="GET" class="max-w-3xl mx-auto px-4 py-3 flex gap-2">
                <input type="text" name="q"
                    placeholder="শিরোনাম, বিষয় বা এলাকা দিয়ে খুঁজুন..."
                    class="flex-1 px-4 py-2 text-sm bg-neutral-50 border border-neutral-300 rounded-lg focus:outline-none focus:border-red-700 focus:bg-white">
                <button type="submit"
                    class="px-5 py-2 text-sm font-semibold text-white bg-red-700 rounded-lg hover:bg-red-800 transition cursor-pointer">
                    খুঁজুন
                </button>
            </form>
        </div>
    </nav>

    {{-- Mobile Slide-Over Drawer --}}
    <div id="mobile-drawer-overlay" class="hidden fixed inset-0 z-50 bg-neutral-950/50 backdrop-blur-[2px]">
        <aside id="mobile-drawer" class="w-80 max-w-[85vw] h-full bg-white shadow-2xl p-5 flex flex-col justify-between">
            <div>
                <div class="flex items-center justify-between pb-4 border-b border-neutral-200">
                    <span class="font-editorial text-xl font-extrabold text-neutral-950">
                        এক্সপ্রেস<span class="text-red-700">নিউজ</span>
                    </span>
                    <button id="menu-close-btn" type="button" class="w-8 h-8 rounded-lg bg-neutral-100 text-neutral-700 hover:bg-neutral-200 cursor-pointer">
                        ✕
                    </button>
                </div>
                <nav class="mt-5 flex flex-col gap-2 text-base font-semibold text-neutral-800">
                    <a href="{{ url('/') }}" class="px-3 py-2 rounded-lg bg-red-50 text-red-700">প্রচ্ছদ</a>
                    <a href="#video-section" class="px-3 py-2 rounded-lg hover:bg-neutral-100">ভিডিও ডেস্ক</a>
                    <a href="#news-feed" class="px-3 py-2 rounded-lg hover:bg-neutral-100">সর্বশেষ সংবাদ</a>
                    <a href="#footer-about" class="px-3 py-2 rounded-lg hover:bg-neutral-100">আমাদের সম্পর্কে</a>
                </nav>
            </div>
            <div class="pt-4 border-t border-neutral-200 text-xs text-neutral-500">
                বৃহস্পতিবার, ২৪ ডিসেম্বর ২০২৬ • ই-পেপার ও লাইভ সম্প্রচার
            </div>
        </aside>
    </div>

    {{-- =========================================================
         MAIN CONTENT
    ========================================================== --}}
    <main class="flex-1 max-w-7xl w-full mx-auto px-3 sm:px-6 py-6 sm:py-9">
        @yield('content')
    </main>

    {{-- =========================================================
         EDITORIAL FOOTER
    ========================================================== --}}
    <footer id="footer-about" class="bg-white border-t border-neutral-200 mt-14">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 py-10 sm:py-12">
            <div class="flex flex-col md:flex-row md:items-end justify-between gap-6 pb-8 border-b border-neutral-200">
                <div class="space-y-2">
                    <a href="{{ url('/') }}" class="inline-block font-editorial text-3xl font-extrabold text-neutral-950">
                        এক্সপ্রেস<span class="text-red-700">নিউজ</span>
                    </a>
                    <p class="text-sm font-medium text-neutral-800">
                        সম্পাদক : প্রধান সম্পাদক &nbsp;‖&nbsp; প্রকাশক : এক্সপ্রেস নিউজ মিডিয়া
                    </p>
                    <p class="text-xs text-neutral-500">
                        &copy; ২০২৬ এক্সপ্রেস নিউজ কর্তৃক সর্বস্বত্ব স্বত্বাধিকার সংরক্ষিত
                    </p>
                </div>

                <div class="flex flex-wrap items-center gap-2">
                    <a href="#" class="px-3.5 py-2 text-xs font-semibold bg-neutral-50 border border-neutral-200 rounded-lg hover:border-red-700 hover:text-red-700 transition">ফেসবুক</a>
                    <a href="#" class="px-3.5 py-2 text-xs font-semibold bg-neutral-50 border border-neutral-200 rounded-lg hover:border-red-700 hover:text-red-700 transition">ইউটিউব</a>
                    <a href="#" class="px-3.5 py-2 text-xs font-semibold bg-neutral-50 border border-neutral-200 rounded-lg hover:border-red-700 hover:text-red-700 transition">ইনস্টাগ্রাম</a>
                    <a href="#" class="px-3.5 py-2 text-xs font-semibold bg-neutral-50 border border-neutral-200 rounded-lg hover:border-red-700 hover:text-red-700 transition">হোয়াটসঅ্যাপ</a>
                </div>
            </div>

            <div class="pt-6 flex flex-wrap items-center gap-2">
                <a href="#" class="px-3.5 py-1.5 text-xs font-medium bg-neutral-50 border border-neutral-200 rounded-md text-neutral-700 hover:border-red-700 hover:text-red-700 transition">আমাদের সম্পর্কে</a>
                <a href="#" class="px-3.5 py-1.5 text-xs font-medium bg-neutral-50 border border-neutral-200 rounded-md text-neutral-700 hover:border-red-700 hover:text-red-700 transition">যোগাযোগ</a>
                <a href="#" class="px-3.5 py-1.5 text-xs font-medium bg-neutral-50 border border-neutral-200 rounded-md text-neutral-700 hover:border-red-700 hover:text-red-700 transition">ব্যবহারের শর্তাবলি</a>
                <a href="#" class="px-3.5 py-1.5 text-xs font-medium bg-neutral-50 border border-neutral-200 rounded-md text-neutral-700 hover:border-red-700 hover:text-red-700 transition">গোপনীয়তার নীতি</a>
                <a href="#" class="px-3.5 py-1.5 text-xs font-medium bg-neutral-50 border border-neutral-200 rounded-md text-neutral-700 hover:border-red-700 hover:text-red-700 transition">বিজ্ঞাপন</a>
            </div>
        </div>
    </footer>

    {{-- Scroll To Top Button --}}
    <button id="scroll-top-btn" type="button"
        class="hidden fixed bottom-5 right-5 z-40 w-11 h-11 bg-red-700 text-white rounded-xl shadow-xl hover:bg-red-800 active:scale-95 transition items-center justify-center cursor-pointer"
        aria-label="উপরে যান">
        <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" d="M5 15l7-7 7 7"/>
        </svg>
    </button>

    @stack('scripts')
</body>
</html>