<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>مقعد دراجة للأطفال أمامي | متجر الهمة 🇲🇦</title>
    <meta name="description" content="مقعد دراجة للأطفال أمامي عصري وآمن للمزيد من المتعة والراحة مع طفلك أثناء ركوب الدراجة.">
    
    <!-- Tailwind CSS -->
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            direction: 'rtl',
            theme: {
                extend: {
                    colors: {
                        darkbg: '#0a0f18',
                        cardbg: 'rgba(15, 23, 42, 0.65)',
                        glassborder: 'rgba(255, 255, 255, 0.12)',
                        neon: {
                            emerald: '#10b981',
                            cyan: '#06b6d4',
                            glow: 'rgba(16, 185, 129, 0.35)'
                        }
                    },
                    fontFamily: {
                        sans: ['Cairo', 'Tajawal', 'sans-serif'],
                    }
                }
            }
        }
    </script>
    
    <!-- Google Fonts: Cairo & Tajawal -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Cairo:wght@400;600;700;800;900&family=Tajawal:wght@400;500;700;800&display=swap" rel="stylesheet">
    
    <!-- Font Awesome Icons -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

    <style>
        body {
            font-family: 'Cairo', 'Tajawal', sans-serif;
            background-color: #0a0f18;
            color: #f1f5f9;
            overflow-x: hidden;
            scroll-behavior: smooth;
        }

        /* iOS Glassmorphism Card Style */
        .glass-panel {
            background: rgba(15, 23, 42, 0.65);
            backdrop-filter: blur(20px);
            -webkit-backdrop-filter: blur(20px);
            border: 1px solid rgba(255, 255, 255, 0.12);
            box-shadow: 0 8px 32px 0 rgba(0, 0, 0, 0.37);
        }

        .glass-panel-glow {
            background: rgba(15, 23, 42, 0.75);
            backdrop-filter: blur(24px);
            -webkit-backdrop-filter: blur(24px);
            border: 1px solid rgba(16, 185, 129, 0.3);
            box-shadow: 0 0 25px rgba(16, 185, 129, 0.15);
        }

        .glass-input {
            background: rgba(255, 255, 255, 0.05);
            border: 1px solid rgba(255, 255, 255, 0.15);
            color: #ffffff;
            backdrop-filter: blur(12px);
        }

        .glass-input:focus {
            border-color: #10b981;
            background: rgba(255, 255, 255, 0.08);
            box-shadow: 0 0 15px rgba(16, 185, 129, 0.25);
        }

        /* Custom Scrollbar */
        ::-webkit-scrollbar {
            width: 8px;
        }
        ::-webkit-scrollbar-track {
            background: #0a0f18;
        }
        ::-webkit-scrollbar-thumb {
            background: #10b981;
            border-radius: 4px;
        }

        /* Hide Default Webkit Video Controls */
        video::-webkit-media-controls {
            display: none !important;
        }
        video::-webkit-media-controls-enclosure {
            display: none !important;
        }

        /* Pulse Animation for CTAs */
        @keyframes pulse-neon {
            0%, 100% { transform: scale(1); box-shadow: 0 0 20px rgba(16, 185, 129, 0.4); }
            50% { transform: scale(1.02); box-shadow: 0 0 35px rgba(16, 185, 129, 0.7); }
        }
        .animate-cta-neon {
            animation: pulse-neon 2.8s infinite ease-in-out;
        }

        /* Custom Radio Selection */
        input:checked + label.radio-card {
            border-color: #10b981;
            background: rgba(16, 185, 129, 0.15);
            box-shadow: 0 0 15px rgba(16, 185, 129, 0.2);
        }
    </style>
