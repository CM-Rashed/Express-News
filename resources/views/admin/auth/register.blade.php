{{-- resources/views/auth/register.blade.php --}}
<!DOCTYPE html>
<html lang="bn">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>গ্রাহক নিবন্ধন | দ্য ডেইলি ক্রনিকল</title>

    {{-- Google Fonts for Bengali Editorial Typography --}}
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Hind+Siliguri:wght@400;500;600;700&family=Noto+Serif+Bengali:wght@600;700;800&display=swap" rel="stylesheet">

    {{-- Tailwind CSS CDN (Swap with @vite('resources/css/app.css') in production) --}}
    <script src="https://cdn.tailwindcss.com"></script>
    {{-- Alpine.js for Framer-style multi-step transitions --}}
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>

    <style>
        body {
            font-family: 'Hind Siliguri', sans-serif;
            background-color: #f6f3ec; /* Warm newsprint tint */
            color: #1c1917;
        }
        .font-editorial {
            font-family: 'Noto Serif Bengali', Georgia, serif;
        }
        .paper-texture {
            background-image: radial-gradient(rgba(28, 25, 23, 0.04) 1px, transparent 0);
            background-size: 16px 16px;
        }
        /* Smooth Framer-like slide/fade transition */
        .step-enter {
            transition: all 0.35s cubic-bezier(0.22, 1, 0.36, 1);
        }
        .step-enter-start {
            opacity: 0;
            transform: translateX(16px);
        }
        .step-enter-end {
            opacity: 1;
            transform: translateX(0);
        }
        [x-cloak] { display: none !important; }
    </style>
