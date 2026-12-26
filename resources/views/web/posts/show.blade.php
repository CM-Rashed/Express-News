@extends('layouts.web')

@section('title', 'ফিরছে তত্ত্বাবধায়ক সরকার ব্যবস্থা — এক্সপ্রেস নিউজ')

@section('content')
@php
    $article = [
        'category' => 'ভিডিও',
        'title' => 'ফিরছে তত্ত্বাবধায়ক সরকার ব্যবস্থা',
        'desk' => 'অনলাইন ডেস্ক',
        'published_at' => 'প্রকাশ: ২৪ ডিসেম্বর ২০২৬, ০৯:১৮ এএম',
        'views' => '৩৪,৮২০',
        'likes' => 1240,
        'dislikes' => 84,
        'thumbnail' => 'https://picsum.photos/seed/express-single-hero/1200/675',
        'embed_url' => 'https://www.youtube.com/embed/dQw4w9WgXcQ?autoplay=1',
        'caption' => 'ফিরছে তত্ত্বাবধায়ক সরকার ব্যবস্থা | বিশেষ প্রতিবেদন | এক্সপ্রেস নিউজ',
        'body' => [
            'সংবিধানের ত্রয়োদশ সংশোধনী ও নির্বাচনকালীন সরকারব্যবস্থা নিয়ে নতুন করে আলোচনা শুরু হয়েছে রাজনৈতিক অঙ্গনে। বিশ্লেষকদের মতে, আসন্ন জাতীয় নির্বাচনকে সামনে রেখে আইনি ও প্রাতিষ্ঠানিক কাঠামো নিয়ে চূড়ান্ত পর্যালোচনা চলছে।',
            'সংসদ ভবন ও সংশ্লিষ্ট দপ্তরের সূত্রগুলো জানায়, অংশীজনদের মতামত এবং আদালতের পর্যবেক্ষণ সমন্বয় করে একটি ভারসাম্যপূর্ণ রূপরেখা তৈরির কাজ এগিয়ে নিচ্ছে সংশ্লিষ্ট কমিটি।',
            'অর্থনীতিবিদ ও নাগরিক সমাজের প্রতিনিধিরা মনে করছেন, নির্বাচনকালীন প্রশাসনের নিরপেক্ষতা নিশ্চিত হলে বাজার ও বিনিয়োগে দীর্ঘমেয়াদি আস্থা ফিরবে।',
        ],
    ];

    $latestNews = [
        [
            'title' => 'নতুন শিক্ষাবর্ষে ৩১ কোটি ৩ লাখের বেশি পাঠ্যপুস্তক বিতরণ',
            'image' => 'https://picsum.photos/seed/side-l1/160/100',
            'is_video' => false,
        ],
        [
            'title' => 'হঠাৎ ভূমিকম্পের কবলে রাজধানী ও আশপাশের এলাকা',
            'image' => 'https://picsum.photos/seed/side-l2/160/100',
            'is_video' => true,
        ],
        [
            'title' => 'ভূমিকম্পের পরও মাথা ঘুরছে? যা করবেন',
            'image' => 'https://picsum.photos/seed/side-l3/160/100',
            'is_video' => false,
        ],
        [
            'title' => 'সাতক্ষীরার সীমান্তজুড়ে নিরাপত্তা জোরদার, টহল বৃদ্ধি',
            'image' => 'https://picsum.photos/seed/side-l4/160/100',
            'is_video' => false,
        ],
    ];

    $mostReadNews = [
        [
            'title' => 'নতুন এক্সপ্রেস রেল করিডোরে যাত্রার সময় কমবে অর্ধেক',
            'image' => 'https://picsum.photos/seed/side-m1/160/100',
            'is_video' => true,
        ],
        [
            'title' => 'স্বর্ণের দামে বড় পতন, এখন প্রতি ভরি কত?',
            'image' => 'https://picsum.photos/seed/side-m2/160/100',
            'is_video' => false,
        ],
        [
            'title' => 'ব্যাংকগুলোর জন্য জরুরি সাইবার নিরাপত্তা নির্দেশনা জারি',
            'image' => 'https://picsum.photos/seed/side-m3/160/100',
            'is_video' => true,
        ],
        [
            'title' => 'জানুয়ারি সিরিজের আগে জাতীয় ক্রিকেট দলের ক্যাম্প শুরু',
            'image' => 'https://picsum.photos/seed/side-m4/160/100',
            'is_video' => false,
        ],
    ];

    $relatedNews = [
        [
            'title' => 'নির্বাচনকালীন কাঠামো নিয়ে রাজনৈতিক দলগুলোর নতুন প্রস্তাব',
            'time' => '২ ঘন্টা আগে',
            'image' => 'https://picsum.photos/seed/rel-1/640/360',
        ],
        [
            'title' => 'আইনি বিশেষজ্ঞদের চোখে সংবিধান সংশোধনের সম্ভাব্য ধাপ',
            'time' => '৪ ঘন্টা আগে',
            'image' => 'https://picsum.photos/seed/rel-2/640/360',
        ],
        [
            'title' => 'আন্তর্জাতিক পর্যবেক্ষকদের নজর এখন ঢাকার রাজনৈতিক সংলাপে',
            'time' => '৬ ঘন্টা আগে',
            'image' => 'https://picsum.photos/seed/rel-3/640/360',
        ],
    ];