</head>
<body class="antialiased selection:bg-emerald-500 selection:text-white">

    <!-- TOP ANNOUNCEMENT BAR -->
    <div class="bg-gradient-to-r from-emerald-950 via-slate-900 to-cyan-950 text-emerald-300 text-xs sm:text-sm py-2 px-4 text-center font-bold border-b border-emerald-500/20 flex items-center justify-center gap-2">
        <span class="inline-block w-2 h-2 rounded-full bg-emerald-400 animate-ping"></span>
        <span>توصيل مجاني ومضمون لجميع المدن المغربية 🇲🇦 + الدفع عند الاستلام عاد تخلص!</span>
    </div>

    <!-- MAIN NAVBAR -->
    <nav class="sticky top-0 z-40 bg-darkbg/80 backdrop-blur-xl border-b border-white/10">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 h-16 flex items-center justify-between">
            <!-- Brand Logo -->
            <div class="flex items-center gap-3">
                <div class="w-10 h-10 rounded-2xl bg-gradient-to-tr from-emerald-500 to-cyan-400 text-slate-950 flex items-center justify-center font-black text-xl shadow-lg shadow-emerald-500/20">
                    <i class="fa-solid fa-bicycle"></i>
                </div>
                <div class="flex flex-col">
                    <span class="font-black text-lg text-white leading-none">مقعد الأطفال الأمامي</span>
                    <span class="text-[10px] text-emerald-400 font-bold tracking-wider">PREMIUM BIKE SEAT</span>
                </div>
            </div>

            <!-- Nav Links (Desktop) -->
            <div class="hidden md:flex items-center gap-8 font-semibold text-slate-300 text-sm">
                <a href="#hero" class="hover:text-emerald-400 transition-colors">الفيديو</a>
                <a href="#product" class="hover:text-emerald-400 transition-colors">المميزات</a>
                <a href="#specs" class="hover:text-emerald-400 transition-colors">المواصفات</a>
                <a href="#reviews" class="hover:text-emerald-400 transition-colors">فيديوهات التجربة</a>
            </div>

            <!-- Order Direct Button -->
            <a href="#order-form" class="bg-gradient-to-r from-emerald-500 to-cyan-500 hover:from-emerald-600 hover:to-cyan-600 text-slate-950 font-extrabold px-5 py-2.5 rounded-2xl shadow-lg shadow-emerald-500/25 transition-all transform hover:-translate-y-0.5 text-sm flex items-center gap-2">
                <i class="fa-solid fa-cart-shopping"></i>
                <span>طلب دابا (299 DH)</span>
            </a>
        </div>
    </nav>

    <!-- SECTION 1: HERO VIDEO SECTION WITH CUSTOM "تفرج" PLAYBACK OVERLAY -->
    <section id="hero" class="relative w-full min-h-[580px] h-[85vh] max-h-[850px] flex items-center justify-center overflow-hidden border-b border-white/10">
        <!-- Pure HTML5 Video Player without native controls -->
        <video id="heroVideo" loop playsinline autoplay muted class="absolute inset-0 w-full h-full object-cover">
            <source src="media/landingliking.webm" type="video/mp4">
        </video>

        <!-- Subtle Dark Ambient Glass Overlay -->
        <div class="absolute inset-0 bg-gradient-to-t from-darkbg via-darkbg/40 to-transparent"></div>

        <!-- Custom Minimalist Darija Playback Control Box -->
        <div class="relative z-20 max-w-xl mx-auto px-4 text-center flex flex-col items-center">
            
            <div class="inline-flex items-center gap-2 px-4 py-1.5 rounded-full glass-panel border border-emerald-500/30 text-emerald-300 text-xs sm:text-sm font-semibold mb-6">
                <i class="fa-solid fa-child text-cyan-400"></i>
                <span>استمتع بالركوب مع ولدك قدام عينيك بكل أمان وراحة</span>
            </div>

            <h1 class="text-3xl sm:text-5xl font-black text-white leading-tight mb-4 drop-shadow-lg">
                مقعد دراجة للأطفال أمامي
            </h1>
            
            <p class="text-slate-300 text-sm sm:text-base mb-8 max-w-md font-medium">
                شاهد تجربة الركوب الحقيقية. اضغط على زِر "تفرج" لتشغيل الفيديو بالصوت والصورة.
            </p>

            <!-- CUSTOM DARIJA "تفرج" CONTROLLER BUTTON -->
            <button id="darijaPlayBtn" onclick="toggleCustomVideo()" class="glass-panel-glow hover:bg-slate-900/80 text-white font-extrabold text-lg px-8 py-4 rounded-3xl transition-all duration-300 transform hover:scale-105 active:scale-95 flex items-center gap-4 group cursor-pointer">
                <div id="playIconContainer" class="w-12 h-12 rounded-2xl bg-gradient-to-tr from-emerald-500 to-cyan-400 text-slate-950 flex items-center justify-center text-xl font-bold shadow-lg shadow-emerald-500/30 group-hover:scale-110 transition-transform">
                    <i class="fa-solid fa-play mr-0.5"></i>
                </div>
                <div class="text-right flex flex-col">
                    <span id="playBtnText" class="text-xl text-emerald-400 font-black">تفرج</span>
                    <span id="playBtnSubtext" class="text-xs text-slate-300 font-normal">شغّل الفيديو بصوت واضح</span>
                </div>
            </button>

            <!-- Audio/Mute Indicator Badge -->
            <div class="mt-6 flex items-center gap-2 text-xs text-slate-400 bg-slate-950/60 backdrop-blur-md px-3.5 py-1.5 rounded-full border border-white/10">
                <i id="audioStatusIcon" class="fa-solid fa-volume-xmark text-amber-400"></i>
                <span id="audioStatusText">الفيديو بدون صوت الآن (اضغط تفرج لتشغيل الصوت)</span>
            </div>

        </div>
    </section>

    <!-- TRUST BADGES STRIP -->
    <section class="border-b border-white/10 bg-slate-950/40 py-8">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 md:grid-cols-3 gap-6 text-center">
                <div class="glass-panel p-5 rounded-2xl flex flex-col items-center">
                    <i class="fa-solid fa-shield-halved text-emerald-400 text-2xl mb-2"></i>
                    <h4 class="font-bold text-white text-sm">حاجز حماية أمامي</h4>
                    <p class="text-xs text-slate-400 mt-0.5">مؤطر وإسفنجي مريح للطفل</p>
                </div>

                <div class="glass-panel p-5 rounded-2xl flex flex-col items-center">
                    <i class="fa-solid fa-arrows-up-down-left-right text-cyan-400 text-2xl mb-2"></i>
                    <h4 class="font-bold text-white text-sm">تركيب فوري وسريع</h4>
                    <p class="text-xs text-slate-400 mt-0.5">يتطابق مع جميع أنواع الدراجات</p>
                </div>

                <div class="glass-panel p-5 rounded-2xl flex flex-col items-center">
                    <i class="fa-solid fa-truck-fast text-emerald-400 text-2xl mb-2"></i>
                    <h4 class="font-bold text-white text-sm">توصيل لكل المدن</h4>
                    <p class="text-xs text-slate-400 mt-0.5">الدفع بعد الاستلام والمعاينة</p>
                </div>
            </div>
        </div>
    </section>

    <!-- SECTION 2: PRODUCT GALLERY & SPECIFICATIONS -->
    <section id="product" class="py-16 sm:py-24 max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-12 items-start">
            
            <!-- Left Side: Interactive Gallery -->
            <div class="space-y-4">
                <!-- Main Image Glass Viewer -->
                <div class="glass-panel p-3 rounded-3xl relative overflow-hidden group">
                    <span class="absolute top-6 right-6 z-10 bg-emerald-500 text-slate-950 font-black text-xs px-3 py-1.5 rounded-xl shadow-lg">
                        تخفيض خاص -35%
                    </span>
                    <img id="main-product-img" src="media/Untitled5415.webp" alt="مقعد دراجة أمامي للأطفال" class="w-full h-[380px] sm:h-[460px] object-cover rounded-2xl transition-all duration-300">
                    
                    <button onclick="openImageModal()" class="absolute bottom-6 left-6 glass-panel hover:bg-slate-800 text-white p-3 rounded-xl transition-all" title="تكبير الصورة">
                        <i class="fa-solid fa-expand text-lg"></i>
                    </button>
                </div>

                <!-- Thumbnails Slider -->
                <div class="grid grid-cols-4 gap-3">
                    <button onclick="changeImage('media/Untitled5415.jpg', this)" class="gallery-thumb border-2 border-emerald-500 rounded-2xl overflow-hidden h-20 sm:h-24 focus:outline-none transition-all">
                        <img src="media/Untitled5415.webp" alt="مقعد دراجة للأطفال" class="w-full h-full object-cover">
                    </button>
                    <button onclick="changeImage('media/61v6nnyhIxL.jpg', this)" class="gallery-thumb border-2 border-transparent hover:border-slate-500 rounded-2xl overflow-hidden h-20 sm:h-24 focus:outline-none transition-all">
                        <img src="media/61v6nnyhIxL.webp" alt="دراجة بمقعد أمامي" class="w-full h-full object-cover">
                    </button>
                    <button onclick="changeImage('media/kids-ride-shotgun-child-bike-seat-side-3.webp', this)" class="gallery-thumb border-2 border-transparent hover:border-slate-500 rounded-2xl overflow-hidden h-20 sm:h-24 focus:outline-none transition-all">
                        <img src="media/kids-ride-shotgun-child-bike-seat-side-3.webp" alt="تفاصيل المقعد" class="w-full h-full object-cover">
                    </button>
                    <button onclick="changeImage('media/71dA1t2uq3L._AC_SL1500_.jpg', this)" class="gallery-thumb border-2 border-transparent hover:border-slate-500 rounded-2xl overflow-hidden h-20 sm:h-24 focus:outline-none transition-all">
                        <img src="media/71dA1t2uq3L._AC_SL1500_.webp" alt="استعمال الدراجة" class="w-full h-full object-cover">
                    </button>
                    <button onclick="changeImage('media/7_1_534548e0-18ef-4e92-aff7-959e682bce63.webp', this)" class="gallery-thumb border-2 border-transparent hover:border-slate-500 rounded-2xl overflow-hidden h-20 sm:h-24 focus:outline-none transition-all">
                        <img src="media/7_1_534548e0-18ef-4e92-aff7-959e682bce63.webp" alt="استعمال الدراجة" class="w-full h-full object-cover">
                    </button>
                    <button onclick="changeImage('media/8741700005-416x416.png', this)" class="gallery-thumb border-2 border-transparent hover:border-slate-500 rounded-2xl overflow-hidden h-20 sm:h-24 focus:outline-none transition-all">
                        <img src="media/8741700005-416x416.webp" alt="استعمال الدراجة" class="w-full h-full object-cover">
                    </button>
                    <button onclick="changeImage('media/media/8742000001-1-416x416.png.webp', this)" class="gallery-thumb border-2 border-transparent hover:border-slate-500 rounded-2xl overflow-hidden h-20 sm:h-24 focus:outline-none transition-all">
                        <img src="media/8742000001-1-416x416.png.webp" alt="استعمال الدراجة" class="w-full h-full object-cover">
                    </button>
                    <button onclick="changeImage('media/8742100009-1-416x416.png', this)" class="gallery-thumb border-2 border-transparent hover:border-slate-500 rounded-2xl overflow-hidden h-20 sm:h-24 focus:outline-none transition-all">
                        <img src="media/8742100009-1-416x416.webp" alt="استعمال الدراجة" class="w-full h-full object-cover">
                    </button>
                </div>
            </div>

            <!-- Right Side: Product Details & Pricing -->
            <div class="space-y-6">
                <div>
                    <span class="text-xs font-bold text-emerald-400 tracking-wider uppercase bg-emerald-500/10 border border-emerald-500/20 px-3 py-1 rounded-full inline-block mb-3">
                        تصميم أمامي مريح وآمن
                    </span>
                    <h2 class="text-3xl sm:text-4xl font-black text-white leading-tight mb-4">
                        مقعد دراجة أمامي للأطفال مع مقود وحاجز حماية مريح
                    </h2>

                    <!-- Rating & Availability -->
                    <div class="flex items-center gap-3 mb-6">
                        <div class="flex text-amber-400 text-sm">
                            <i class="fa-solid fa-star"></i>
                            <i class="fa-solid fa-star"></i>
                            <i class="fa-solid fa-star"></i>
                            <i class="fa-solid fa-star"></i>
                            <i class="fa-solid fa-star"></i>
                        </div>
                        <span class="text-sm font-bold text-slate-300">4.9/5</span>
                        <span class="text-slate-600">•</span>
                        <span class="text-xs font-bold text-emerald-400 bg-emerald-500/10 px-2.5 py-1 rounded-lg border border-emerald-500/20">متوفر فالمخزن (الكمية محدودة)</span>
                    </div>

                    <!-- Price Card Glass Box -->
                    <div class="glass-panel p-6 rounded-3xl border border-emerald-500/30 mb-6 flex items-center justify-between">
                        <div>
                            <span class="text-xs font-bold text-slate-400 block mb-1">الثمن النهائي شامل التوصيل:</span>
                            <div class="flex items-baseline gap-3">
                                <span class="text-4xl font-black text-emerald-400">299 <span class="text-lg font-bold text-white">درهم</span></span>
                                <span class="text-lg font-bold text-slate-500 line-through">450 درهم</span>
                            </div>
                        </div>
                        <div class="text-left">
                            <span class="bg-gradient-to-r from-emerald-500 to-cyan-500 text-slate-950 font-black text-xs px-3 py-2 rounded-xl shadow-md block">
                                التوصيل مجاني 🇲🇦
                            </span>
                        </div>
                    </div>

                    <!-- Core Features -->
                    <h3 class="font-bold text-lg text-white mb-3">علاش هاد المقعد هو الأفضل لولدك؟</h3>
                    <ul class="space-y-3 mb-8">
                        <li class="flex items-start gap-3 text-slate-300 text-sm sm:text-base">
                            <span class="w-6 h-6 rounded-full bg-emerald-500/20 text-emerald-400 flex items-center justify-center shrink-0 mt-0.5"><i class="fa-solid fa-check text-xs"></i></span>
                            <span><strong>مقود أمامي مخصص للطفل:</strong> كيعطي للطفل إمكانية يمسك بيدية ويركوب بحال إلا كيسوق مع بابا.</span>
                        </li>
                        <li class="flex items-start gap-3 text-slate-300 text-sm sm:text-base">
                            <span class="w-6 h-6 rounded-full bg-emerald-500/20 text-emerald-400 flex items-center justify-center shrink-0 mt-0.5"><i class="fa-solid fa-check text-xs"></i></span>
                            <span><strong>حاجز حماية أمامي دائر ومغلف بالإسفنج:</strong> كيحمي الطفل من الأمام ويوفر لو جلسة مريحة ومطمنة.</span>
                        </li>
                        <li class="flex items-start gap-3 text-slate-300 text-sm sm:text-base">
                            <span class="w-6 h-6 rounded-full bg-emerald-500/20 text-emerald-400 flex items-center justify-center shrink-0 mt-0.5"><i class="fa-solid fa-check text-xs"></i></span>
                            <span><strong>دواسات رجلين قابلة للتعديل مع أشرطة تثبيت:</strong> رجلين الطفل كيبقاو ثابتين فبلاصهوم ومحميين بعيد عن العجلة.</span>
                        </li>
                        <li class="flex items-start gap-3 text-slate-300 text-sm sm:text-base">
                            <span class="w-6 h-6 rounded-full bg-emerald-500/20 text-emerald-400 flex items-center justify-center shrink-0 mt-0.5"><i class="fa-solid fa-check text-xs"></i></span>
                            <span><strong>وسادة مقعد جلدية سميكة ومريحة:</strong> كتوفر راحة كبيرة للطفل حتى فالطرقات اللي فيها اهتزازات.</span>
                        </li>
                        <li class="flex items-start gap-3 text-slate-300 text-sm sm:text-base">
                            <span class="w-6 h-6 rounded-full bg-emerald-500/20 text-emerald-400 flex items-center justify-center shrink-0 mt-0.5"><i class="fa-solid fa-check text-xs"></i></span>
                            <span><strong>هيكل فولاذي متين وسريع الفك والتركيب:</strong> كيركب ويتفك بسهولة بدون مشاكل على معظم أنواع الدراجات (VTT, VTC).</span>
                        </li>
                    </ul>

                    <!-- Direct Order Action CTA -->
                </div>
            </div>

        </div>
    </section>

    <!-- SECTION 3: REVIEWS & REASSURANCES -->
    <section id="reviews" class="py-16 sm:py-24 border-t border-white/10 bg-slate-950/60">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            
            <div class="text-center max-w-2xl mx-auto mb-14">
                <span class="text-xs font-bold text-cyan-400 bg-cyan-500/10 border border-cyan-500/20 px-3 py-1 rounded-full">فيديوهات تجارب الآباء بالمغرب</span>
                <h2 class="text-3xl sm:text-4xl font-black text-white mt-3">شوف تجارب حقيقية لزبنائنا مع المقعد</h2>
                <p class="text-slate-400 text-sm mt-2">مقاطع فيديو من جولات حقيقية لأطفال يستمتعون بالمقعد بكل أمان</p>
            </div>

            <!-- Review Videos Grid (2 Neat Video Cards) -->
            <div class="grid grid-cols-1 md:grid-cols-2 gap-8 max-w-4xl mx-auto">
                
                <!-- Video Testimonial 1 -->
                <div class="glass-panel p-4 rounded-3xl overflow-hidden flex flex-col">
                    <div class="relative w-full h-[260px] sm:h-[320px] rounded-2xl overflow-hidden bg-slate-950 group">
                        <video class="w-full h-full object-cover" controls playsinline>
                            <source src="media/khoya.webm" type="video/mp4">
                        </video>
                    </div>
                    <div class="p-4">
                        <div class="flex items-center justify-between mb-2">
                            <h4 class="font-bold text-white text-base">تجربة الأب حمزة من الدار البيضاء</h4>
                            <div class="flex text-amber-400 text-xs">
                                <i class="fa-solid fa-star"></i>
                                <i class="fa-solid fa-star"></i>
                                <i class="fa-solid fa-star"></i>
                                <i class="fa-solid fa-star"></i>
                                <i class="fa-solid fa-star"></i>
                            </div>
                        </div>
                        <p class="text-slate-300 text-xs sm:text-sm leading-relaxed">
                            "قمت بتركيبه وتجربته مع ابني. كان كل شيء على ما يرام!"
                        </p>
                    </div>
                </div>

                <!-- Video Testimonial 2 -->
                <div class="glass-panel p-4 rounded-3xl overflow-hidden flex flex-col">
                    <div class="relative w-full h-[260px] sm:h-[320px] rounded-2xl overflow-hidden bg-slate-950 group">
                        <video class="w-full h-full object-cover" controls playsinline>
                            <source src="media/AQO4hALAOzAHzrHSemj3rLWuCB_A5XwTPZW-UjTfucYi80JCfJxpQipSdDL7x61Y4p_W4rkGxSBd9r4CxU3jUcXwhU8ZhUMN.webm" type="video/mp4">
                        </video>
                    </div>
                    <div class="p-4">
                        <div class="flex items-center justify-between mb-2">
                            <h4 class="font-bold text-white text-base">رأي الزبون عثمان من مكناس</h4>
                            <div class="flex text-amber-400 text-xs">
                                <i class="fa-solid fa-star"></i>
                                <i class="fa-solid fa-star"></i>
                                <i class="fa-solid fa-star"></i>
                                <i class="fa-solid fa-star"></i>
                                <i class="fa-solid fa-star"></i>
                            </div>
                        </div>
                        <p class="text-slate-300 text-xs sm:text-sm leading-relaxed">
                            "التركيب ساهل وماخدش مني وقت، وخدات عرض المقعد مع خوذة الحماية باش يكون الولد محمي 100% فكل الخرجات."
                        </p>
                    </div>
                </div>

            </div>
        </div>
    </section>

    <!-- SECTION 4: ORDER FORM WITH PACK CHOICES AND ANTI-DOUBLE SUBMISSION -->
    <section id="order-form" class="py-16 sm:py-24 max-w-3xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="glass-panel-glow rounded-3xl overflow-hidden p-6 sm:p-10 border border-emerald-500/30">
            
            <div class="text-center mb-8">
                <span class="bg-emerald-500/20 text-emerald-300 text-xs font-extrabold px-3 py-1 rounded-full border border-emerald-500/30 inline-block mb-3">
                    طلب سريع بدون تعقيدات
                </span>
                <h2 class="text-2xl sm:text-4xl font-black text-white">طلب المقعد الأمامي ديالك دابا</h2>
                <p class="text-slate-300 text-sm mt-2">عمر المعلومات ديالك واختار العرض المناسب وسنتواصل معك في أقرب وقت</p>
            </div>

            <form id="checkoutForm" onsubmit="handleOrderSubmit(event)" class="space-y-6">
                
                <!-- Full Name Field -->
                <div>
                    <label for="fullName" class="block text-white font-bold text-sm mb-2">
                        الاسم الكامل <span class="text-emerald-400">*</span>
                    </label>
                    <div class="relative">
                        <div class="absolute inset-y-0 right-0 pr-4 flex items-center pointer-events-none text-slate-400">
                            <i class="fa-solid fa-user"></i>
                        </div>
                        <input type="text" id="fullName" name="fullName" required placeholder="دخل الاسم الكامل ديالك" class="glass-input w-full pr-11 pl-4 py-3.5 rounded-2xl font-medium outline-none text-base">
                    </div>
                </div>

                <!-- Moroccan City / Prefecture / Province Seat Field -->
                <div>
                    <label for="city" class="block text-white font-bold text-sm mb-2">
                        المدينة / المركز الإداري <span class="text-emerald-400">*</span>
                    </label>
                    <div class="relative">
                        <div class="absolute inset-y-0 right-0 pr-4 flex items-center pointer-events-none text-slate-400">
                            <i class="fa-solid fa-city"></i>
                        </div>
                        <select id="city" name="city" required class="glass-input w-full pr-11 pl-4 py-3.5 rounded-2xl font-medium outline-none text-base appearance-none text-white bg-slate-900">
                            <option value="" disabled selected class="text-slate-400">اختار المدينة أو المركز ديالك</option>
                            
                            <!-- All Seats of Morocco Prefectures and Provinces (Bilingual Romanized & Arabic) -->
                            <option value="Agadir - أكادير">Agadir - أكادير</option>
                            <option value="Al Hoceima - الحسيمة">Al Hoceima - الحسيمة</option>
                            <option value="Anjra - أنجرة">Anjra - أنجرة</option>
                            <option value="Aousserd - أوسرد">Aousserd - أوسرد</option>
                            <option value="Assa - أسا">Assa - أسا</option>
                            <option value="Azilal - أزيلال">Azilal - أزيلال</option>
                            <option value="Benguerir - بنجرير">Benguerir - بنجرير</option>
                            <option value="Beni Mellal - بني ملال">Beni Mellal - بني ملال</option>
                            <option value="Benslimane - بنسليمان">Benslimane - بنسليمان</option>
                            <option value="Berkane - بركان">Berkane - بركان</option>
                            <option value="Berrechid - برشيد">Berrechid - برشيد</option>
                            <option value="Biougra - بيوكرة">Biougra - بيوكرة</option>
                            <option value="Bouarfa - بوعرفة">Bouarfa - بوعرفة</option>
                            <option value="Boujdour - بوجدور">Boujdour - بوجدور</option>
                            <option value="Casablanca - الدار البيضاء">Casablanca - الدار البيضاء</option>
                            <option value="Chefchaouen - شفشاون">Chefchaouen - شفشاون</option>
                            <option value="Chichaoua - شيشاوة">Chichaoua - شيشاوة</option>
                            <option value="Dakhla - الداخلة">Dakhla - الداخلة</option>
                            <option value="Driouch - الدريوش">Driouch - الدريوش</option>
                            <option value="El Hajeb - الحاجب">El Hajeb - الحاجب</option>
                            <option value="El Jadida - الجديدة">El Jadida - الجديدة</option>
                            <option value="Errachidia - الرشيدية">Errachidia - الرشيدية</option>
                            <option value="Essaouira - الصويرة">Essaouira - الصويرة</option>
                            <option value="Fes - فاس">Fes - فاس</option>
                            <option value="Figuig - فكيك">Figuig - فكيك</option>
                            <option value="Fquih Ben Salah - الفقيه بن صالح">Fquih Ben Salah - الفقيه بن صالح</option>
                            <option value="Guelmim - كلميم">Guelmim - كلميم</option>
                            <option value="Guercif - جرسيف">Guercif - جرسيف</option>
                            <option value="Ifrane - إفران">Ifrane - إفران</option>
                            <option value="Inezgane - إنزكان">Inezgane - إنزكان</option>
                            <option value="Jerada - جرادة">Jerada - جرادة</option>
                            <option value="Kalaat Sraghna - قلعة السراغنة">Kalaat Sraghna - قلعة السراغنة</option>
                            <option value="Kenitra - القنيطرة">Kenitra - القنيطرة</option>
                            <option value="Khenifra - خنيفرة">Khenifra - خنيفرة</option>
                            <option value="Khemisset - الخميسات">Khemisset - الخميسات</option>
                            <option value="Khouribga - خريبكة">Khouribga - خريبكة</option>
                            <option value="Laayoune - العيون">Laayoune - العيون</option>
                            <option value="Larache - العرائش">Larache - العرائش</option>
                            <option value="M'diq - المضيق">M'diq - المضيق</option>
                            <option value="Marrakech - مراكش">Marrakech - مراكش</option>
                            <option value="Mediouna - مديونة">Mediouna - مديونة</option>
                            <option value="Meknes - مكناس">Meknes - مكناس</option>
                            <option value="Midelt - ميدلت">Midelt - ميدلت</option>
                            <option value="Missour - ميسور">Missour - ميسور</option>
                            <option value="Mohammedia - المحمدية">Mohammedia - المحمدية</option>
                            <option value="Moulay Yacoub - مولاي يعقوب">Moulay Yacoub - مولاي يعقوب</option>
                            <option value="Nador - الناظور">Nador - الناظور</option>
                            <option value="Nouaceur - النواصر">Nouaceur - النواصر</option>
                            <option value="Ouarzazate - ورزازات">Ouarzazate - ورزازات</option>
                            <option value="Ouazzane - وزان">Ouazzane - وزان</option>
                            <option value="Oujda - وجدة">Oujda - وجدة</option>
                            <option value="Rabat - الرباط">Rabat - الرباط</option>
                            <option value="Safi - آسفي">Safi - آسفي</option>
                            <option value="Sale - سلا">Sale - سلا</option>
                            <option value="Sefrou - صفرو">Sefrou - صفرو</option>
                            <option value="Settat - سطات">Settat - سطات</option>
                            <option value="Sidi Bennour - سيدي بنور">Sidi Bennour - سيدي بنور</option>
                            <option value="Sidi Ifni - سيدي إفني">Sidi Ifni - سيدي إفني</option>
                            <option value="Sidi Kacem - سيدي قاسم">Sidi Kacem - سيدي قاسم</option>
                            <option value="Sidi Slimane - سيدي سليمان">Sidi Slimane - سيدي سليمان</option>
                            <option value="Smara - السمارة">Smara - السمارة</option>
                            <option value="Tahannaout - تحناوت">Tahannaout - تحناوت</option>
                            <option value="Tan-Tan - طانطان">Tan-Tan - طانطان</option>
                            <option value="Tangier - طنجة">Tangier - طنجة</option>
                            <option value="Taounate - تاونات">Taounate - تاونات</option>
                            <option value="Taourirt - تاوريرت">Taourirt - تاوريرت</option>
                            <option value="Tarfaya - طرفاية">Tarfaya - طرفاية</option>
                            <option value="Taroudant - تارودانت">Taroudant - تارودانت</option>
                            <option value="Tata - طاطا">Tata - طاطا</option>
                            <option value="Taza - تازة">Taza - تازة</option>
                            <option value="Temara - تمارة">Temara - تمارة</option>
                            <option value="Tetouan - تطوان">Tetouan - تطوان</option>
                            <option value="Tinghir - تنغير">Tinghir - تنغير</option>
                            <option value="Tiznit - تيزنيت">Tiznit - تيزنيت</option>
                            <option value="Youssoufia - اليوسفية">Youssoufia - اليوسفية</option>
                            <option value="Zagora - زاكورة">Zagora - زاكورة</option>
                            <option value="Autre Ville - مدينة أخرى">Autre Ville - مدينة أخرى</option>
                        </select>
                        <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none text-slate-400">
                            <i class="fa-solid fa-chevron-down text-xs"></i>
                        </div>
                    </div>
                </div>

                <!-- Phone Field (+212) -->
                <div>
                    <label for="phone" class="block text-white font-bold text-sm mb-2">
                        رقم الهاتف <span class="text-emerald-400">*</span>
                    </label>
                    <div class="relative flex items-center dir-ltr" dir="ltr">
                        <span class="inline-flex items-center px-4 py-3.5 rounded-l-2xl border border-r-0 border-white/15 bg-slate-800 text-slate-200 font-bold text-base">
                            🇲🇦 +212
                        </span>
                        <input type="tel" id="phone" name="phone" required placeholder="6XX XX XX XX" pattern="[0-9]{9,10}" class="glass-input w-full px-4 py-3.5 rounded-r-2xl font-medium outline-none text-base text-left">
                    </div>
                    <span class="text-xs text-slate-400 mt-1.5 block">مثال: 0612345678 أو 0712345678</span>
                </div>

                <!-- Offer Variant Options (Moved Inside Order Form) -->
                <div>
                    <label class="block text-white font-bold text-sm mb-2">
                        اختر العرض المطلوب <span class="text-emerald-400">*</span>
                    </label>
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                        <div>
                            <input type="radio" id="pack1" name="pack_option" value="1" class="hidden" checked>
                            <label for="pack1" class="radio-card block p-4 rounded-2xl glass-panel border border-white/10 cursor-pointer hover:border-emerald-500/50 transition-all text-right">
                                <div class="font-bold text-white text-sm">مقعد واحد (1)</div>
                                <div class="text-xs text-emerald-400 font-extrabold mt-1">299 درهم (توصيل مجاني)</div>
                            </label>
                        </div>
                        <div>
                            <input type="radio" id="pack2" name="pack_option" value="2" class="hidden">
                            <label for="pack2" class="radio-card block p-4 rounded-2xl glass-panel border border-white/10 cursor-pointer hover:border-emerald-500/50 transition-all text-right relative">
                                <span class="absolute -top-2.5 left-3 bg-amber-500 text-slate-950 text-[10px] font-black px-2 py-0.5 rounded-full">عرض الحماية المضاعفة 🪖</span>
                                <div class="font-bold text-white text-sm">مقعد أمامي + خوذة حماية للأطفال</div>
                                <div class="text-xs text-emerald-400 font-extrabold mt-1">379 درهم فقط (وفر 70 DH)</div>
                            </label>
                        </div>
                    </div>
                </div>

                <!-- Payment Reassurance -->
                <div class="bg-slate-900/80 rounded-2xl p-4 border border-white/10 flex items-center gap-3">
                    <i class="fa-solid fa-handshake text-emerald-400 text-2xl shrink-0"></i>
                    <p class="text-xs text-slate-300 leading-relaxed font-medium">
                        الدفع كيكون نقداً عند الاستلام (Paiement à la livraison) بعدما كتوصل بالطلب ديالك وتتأكد منو بنفسك.
                    </p>
                </div>

                <!-- Submit Button with Double-Click / Double-Order Prevention Guard -->
                <button type="submit" id="submitOrderBtn" class="w-full bg-gradient-to-r from-emerald-500 via-emerald-600 to-cyan-500 hover:from-emerald-600 hover:to-cyan-600 text-slate-950 font-black text-xl py-4 rounded-2xl shadow-xl shadow-emerald-500/20 flex items-center justify-center gap-3 transition-all transform active:scale-95 cursor-pointer">
                    <i class="fa-solid fa-paper-plane text-2xl"></i>
                    <span>سجل الطلب</span>
                </button>

                <p class="text-center text-xs text-slate-400">
                    🔒 معلوماتك الخاصة محفوظة 100% ولن نستخدمها إلا لتأكيد وتوصيل طلبك.
                </p>

            </form>
        </div>
    </section>

    <!-- SUCCESS POPUP MODAL -->
    <div id="successModal" class="hidden fixed inset-0 z-50 bg-black/80 backdrop-blur-md flex items-center justify-center p-4">
        <div class="glass-panel-glow max-w-md w-full p-8 rounded-3xl text-center border border-emerald-500/40 transform animate-bounce-short">
            <div class="w-20 h-20 bg-emerald-500/20 text-emerald-400 rounded-3xl mx-auto flex items-center justify-center text-4xl mb-6 shadow-lg shadow-emerald-500/20">
                <i class="fa-solid fa-circle-check"></i>
            </div>
            <h3 class="text-2xl font-black text-white mb-3">مرحباً! تم تسجيل طلبك بنجاح</h3>
            <p class="text-slate-300 text-sm leading-relaxed mb-8">
                مبروك! تم تسجيل الطلب ديالك بنجاح، غادي نتواصلو معاك قريباً عبر الهاتف لتأكيد معلومات التوصيل.
            </p>
            <button onclick="closeSuccessModal()" class="w-full bg-gradient-to-r from-emerald-500 to-cyan-500 text-slate-950 font-black text-base py-3.5 rounded-2xl shadow-lg shadow-emerald-500/30 transition-all hover:opacity-95">
                مفهوم، شكراً جزيلاً
            </button>
        </div>
    </div>

    <!-- FOOTER -->
    <footer class="bg-slate-950 text-white py-12 border-t border-white/10">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 md:grid-cols-2 gap-8 mb-8 text-center md:text-right">
                <div>
                    <div class="flex items-center justify-center md:justify-start gap-2 mb-3">
                        <div class="w-8 h-8 rounded-xl bg-emerald-500 text-slate-950 flex items-center justify-center font-black text-lg">
                            <i class="fa-solid fa-bicycle"></i>
                        </div>
                        <span class="font-extrabold text-lg">متجر الهمة المغربي</span>
                    </div>
                    <p class="text-slate-400 text-xs leading-relaxed max-w-sm">
                        متجر متخصص يقدم أفضل مستلزمات الدراجات والأطفال بجودة عالية مع خدمة الدفع عند الاستلام والتوصيل لكل مدن المغرب.
                    </p>
                </div>

                <div>
                    <h4 class="font-bold text-sm mb-3 text-emerald-400">روابط سريعة</h4>
                    <ul class="space-y-2 text-xs text-slate-300">
                        <li><a href="#hero" class="hover:text-emerald-400 transition-colors">مشاهدة الفيديو</a></li>
                        <li><a href="#product" class="hover:text-emerald-400 transition-colors">مواصفات المقعد</a></li>
                        <li><a href="#reviews" class="hover:text-emerald-400 transition-colors">فيديوهات التجربة</a></li>
                        <li><a href="#order-form" class="hover:text-emerald-400 transition-colors">طلب المنتج</a></li>
                    </ul>
                </div>
            </div>

            <div class="pt-8 border-t border-white/10 text-center text-xs text-slate-500">
                <p>جميع الحقوق محفوظة © <span id="year"></span> متجر مقعد الدراجة للأطفال - المغرب 🇲🇦</p>
            </div>
        </div>
    </footer>

    <!-- MOBILE STICKY QUICK-ORDER BAR -->
    <div class="fixed bottom-0 inset-x-0 bg-slate-950/90 backdrop-blur-xl border-t border-white/10 p-3 sm:hidden z-40 flex items-center justify-between gap-3 shadow-2xl">
        <div>
            <span class="text-[10px] text-slate-400 block">الثمن مع التوصيل:</span>
            <span class="text-xl font-black text-emerald-400">299 DH</span>
        </div>
        <a href="#order-form" class="flex-1 bg-gradient-to-r from-emerald-500 to-cyan-500 hover:from-emerald-600 hover:to-cyan-600 text-slate-950 font-black text-sm py-3 px-4 rounded-xl text-center shadow-lg shadow-emerald-500/20 flex items-center justify-center gap-2">
            <i class="fa-solid fa-cart-shopping"></i>
            <span>طلب دابا</span>
        </a>
    </div>

    <!-- IMAGE EXPAND MODAL -->
    <div id="imageModal" class="hidden fixed inset-0 z-50 bg-black/90 backdrop-blur-md flex items-center justify-center p-4">
        <button onclick="closeImageModal()" class="absolute top-6 right-6 text-white text-3xl hover:text-emerald-400">
            <i class="fa-solid fa-xmark"></i>
        </button>
        <img id="modalImg" src="" alt="صورة مكبرة للمنتج" class="max-w-full max-h-[85vh] rounded-2xl object-contain border border-white/10">
    </div>

    <!-- JAVASCRIPT CONTROLLERS -->
    <script>
        // Set year
        document.getElementById('year').textContent = new Date().getFullYear();

        // Custom JS Video Controller with "تفرج" Button Logic
        let isPlayingAndUnmuted = false;

        function toggleCustomVideo() {
            const video = document.getElementById('heroVideo');
            const playBtnText = document.getElementById('playBtnText');
            const playBtnSubtext = document.getElementById('playBtnSubtext');
            const playIconContainer = document.getElementById('playIconContainer');
            const audioIcon = document.getElementById('audioStatusIcon');
            const audioText = document.getElementById('audioStatusText');

            if (!isPlayingAndUnmuted) {
                video.muted = false;
                video.play();
                isPlayingAndUnmuted = true;

                playBtnText.textContent = "توقف";
                playBtnSubtext.textContent = "إيقاف مؤقت للفيديو";
                playIconContainer.innerHTML = '<i class="fa-solid fa-pause"></i>';
                
                audioIcon.className = "fa-solid fa-volume-high text-emerald-400";
                audioText.textContent = "الصوت شغّال حالياً (استمتع بالمشاهدة)";
            } else {
                video.pause();
                video.muted = true;
                isPlayingAndUnmuted = false;

                playBtnText.textContent = "تفرج";
                playBtnSubtext.textContent = "شغّل الفيديو بصوت واضح";
                playIconContainer.innerHTML = '<i class="fa-solid fa-play mr-0.5"></i>';
                
                audioIcon.className = "fa-solid fa-volume-xmark text-amber-400";
                audioText.textContent = "الفيديو متوقف (اضغط تفرج للمشاهدة مرة أخرى)";
            }
        }

        // Gallery Image Changer
        function changeImage(src, element) {
            document.getElementById('main-product-img').src = src;
            document.querySelectorAll('.gallery-thumb').forEach(thumb => {
                thumb.classList.remove('border-emerald-500');
                thumb.classList.add('border-transparent');
            });
            element.classList.remove('border-transparent');
            element.classList.add('border-emerald-500');
        }

        // Image Modal
        function openImageModal() {
            const currentSrc = document.getElementById('main-product-img').src;
            document.getElementById('modalImg').src = currentSrc;
            document.getElementById('imageModal').classList.remove('hidden');
        }

        function closeImageModal() {
            document.getElementById('imageModal').classList.add('hidden');
        }

        // Success Modal Controls
        function openSuccessModal() {
            document.getElementById('successModal').classList.remove('hidden');
        }

        function closeSuccessModal() {
            document.getElementById('successModal').classList.add('hidden');
            document.getElementById('checkoutForm').reset();
        }

        // Guard variable to prevent double order submission
        let isSubmittingOrder = false;

        // AJAX Form Submit & Backend Database Save with Double-Click Protection
        async function handleOrderSubmit(e) {
            e.preventDefault();

            if (isSubmittingOrder) {
                return; // Prevent duplicate submissions while request is processing
            }

            const fullName = document.getElementById('fullName').value.trim();
            const city = document.getElementById('city').value;
            let phone = document.getElementById('phone').value.trim();

            if (!fullName || !city || !phone) {
                alert('المرجو ملء جميع الحقول المطلوبة');
                return;
            }

            phone = phone.replace(/\s+/g, '');
            if (phone.startsWith('0')) {
                phone = phone.substring(1);
            }

            const packOption = document.querySelector('input[name="pack_option"]:checked').value;
            const packText = packOption === "2" ? "مقعد أمامي + خوذة حماية (379 DH)" : "مقعد واحد (299 DH)";

            const submitBtn = document.getElementById('submitOrderBtn');
            
            // Lock submission state
            isSubmittingOrder = true;
            submitBtn.disabled = true;
            submitBtn.style.opacity = '0.7';
            submitBtn.innerHTML = '<i class="fa-solid fa-spinner fa-spin text-2xl"></i> <span>جاري تسجيل الطلب، يرجى الانتظار...</span>';

            try {
                const formData = new FormData();
                formData.append('fullName', fullName);
                formData.append('city', city);
                formData.append('phone', '+212' + phone);
                formData.append('pack', packText);

                const response = await fetch('submit_order.php', {
                    method: 'POST',
                    body: formData
                });
                const result = await response.json();
                
                if (result.success) {
                    openSuccessModal();
                } else {
                    alert('حدث خطأ أثناء تسجيل الطلب، يرجى المحاولة مجدداً');
                }
            } catch (err) {
                console.error('Server error:', err);
                alert('تعذر الاتصال بالخادم، تأكد من اتصالك بالإنترنت');
            } finally {
                // Unlock submission state after response
                isSubmittingOrder = false;
                submitBtn.disabled = false;
                submitBtn.style.opacity = '1';
                submitBtn.innerHTML = '<i class="fa-solid fa-paper-plane text-2xl"></i> <span>سجل الطلب ديالك وغادي نتواصلو معاك فأقرب وقت</span>';
            }
        }
    </script>
</body>
</html>