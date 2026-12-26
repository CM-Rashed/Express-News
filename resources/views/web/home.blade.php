@extends('layouts.web')

@section('title', 'এক্সপ্রেস নিউজ — ভিডিও ও সর্বশেষ সংবাদ')

@section('content')
@php
    $demoNewsUrl = url('/news/demo');

    $heroPost = [
        'tag' => 'বিশেষ প্রতিবেদন',
        'title' => 'অবকাঠামো উন্নয়ন: নতুন এক্সপ্রেস রেল করিডোরে যাত্রার সময় কমবে অর্ধেক',
        'excerpt' => 'স্বয়ংক্রিয় সিগন্যালিং ও আধুনিক যাত্রী টার্মিনালসহ প্রধান বাণিজ্যিক কেন্দ্রগুলোর সঙ্গে যুক্ত হচ্ছে নতুন দ্রুতগতির রেল করিডোর।',
        'image' => 'https://picsum.photos/seed/express-hero-v2/1200/675',
        'time' => '২৪ ডিসেম্বর ২০২৬, ১২:১৫ পিএম',
        'views' => '৪৮.২ হাজার',
    ];

    $sidePosts = [
        ['tag' => 'অর্থনীতি', 'title' => 'ব্যাংকগুলোর জন্য জরুরি সাইবার নিরাপত্তা নির্দেশনা জারি করলো কেন্দ্রীয় ব্যাংক', 'image' => 'https://picsum.photos/seed/express-s1/640/360'],
        ['tag' => 'বাজার', 'title' => 'স্বর্ণের দামে বড় পতন, এখন প্রতি ভরি কত?', 'image' => 'https://picsum.photos/seed/express-s2/640/360'],
        ['tag' => 'রাজনীতি', 'title' => 'সংসদ অধিবেশন: অর্থনৈতিক সংস্কারের গুরুত্বপূর্ণ বিল উত্থাপন', 'image' => 'https://picsum.photos/seed/express-s3/640/360'],
        ['tag' => 'সারাদেশ', 'title' => 'ঘন কুয়াশায় আন্তর্জাতিক বিমানবন্দরে সকালের ফ্লাইট সূচিতে বিঘ্ন', 'image' => 'https://picsum.photos/seed/express-s4/640/360'],
    ];

    $feedPosts = [
        [
            'tag' => 'খেলা',
            'title' => 'জানুয়ারি সিরিজের আগে জাতীয় ক্রিকেট দলের নিবিড় অনুশীলন ক্যাম্প শুরু',
            'excerpt' => 'পেস আক্রমণ ও টপ-অর্ডারের ধারাবাহিকতা বাড়াতে ১৬ সদস্যের প্রাথমিক দল ঘোষণা করেছেন নির্বাচকরা।',
            'image' => 'https://picsum.photos/seed/express-f1/640/360',
            'time' => '২৪ ডিসেম্বর ২০২৬, ১১:৪০ এএম',
            'views' => '১৯.৪ হাজার',
            'is_video' => true,
        ],
        [
            'tag' => 'প্রযুক্তি',
            'title' => 'চতুর্থ প্রান্তিকে রেকর্ড সিড ফান্ডিং পেলো দেশীয় টেক স্টার্টআপগুলো',
            'excerpt' => 'ফিনটেক, লজিস্টিকস ও ই-কমার্স খাতে আঞ্চলিক বিনিয়োগকারীদের আগ্রহ উল্লেখযোগ্য হারে বেড়েছে।',
            'image' => 'https://picsum.photos/seed/express-f2/640/360',
            'time' => '২৪ ডিসেম্বর ২০২৬, ১০:৫৫ এএম',
            'views' => '১২.৮ হাজার',
            'is_video' => true,
        ],
        [
            'tag' => 'বাণিজ্য',
            'title' => 'বন্দরে স্বয়ংক্রিয় কনটেইনার হ্যান্ডলিং সক্ষমতা বাড়লো ৩০ শতাংশ',
            'excerpt' => 'নতুন যুক্ত হওয়া গ্যান্ট্রি ক্রেনের ফলে রপ্তানি পণ্যবাহী জাহাজের গড় অপেক্ষার সময় কমে আসবে বলে আশা করা হচ্ছে।',
            'image' => 'https://picsum.photos/seed/express-f3/640/360',
            'time' => '২৪ ডিসেম্বর ২০২৬, ০৯:৩০ এএম',
            'views' => '৯.১ হাজার',
            'is_video' => false,
        ],
        [
            'tag' => 'আন্তর্জাতিক',
            'title' => 'আন্তর্জাতিক বাজারে জ্বালানি তেলের দামে স্থিতিশীলতা',
            'excerpt' => 'উৎপাদন লক্ষ্যমাত্রা অপরিবর্তিত রাখার ইঙ্গিতের পর এশিয়ার বাজারে অপরিশোধিত তেলের দাম স্থিতিশীল রয়েছে।',
            'image' => 'https://picsum.photos/seed/express-f4/640/360',
            'time' => '২৩ ডিসেম্বর ২০২৬, ০৮:৪৫ পিএম',
            'views' => '১৫.৩ হাজার',
            'is_video' => true,
        ],
    ];