@endphp

<div class="grid grid-cols-1 lg:grid-cols-12 gap-7 lg:gap-8 items-start">

    {{-- =========================================================
         LEFT / MAIN ARTICLE COLUMN (8 cols)
    ========================================================== --}}
    <article class="lg:col-span-8 space-y-5 min-w-0">

        {{-- Category Pill (Jugantor style) --}}
        <div class="article-reveal">
            <a href="{{ url('/#video-section') }}"
               class="inline-flex items-center px-3.5 py-1 text-xs font-bold bg-neutral-100 text-neutral-700 border border-neutral-200 rounded-md hover:border-red-700 hover:text-red-700 transition">
                {{ $article['category'] }}
            </a>
        </div>

        {{-- Headline --}}
        <h1 class="article-reveal font-editorial text-2xl sm:text-4xl lg:text-[42px] font-extrabold text-neutral-950 leading-[1.25] tracking-tight">
            {{ $article['title'] }}
        </h1>

        {{-- Author / Desk Meta + Share Buttons --}}
        <div class="article-reveal flex flex-col sm:flex-row sm:items-center justify-between gap-4 pb-4 border-b border-neutral-200">
            <div class="flex items-center gap-3">
                <div class="w-10 h-10 rounded-full bg-red-700 text-white font-editorial font-extrabold text-xs flex items-center justify-center shrink-0 shadow-xs">
                    এক্সপ্রেস
                </div>
                <div class="leading-snug">
                    <p class="text-sm font-bold text-neutral-900">{{ $article['desk'] }}</p>
                    <p class="text-xs text-neutral-500">{{ $article['published_at'] }} • {{ $article['views'] }} বার পঠিত</p>
                </div>
            </div>

            {{-- Share Icons --}}
            <div class="flex items-center gap-1.5 flex-wrap">
                <a href="#" aria-label="ফেসবুকে শেয়ার" class="w-8 h-8 rounded-full border border-neutral-200 bg-white flex items-center justify-center text-xs font-bold text-neutral-700 hover:border-blue-600 hover:text-blue-600 transition">f</a>
                <a href="#" aria-label="এক্সে শেয়ার" class="w-8 h-8 rounded-full border border-neutral-200 bg-white flex items-center justify-center text-xs font-bold text-neutral-700 hover:border-neutral-950 hover:text-neutral-950 transition">𝕏</a>
                <a href="#" aria-label="হোয়াটসঅ্যাপে শেয়ার" class="w-8 h-8 rounded-full border border-neutral-200 bg-white flex items-center justify-center text-xs font-bold text-neutral-700 hover:border-emerald-600 hover:text-emerald-600 transition">wa</a>
                <a href="#" aria-label="মেসেঞ্জারে শেয়ার" class="w-8 h-8 rounded-full border border-neutral-200 bg-white flex items-center justify-center text-xs font-bold text-neutral-700 hover:border-sky-600 hover:text-sky-600 transition">m</a>
                <button type="button" id="copy-link-btn" aria-label="লিংক কপি" class="w-8 h-8 rounded-full border border-neutral-200 bg-white flex items-center justify-center text-xs font-bold text-neutral-700 hover:border-red-700 hover:text-red-700 transition cursor-pointer">🔗</button>
                <button type="button" onclick="window.print()" aria-label="প্রিন্ট" class="w-8 h-8 rounded-full border border-neutral-200 bg-white flex items-center justify-center text-xs font-bold text-neutral-700 hover:border-red-700 hover:text-red-700 transition cursor-pointer">🖨</button>
            </div>
        </div>

        {{-- Featured Video / Cover Stage --}}
        <div class="article-reveal cold-card bg-neutral-950 rounded-xl overflow-hidden border border-neutral-200 shadow-sm">
            <div id="video-poster" class="relative aspect-video w-full group cursor-pointer">
                <img src="{{ $article['thumbnail'] }}"
                     alt="{{ $article['title'] }}"
                     class="w-full h-full object-cover group-hover:scale-[1.02] transition duration-500">
                <div class="cold-sheen absolute inset-0 pointer-events-none"></div>

                {{-- Top Video Title Bar (Jugantor overlay style) --}}
                <div class="absolute inset-x-0 top-0 bg-gradient-to-b from-neutral-950/90 via-neutral-950/55 to-transparent p-3 sm:p-4 flex items-center gap-2.5">
                    <span class="w-7 h-7 rounded-full bg-red-700 text-white font-editorial text-[10px] font-bold flex items-center justify-center shrink-0">
                        এক্স
                    </span>
                    <div class="min-w-0">
                        <p class="text-white text-xs sm:text-sm font-bold truncate">{{ $article['caption'] }}</p>
                        <p class="text-neutral-300 text-[11px]">এক্সপ্রেস নিউজ ডিজিটাল</p>
                    </div>
                </div>

                {{-- Center Play Trigger --}}
                <button id="play-video-btn" type="button"
                    class="absolute inset-0 flex items-center justify-center cursor-pointer"
                    aria-label="ভিডিও চালান">
                    <span class="w-16 h-12 sm:w-20 sm:h-14 rounded-xl bg-red-700/95 text-white flex items-center justify-center shadow-2xl group-hover:scale-110 group-hover:bg-red-600 transition duration-300">
                        <svg class="w-7 h-7 ml-0.5 fill-current" viewBox="0 0 24 24"><path d="M8 5v14l11-7z"/></svg>
                    </span>
                </button>

                {{-- Bottom Banner --}}
                <div class="absolute inset-x-0 bottom-0 bg-gradient-to-t from-red-950 via-red-900/90 to-transparent pt-12 pb-3.5 px-4 text-center">
                    <p class="font-editorial text-white font-extrabold text-xl sm:text-3xl tracking-tight drop-shadow">
                        {{ $article['title'] }}
                    </p>
                </div>
            </div>

            {{-- Embed Frame (Revealed on click) --}}
            <div id="video-player-frame" class="hidden aspect-video w-full">
                <iframe id="video-iframe" class="w-full h-full" src="" title="{{ $article['title'] }}"
                    allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture"
                    allowfullscreen></iframe>
            </div>
        </div>

        {{-- Reactions Bar (Matches posts.likes & dislikes in schema) --}}
        <div class="article-reveal flex flex-wrap items-center justify-between gap-3 bg-white border border-neutral-200/90 rounded-xl px-4 py-3">
            <div class="flex items-center gap-2">
                <button type="button" id="like-btn" data-count="{{ $article['likes'] }}"
                    class="inline-flex items-center gap-1.5 px-3.5 py-1.5 rounded-lg text-xs sm:text-sm font-semibold border border-neutral-200 hover:border-red-700 hover:text-red-700 active:scale-95 transition cursor-pointer">
                    <span>👍</span>
                    <span>পছন্দ</span>
                    <span id="like-count" class="text-neutral-500">{{ number_format($article['likes']) }}</span>
                </button>
                <button type="button" id="dislike-btn" data-count="{{ $article['dislikes'] }}"
                    class="inline-flex items-center gap-1.5 px-3.5 py-1.5 rounded-lg text-xs sm:text-sm font-semibold border border-neutral-200 hover:border-neutral-800 active:scale-95 transition cursor-pointer">
                    <span>👎</span>
                    <span id="dislike-count" class="text-neutral-500">{{ number_format($article['dislikes']) }}</span>
                </button>
            </div>
            <span id="copy-toast" class="text-xs font-semibold text-emerald-700 hidden">লিংক কপি হয়েছে!</span>
        </div>

        {{-- Article Body --}}
        <div class="article-reveal bg-white rounded-xl border border-neutral-200/80 p-5 sm:p-7 space-y-5 text-base sm:text-[18px] text-neutral-800 leading-[1.9]">
            @foreach($article['body'] as $paragraph)
                <p>{{ $paragraph }}</p>
            @endforeach
        </div>

        {{-- Related Stories --}}
        <section class="article-reveal pt-2 space-y-4">
            <div class="flex items-center gap-2 border-b-2 border-neutral-950 pb-2">
                <span class="w-2 h-6 bg-red-700 rounded-xs"></span>
                <h2 class="font-editorial text-xl sm:text-2xl font-bold text-neutral-950">সম্পর্কিত সংবাদ</h2>
            </div>
            <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                @foreach($relatedNews as $rel)
                    <a href="#" class="group cold-card bg-white rounded-xl border border-neutral-200/80 overflow-hidden shadow-xs hover:shadow-md transition block">
                        <div class="relative aspect-video overflow-hidden bg-neutral-900">
                            <img src="{{ $rel['image'] }}" alt="{{ $rel['title'] }}" class="w-full h-full object-cover group-hover:scale-[1.04] transition duration-500">
                            <div class="cold-sheen absolute inset-0 pointer-events-none"></div>
                        </div>
                        <div class="p-3.5 space-y-1.5">
                            <h3 class="text-sm font-bold text-neutral-900 group-hover:text-red-700 transition leading-snug line-clamp-2">
                                {{ $rel['title'] }}
                            </h3>
                            <p class="text-[11px] text-neutral-500">{{ $rel['time'] }}</p>
                        </div>
                    </a>
                @endforeach
            </div>
        </section>

    </article>

    {{-- =========================================================
         RIGHT SIDEBAR: সর্বশেষ / সর্বাধিক পঠিত (4 cols)
    ========================================================== --}}
    <aside class="lg:col-span-4 lg:sticky lg:top-16 space-y-5 min-w-0">

        <div class="bg-white rounded-xl border border-neutral-200/90 overflow-hidden shadow-xs">
            {{-- Tabs --}}
            <div class="grid grid-cols-2 border-b border-neutral-200">
                <button type="button" id="tab-latest"
                    class="py-3 text-sm sm:text-base font-bold bg-red-700 text-white transition cursor-pointer">
                    সর্বশেষ
                </button>
                <button type="button" id="tab-popular"
                    class="py-3 text-sm sm:text-base font-bold bg-neutral-100 text-neutral-700 hover:bg-neutral-200 transition cursor-pointer">
                    সর্বাধিক পঠিত
                </button>
            </div>

            {{-- Latest List --}}
            <ul id="panel-latest" class="divide-y divide-neutral-200">
                @foreach($latestNews as $item)
                    <li>
                        <a href="#" class="p-3.5 flex items-center gap-3.5 hover:bg-neutral-50 transition group">
                            <div class="relative w-24 h-16 shrink-0 rounded-lg overflow-hidden bg-neutral-900">
                                <img src="{{ $item['image'] }}" alt="{{ $item['title'] }}" class="w-full h-full object-cover group-hover:scale-105 transition duration-300">
                                @if($item['is_video'])
                                    <span class="absolute inset-0 flex items-center justify-center bg-black/25">
                                        <span class="w-6 h-6 rounded-full bg-white/90 text-red-700 flex items-center justify-center text-[10px]">▶</span>
                                    </span>
                                @endif
                            </div>
                            <h3 class="text-sm font-bold text-neutral-900 group-hover:text-red-700 transition leading-snug line-clamp-3">
                                {{ $item['title'] }}
                            </h3>
                        </a>
                    </li>
                @endforeach
            </ul>

            {{-- Most Read List --}}
            <ul id="panel-popular" class="hidden divide-y divide-neutral-200">
                @foreach($mostReadNews as $item)
                    <li>
                        <a href="#" class="p-3.5 flex items-center gap-3.5 hover:bg-neutral-50 transition group">
                            <div class="relative w-24 h-16 shrink-0 rounded-lg overflow-hidden bg-neutral-900">
                                <img src="{{ $item['image'] }}" alt="{{ $item['title'] }}" class="w-full h-full object-cover group-hover:scale-105 transition duration-300">
                                @if($item['is_video'])
                                    <span class="absolute inset-0 flex items-center justify-center bg-black/25">
                                        <span class="w-6 h-6 rounded-full bg-white/90 text-red-700 flex items-center justify-center text-[10px]">▶</span>
                                    </span>
                                @endif
                            </div>
                            <h3 class="text-sm font-bold text-neutral-900 group-hover:text-red-700 transition leading-snug line-clamp-3">
                                {{ $item['title'] }}
                            </h3>
                        </a>
                    </li>
                @endforeach
            </ul>

            {{-- Bottom Red CTA (Jugantor style) --}}
            <a href="{{ url('/') }}"
               class="block w-full py-3 text-center text-sm font-bold bg-red-700 text-white hover:bg-red-800 transition">
                সব খবর
            </a>
        </div>

        {{-- Sidebar Ad Slot --}}
        <div class="rounded-xl bg-white border border-neutral-200/90 p-3 text-center shadow-xs">
            <span class="inline-block px-2 py-0.5 text-[10px] font-bold bg-neutral-100 text-neutral-600 rounded mb-2">বিজ্ঞাপন</span>
            <img src="https://picsum.photos/seed/express-sidebar-ad/400/240" alt="সাইডবার বিজ্ঞাপন" class="w-full rounded-lg object-cover">
        </div>

    </aside>