</head>
<body class="paper-texture min-h-screen flex flex-col justify-center py-5 px-3 sm:py-10 sm:px-6">

    <div class="w-full max-w-xl mx-auto" x-data="registerWizard()">

        {{-- Newspaper Masthead --}}
        <header class="text-center border-b-4 border-double border-stone-900 pb-3 sm:pb-4 mb-5 sm:mb-6">
            <div class="flex flex-wrap items-center justify-between gap-2 text-[10px] sm:text-xs font-medium text-stone-600 border-b border-stone-300 pb-2 mb-2.5 sm:mb-3">
                <span>স্থাপিত: ২০২৬</span>
                <span class="hidden sm:inline">পাঠক ডেস্ক</span>
                <span>{{ now()->locale('bn')->translatedFormat('l, d F Y') }}</span>
            </div>
            <a href="/" class="font-editorial text-3xl sm:text-5xl font-extrabold tracking-tight text-stone-950 leading-tight">
                দ্য ডেইলি ক্রনিকল
            </a>
            <p class="font-editorial text-stone-600 text-xs sm:text-sm mt-1">
                "সত্যের সন্ধানে — নির্ভীক সাংবাদিকতা ও বিশ্লেষণ"
            </p>
        </header>

        {{-- Main Registration Card --}}
        <main class="bg-[#fffdf9] border border-stone-300 shadow-[4px_4px_0px_0px_rgba(28,25,23,0.9)] sm:shadow-[6px_6px_0px_0px_rgba(28,25,23,0.9)] p-5 sm:p-10">

            {{-- Section Kicker & Step Counter --}}
            <div class="flex items-start sm:items-center justify-between gap-3 border-b border-stone-200 pb-4 mb-5 sm:mb-6">
                <div>
                    <span class="inline-block bg-[#990000] text-white text-[11px] font-semibold px-2.5 py-0.5 mb-1.5">
                        নতুন গ্রাহক
                    </span>
                    <h1 class="font-editorial text-xl sm:text-3xl font-bold text-stone-900 leading-snug">
                        আপনার প্রেস পাস তৈরি করুন
                    </h1>
                </div>
                <div class="text-right shrink-0">
                    <span class="text-xs font-medium text-stone-500">ধাপ</span>
                    <div class="font-editorial text-xl sm:text-2xl font-bold text-stone-900 leading-none mt-0.5">
                        <span x-text="toBanglaNumber(step)"></span><span class="text-stone-400 text-base sm:text-lg">/৪</span>
                    </div>
                </div>
            </div>

            {{-- Ink Progress Bar --}}
            <div class="w-full h-1.5 bg-stone-200 mb-6 sm:mb-7 overflow-hidden">
                <div class="h-full bg-[#990000] transition-all duration-500 ease-out"
                     :style="`width: ${(step / 4) * 100}%`"></div>
            </div>

            {{-- Laravel Validation Error Summary (if redirected back) --}}
            @if ($errors->any())
                <div class="mb-5 p-3.5 border-l-4 border-[#990000] bg-red-50 text-sm text-red-900">
                    <div class="font-semibold mb-1">দয়া করে নিচের তথ্যগুলো যাচাই করুন:</div>
                    <ul class="list-disc list-inside space-y-0.5">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            {{-- Registration Form --}}
            <form method="POST" action="" @submit="handleSubmit($event)" novalidate>
                @csrf

                {{-- STEP 1: FULL NAME --}}
                <div x-show="step === 1"
                     x-transition:enter="step-enter"
                     x-transition:enter-start="step-enter-start"
                     x-transition:enter-end="step-enter-end">
                    <label for="name" class="block font-editorial text-lg sm:text-xl font-bold text-stone-900 mb-1">
                        আপনার পূর্ণ নাম কী?
                    </label>
                    <p class="text-xs sm:text-sm text-stone-500 mb-4">
                        এই নামটি আপনার গ্রাহক প্রোফাইল এবং পাঠকের মন্তব্যে প্রদর্শিত হবে।
                    </p>
                    <input
                        id="name"
                        name="name"
                        type="text"
                        x-model="form.name"
                        @keydown.enter.prevent="nextStep()"
                        value="{{ old('name') }}"
                        placeholder="যেমন: রাশেদ উদ্দিন"
                        autocomplete="name"
                        class="w-full bg-transparent border-b-2 border-stone-400 focus:border-[#990000] py-2.5 text-base sm:text-lg text-stone-900 placeholder:text-stone-400 focus:outline-none transition-colors"
                    >
                    <p x-show="errors.name" x-text="errors.name" x-cloak class="text-xs sm:text-sm text-[#990000] mt-2 font-medium"></p>
                </div>

                {{-- STEP 2: EMAIL ADDRESS --}}
                <div x-show="step === 2" x-cloak
                     x-transition:enter="step-enter"
                     x-transition:enter-start="step-enter-start"
                     x-transition:enter-end="step-enter-end">
                    <label for="email" class="block font-editorial text-lg sm:text-xl font-bold text-stone-900 mb-1">
                        আপনার ইমেইল ঠিকানা
                    </label>
                    <p class="text-xs sm:text-sm text-stone-500 mb-4">
                        প্রভাতী সংস্করণের সারসংক্ষেপ এবং ভেরিফিকেশন লিংক এই ইমেইলে পাঠানো হবে।
                    </p>
                    <input
                        id="email"
                        name="email"
                        type="email"
                        x-model="form.email"
                        @keydown.enter.prevent="nextStep()"
                        value="{{ old('email') }}"
                        placeholder="you@example.com"
                        autocomplete="email"
                        class="w-full bg-transparent border-b-2 border-stone-400 focus:border-[#990000] py-2.5 text-base sm:text-lg text-stone-900 placeholder:text-stone-400 focus:outline-none transition-colors"
                    >
                    <p x-show="errors.email" x-text="errors.email" x-cloak class="text-xs sm:text-sm text-[#990000] mt-2 font-medium"></p>
                </div>

                {{-- STEP 3: MOBILE NUMBER --}}
                <div x-show="step === 3" x-cloak
                     x-transition:enter="step-enter"
                     x-transition:enter-start="step-enter-start"
                     x-transition:enter-end="step-enter-end">
                    <label for="mobile" class="block font-editorial text-lg sm:text-xl font-bold text-stone-900 mb-1">
                        মোবাইল নম্বর
                    </label>
                    <p class="text-xs sm:text-sm text-stone-500 mb-4">
                        জরুরি ব্রেকিং নিউজ এসএমএস অ্যালার্ট এবং অ্যাকাউন্ট পুনরুদ্ধারের জন্য ব্যবহৃত হবে।
                    </p>
                    <input
                        id="mobile"
                        name="mobile"
                        type="tel"
                        inputmode="tel"
                        x-model="form.mobile"
                        @keydown.enter.prevent="nextStep()"
                        value="{{ old('mobile') }}"
                        placeholder="+৮৮০ ১XXX-XXXXXX"
                        autocomplete="tel"
                        class="w-full bg-transparent border-b-2 border-stone-400 focus:border-[#990000] py-2.5 text-base sm:text-lg text-stone-900 placeholder:text-stone-400 focus:outline-none transition-colors"
                    >
                    <p x-show="errors.mobile" x-text="errors.mobile" x-cloak class="text-xs sm:text-sm text-[#990000] mt-2 font-medium"></p>
                </div>

                {{-- STEP 4: PASSWORD --}}
                <div x-show="step === 4" x-cloak
                     x-transition:enter="step-enter"
                     x-transition:enter-start="step-enter-start"
                     x-transition:enter-end="step-enter-end">
                    <label for="password" class="block font-editorial text-lg sm:text-xl font-bold text-stone-900 mb-1">
                        একটি শক্তিশালী পাসওয়ার্ড দিন
                    </label>
                    <p class="text-xs sm:text-sm text-stone-500 mb-4">
                        সর্বনিম্ন ৮ অক্ষরের পাসওয়ার্ড দিন এবং আপনার প্রেস পাস সুরক্ষিত রাখুন।
                    </p>
                    <div class="relative">
                        <input
                            id="password"
                            name="password"
                            :type="showPassword ? 'text' : 'password'"
                            x-model="form.password"
                            placeholder="••••••••"
                            autocomplete="new-password"
                            class="w-full bg-transparent border-b-2 border-stone-400 focus:border-[#990000] py-2.5 pr-20 text-base sm:text-lg text-stone-900 placeholder:text-stone-400 focus:outline-none transition-colors"
                        >
                        <button type="button" @click="showPassword = !showPassword"
                                class="absolute right-0 top-1/2 -translate-y-1/2 px-2 py-1 text-xs sm:text-sm font-semibold text-stone-600 hover:text-stone-900">
                            <span x-text="showPassword ? 'লুকান' : 'দেখুন'"></span>
                        </button>
                    </div>
                    <p x-show="errors.password" x-text="errors.password" x-cloak class="text-xs sm:text-sm text-[#990000] mt-2 font-medium"></p>

                    {{-- Mini Dispatch Summary --}}
                    <div class="mt-6 p-3.5 sm:p-4 bg-stone-100/80 border border-stone-200 text-xs sm:text-sm text-stone-700 space-y-1.5">
                        <div class="font-bold text-stone-900 mb-1 border-b border-stone-200 pb-1">প্রেস পাসের সারসংক্ষেপ</div>
                        <div class="break-words"><strong>নাম:</strong> <span x-text="form.name"></span></div>
                        <div class="break-all"><strong>ইমেইল:</strong> <span x-text="form.email"></span></div>
                        <div class="break-words"><strong>মোবাইল:</strong> <span x-text="form.mobile"></span></div>
                    </div>
                </div>

                {{-- Navigation Buttons (Stacked full-width on mobile, side-by-side on sm+) --}}
                <div class="flex flex-col-reverse sm:flex-row sm:items-center sm:justify-between gap-3 mt-7 sm:mt-8 pt-5 border-t border-stone-200">
                    <button
                        type="button"
                        @click="prevStep()"
                        x-show="step > 1"
                        x-cloak
                        class="w-full sm:w-auto px-5 py-3 sm:py-2.5 text-sm font-semibold text-stone-700 border border-stone-400 hover:bg-stone-100 transition-colors text-center"
                    >
                        &larr; পেছনে যান
                    </button>
                    <div x-show="step === 1" class="hidden sm:block"></div>

                    <button
                        type="button"
                        @click="nextStep()"
                        x-show="step < 4"
                        class="w-full sm:w-auto px-7 py-3 sm:py-2.5 text-sm font-semibold bg-stone-900 hover:bg-[#990000] text-white transition-colors text-center"
                    >
                        পরবর্তী ধাপ &rarr;
                    </button>

                    <button
                        type="submit"
                        x-show="step === 4"
                        x-cloak
                        class="w-full sm:w-auto px-7 py-3 sm:py-2.5 text-sm font-semibold bg-[#990000] hover:bg-red-800 text-white transition-colors text-center"
                    >
                        নিবন্ধন সম্পন্ন করুন
                    </button>
                </div>
            </form>

            {{-- Footer Login Link --}}
            <div class="mt-6 pt-4 border-t border-dotted border-stone-300 text-center text-xs sm:text-sm text-stone-600">
                ইতোমধ্যে আপনার গ্রাহক পাস আছে?
                <a href="" class="font-semibold text-stone-900 underline decoration-[#990000] underline-offset-4 hover:text-[#990000]">
                    এখানে লগইন করুন
                </a>
            </div>
        </main>

        {{-- Small Broadsheet Footer --}}
        <footer class="text-center text-[11px] sm:text-xs text-stone-500 mt-5 sm:mt-6">
            &copy; {{ date('Y') }} দ্য ডেইলি ক্রনিকল &bull; সর্বস্বত্ব সংরক্ষিত
        </footer>
    </div>

    <script>
        function registerWizard() {
            return {
                step: 1,
                showPassword: false,
                form: {
                    name: @json(old('name', '')),
                    email: @json(old('email', '')),
                    mobile: @json(old('mobile', '')),
                    password: ''
                },
                errors: {},

                toBanglaNumber(num) {
                    const digits = ['০', '১', '২', '৩', '৪', '৫', '৬', '৭', '৮', '৯'];
                    return String(num).replace(/\d/g, d => digits[d]);
                },

                validateStep() {
                    this.errors = {};
                    if (this.step === 1) {
                        if (!this.form.name.trim()) {
                            this.errors.name = 'এগিয়ে যেতে দয়া করে আপনার পূর্ণ নাম লিখুন।';
                            return false;
                        }
                    }
                    if (this.step === 2) {
                        const emailPattern = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
                        if (!emailPattern.test(this.form.email.trim())) {
                            this.errors.email = 'দয়া করে একটি সঠিক ইমেইল ঠিকানা লিখুন।';
                            return false;
                        }
                    }
                    if (this.step === 3) {
                        if (this.form.mobile.trim().length < 8) {
                            this.errors.mobile = 'দয়া করে একটি সঠিক মোবাইল নম্বর লিখুন।';
                            return false;
                        }
                    }
                    if (this.step === 4) {
                        if (this.form.password.length < 8) {
                            this.errors.password = 'পাসওয়ার্ড কমপক্ষে ৮ অক্ষরের হতে হবে।';
                            return false;
                        }
                    }
                    return true;
                },

                nextStep() {
                    if (this.validateStep() && this.step < 4) {
                        this.step++;
                    }
                },

                prevStep() {
                    if (this.step > 1) {
                        this.errors = {};
                        this.step--;
                    }
                },

                handleSubmit(e) {
                    if (!this.validateStep()) {
                        e.preventDefault();
                    }
                }
            }
        }
    </script>
</body>
</html>