@endphp

<div class="space-y-10 sm:space-y-12">

    {{-- Ad Strip --}}
    <div class="rounded-xl bg-white border border-neutral-200/90 p-3 sm:px-5 flex flex-col sm:flex-row items-center justify-between gap-3 shadow-xs">
        <div class="flex items-center gap-2.5 text-center sm:text-left">
            <span class="px-2 py-0.5 text-[10px] font-bold uppercase bg-neutral-900 text-white rounded">বিজ্ঞাপন</span>
            <p class="text-xs sm:text-sm font-medium text-neutral-800">
                স্পনসরড: এক্সপ্রেস ক্লাউড হোস্টিং — বিডিআইএক্স ভিপিএসে ৫০% ছাড়
            </p>
        </div>
        <img src="https://picsum.photos/seed/express-ad-v2/320/64" alt="বিজ্ঞাপন" class="h-11 w-full sm:w-auto object-cover rounded-lg border border-neutral-200">
    </div>

    {{-- =========================================================
         ICONIC VIDEO SECTION
    ========================================================== --}}
    <section id="video-section" aria-labelledby="video-heading">
        <div class="flex items-end justify-between border-b-2 border-neutral-950 pb-2.5 mb-5">
            <div class="flex items-center gap-2.5">
                <span class="w-2.5 h-7 bg-red-700 rounded-xs"></span>
                <h1 id="video-heading" class="font-editorial text-2xl sm:text-3xl font-extrabold text-neutral-950">
                    ভিডিও ডেস্ক
                </h1>
            </div>
            <a href="{{ $demoNewsUrl }}" class="text-xs sm:text-sm font-bold text-red-700 hover:underline">সব ভিডিও →</a>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-12 gap-5 sm:gap-6">
            {{-- Lead Feature --}}
            <article class="lg:col-span-7 group cold-card bg-white rounded-xl border border-neutral-200/80 overflow-hidden shadow-xs hover:shadow-md transition">
                <a href="{{ $demoNewsUrl }}" class="block">
                    <div class="relative aspect-video w-full overflow-hidden bg-neutral-950">
                        <img src="{{ $heroPost['image'] }}" alt="{{ $heroPost['title'] }}"
                             class="w-full h-full object-cover group-hover:scale-[1.03] transition duration-500">
                        <div class="cold-sheen absolute inset-0 pointer-events-none"></div>

                        <span class="absolute top-3 left-3 px-2.5 py-1 text-[11px] font-bold bg-red-700 text-white rounded-md shadow">
                            {{ $heroPost['tag'] }}
                        </span>
                        <span class="absolute top-3 right-3 px-2.5 py-1 text-[11px] font-editorial font-bold bg-neutral-950/85 text-white rounded-md backdrop-blur-xs">
                            এক্সপ্রেস নিউজ
                        </span>

                        <span class="absolute inset-0 flex items-center justify-center pointer-events-none">
                            <span class="w-14 h-14 sm:w-16 sm:h-16 rounded-full bg-white/95 text-red-700 flex items-center justify-center shadow-2xl group-hover:scale-110 transition duration-300">
                                <svg class="w-6 h-6 ml-0.5 fill-current" viewBox="0 0 24 24"><path d="M8 5v14l11-7z"/></svg>
                            </span>
                        </span>

                        <div class="absolute inset-x-0 bottom-0 bg-gradient-to-t from-neutral-950 via-red-950/80 to-transparent pt-12 pb-3.5 px-4 text-center">
                            <p class="text-white font-bold text-base sm:text-xl leading-snug line-clamp-2">
                                {{ $heroPost['title'] }}
                            </p>
                        </div>
                    </div>

                    <div class="p-4 sm:p-5">
                        <h2 class="font-editorial text-xl sm:text-2xl font-bold text-neutral-950 group-hover:text-red-700 transition leading-snug">
                            {{ $heroPost['title'] }}
                        </h2>
                        <p class="mt-2 text-sm text-neutral-600 line-clamp-2">
                            {{ $heroPost['excerpt'] }}
                        </p>
                        <div class="mt-3 flex items-center justify-between text-xs text-neutral-500">
                            <span>{{ $heroPost['time'] }}</span>
                            <span>{{ $heroPost['views'] }} বার দেখা হয়েছে</span>
                        </div>
                    </div>
                </a>
            </article>

            {{-- 2x2 Sub Grid --}}
            <div class="lg:col-span-5 grid grid-cols-1 sm:grid-cols-2 gap-4">
                @foreach($sidePosts as $card)
                    <article class="group cold-card bg-white rounded-xl border border-neutral-200/80 overflow-hidden shadow-xs hover:shadow-md transition flex flex-col">
                        <a href="{{ $demoNewsUrl }}" class="block flex-1">
                            <div class="relative aspect-video w-full overflow-hidden bg-neutral-950">
                                <img src="{{ $card['image'] }}" alt="{{ $card['title'] }}"
                                     class="w-full h-full object-cover group-hover:scale-[1.04] transition duration-500">
                                <div class="cold-sheen absolute inset-0 pointer-events-none"></div>

                                <span class="absolute top-2 left-2 px-2 py-0.5 text-[10px] font-bold bg-red-700 text-white rounded">
                                    {{ $card['tag'] }}
                                </span>
                                <span class="absolute inset-0 flex items-center justify-center pointer-events-none">
                                    <span class="w-10 h-10 rounded-full bg-white/90 text-red-700 flex items-center justify-center shadow-lg group-hover:scale-110 transition">
                                        <svg class="w-4 h-4 ml-0.5 fill-current" viewBox="0 0 24 24"><path d="M8 5v14l11-7z"/></svg>
                                    </span>
                                </span>
                            </div>

                            <div class="p-3.5">
                                <h3 class="text-sm sm:text-[15px] font-bold text-neutral-900 group-hover:text-red-700 transition leading-snug line-clamp-3">
                                    {{ $card['title'] }}
                                </h3>
                            </div>
                        </a>
                    </article>
                @endforeach
            </div>
        </div>
    </section>

    {{-- =========================================================
         HORIZONTAL EDITORIAL FEED
    ========================================================== --}}
    <section id="news-feed" aria-label="সর্বশেষ সংবাদ" class="space-y-4">
        <div class="flex items-center justify-between border-b border-neutral-200 pb-2">
            <h2 class="font-editorial text-xl sm:text-2xl font-bold text-neutral-950">সর্বশেষ প্রতিবেদন</h2>
            <span class="text-xs text-neutral-500">রিয়েল-টাইম আপডেট</span>
        </div>

        <div class="space-y-4">
            @foreach($feedPosts as $post)
                <article class="cold-card group bg-white rounded-xl border border-neutral-200/80 p-4 sm:p-5 flex flex-col-reverse sm:flex-row items-start justify-between gap-4 sm:gap-6 hover:border-red-200 hover:shadow-sm transition">
                    <div class="flex-1 min-w-0 space-y-2">
                        <span class="inline-block px-2 py-0.5 text-[11px] font-bold bg-red-50 text-red-700 rounded">
                            {{ $post['tag'] }}
                        </span>
                        <a href="{{ $demoNewsUrl }}" class="block">
                            <h3 class="font-editorial text-lg sm:text-2xl font-bold text-neutral-950 group-hover:text-red-700 transition leading-snug">
                                {{ $post['title'] }}
                            </h3>
                            <p class="mt-1.5 text-sm text-neutral-600 line-clamp-2">
                                {{ $post['excerpt'] }}
                            </p>
                        </a>
                        <div class="flex flex-wrap items-center gap-3 text-xs text-neutral-500 pt-1">
                            <span>{{ $post['time'] }}</span>
                            <span>•</span>
                            <span>{{ $post['views'] }} বার পড়া হয়েছে</span>
                        </div>
                    </div>

                    <a href="{{ $demoNewsUrl }}" class="w-full sm:w-60 md:w-64 shrink-0 block">
                        <div class="relative aspect-video w-full overflow-hidden rounded-lg bg-neutral-950">
                            <img src="{{ $post['image'] }}" alt="{{ $post['title'] }}"
                                 class="w-full h-full object-cover group-hover:scale-[1.04] transition duration-500">
                            <div class="cold-sheen absolute inset-0 pointer-events-none"></div>
                            @if($post['is_video'])
                                <span class="absolute inset-0 flex items-center justify-center pointer-events-none">
                                    <span class="w-10 h-10 rounded-full bg-white/90 text-red-700 flex items-center justify-center shadow">
                                        <svg class="w-4 h-4 ml-0.5 fill-current" viewBox="0 0 24 24"><path d="M8 5v14l11-7z"/></svg>
                                    </span>
                                </span>
                            @endif
                        </div>
                    </a>
                </article>
            @endforeach
        </div>
    </section>

    {{-- Load More --}}
    <div class="text-center pt-1">
        <a href="{{ $demoNewsUrl }}" id="load-more-btn"
            class="inline-flex items-center justify-center px-7 py-3 text-sm font-bold text-neutral-900 bg-white border border-neutral-300 rounded-xl hover:border-red-700 hover:text-red-700 active:scale-95 transition shadow-xs">
            আরও দেখুন
        </a>
    </div>

    {{-- Editorial Note --}}
    <section class="rounded-xl bg-white border border-neutral-200/80 p-5 sm:p-6 text-sm sm:text-base text-neutral-700 leading-relaxed space-y-2">
        <p>
            এক্সপ্রেস নিউজের ডিজিটাল প্ল্যাটফর্ম দর্শকদের সরাসরি সংবাদ, বিশেষ প্রতিবেদন, সাক্ষাৎকার এবং লাইভ আপডেট প্রদান করে। রাজনীতি, অর্থনীতি, দেশ-বিদেশের প্রধান খবর, বিনোদন ও খেলার সর্বশেষ আপডেট পেতে নিয়মিত যুক্ত থাকুন।
        </p>
        <p>
            <a href="{{ $demoNewsUrl }}" class="text-red-700 font-semibold hover:underline">
                এক্সপ্রেস নিউজের ইউটিউব চ্যানেলে সাবস্ক্রাইব
            </a>
            করে আপনি সর্বশেষ সংবাদ এবং বিশেষ প্রতিবেদনগুলোর আপডেট পেতে পারেন।
        </p>
    </section>
</div>
@endsection

@push('scripts')
<script type="module">
    import { animate, inView } from 'motion';

    const reduced = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
    if (!reduced) {
        inView('.cold-card', ({ target }) => {
            animate(
                target,
                { opacity: [0, 1], y: [20, 0], scale: [0.985, 1] },
                { duration: 0.45, ease: [0.22, 1, 0.36, 1] }
            );
        }, { amount: 0.12 });
    }
</script>
@endpush  