</div>
@endsection

@push('scripts')
<script type="module">
    import { animate, stagger } from 'motion';

    const reduced = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
    if (!reduced) {
        animate(
            '.article-reveal',
            { opacity: [0, 1], y: [16, 0] },
            { duration: 0.45, delay: stagger(0.06), ease: [0.22, 1, 0.36, 1] }
        );
    }

    // Sidebar Tabs: সর্বশেষ / সর্বাধিক পঠিত
    const tabLatest = document.getElementById('tab-latest');
    const tabPopular = document.getElementById('tab-popular');
    const panelLatest = document.getElementById('panel-latest');
    const panelPopular = document.getElementById('panel-popular');

    const activateTab = (mode) => {
        const isLatest = mode === 'latest';
        panelLatest?.classList.toggle('hidden', !isLatest);
        panelPopular?.classList.toggle('hidden', isLatest);

        tabLatest?.classList.toggle('bg-red-700', isLatest);
        tabLatest?.classList.toggle('text-white', isLatest);
        tabLatest?.classList.toggle('bg-neutral-100', !isLatest);
        tabLatest?.classList.toggle('text-neutral-700', !isLatest);

        tabPopular?.classList.toggle('bg-red-700', !isLatest);
        tabPopular?.classList.toggle('text-white', !isLatest);
        tabPopular?.classList.toggle('bg-neutral-100', isLatest);
        tabPopular?.classList.toggle('text-neutral-700', isLatest);
    };

    tabLatest?.addEventListener('click', () => activateTab('latest'));
    tabPopular?.addEventListener('click', () => activateTab('popular'));

    // Video poster -> embed switcher
    const poster = document.getElementById('video-poster');
    const frame = document.getElementById('video-player-frame');
    const iframe = document.getElementById('video-iframe');
    poster?.addEventListener('click', () => {
        if (!frame || !iframe) return;
        iframe.src = @json($article['embed_url']);
        poster.classList.add('hidden');
        frame.classList.remove('hidden');
    });

    // Local demo like/dislike toggle
    const likeBtn = document.getElementById('like-btn');
    const likeCount = document.getElementById('like-count');
    let liked = false;
    likeBtn?.addEventListener('click', () => {
        const base = Number(likeBtn.dataset.count || 0);
        liked = !liked;
        likeBtn.classList.toggle('border-red-700', liked);
        likeBtn.classList.toggle('text-red-700', liked);
        if (likeCount) likeCount.textContent = (base + (liked ? 1 : 0)).toLocaleString('bn-BD');
    });

    // Copy link toast
    const copyBtn = document.getElementById('copy-link-btn');
    const toast = document.getElementById('copy-toast');
    copyBtn?.addEventListener('click', async () => {
        try {
            await navigator.clipboard.writeText(window.location.href);
            toast?.classList.remove('hidden');
            setTimeout(() => toast?.classList.add('hidden'), 2000);
        } catch (_) {}
    });
</script>
@endpush