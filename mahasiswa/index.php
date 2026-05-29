<!DOCTYPE html>
<html lang="id" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title> IKMI CERDAS STMIK IKMI Cirebon</title>

    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css">

    <style>
        @import url('https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;600;700;800&display=swap');

        :root {
            --ikmi-navy: #003366;
            --ikmi-gold: #FFCC00;
        }

        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
            padding-bottom: 90px;
            background-color: #f8fafc;
        }

        .bg-navy { background: var(--ikmi-navy); }
        .text-navy { color: var(--ikmi-navy); }

        /* Hero Section Styling */
        .hero {
            background-image: url('https://blogger.googleusercontent.com/img/b/R29vZ2xl/AVvXsEh7BO7v6IWQOHz4eALSiJhF0uwnZmFYhi0HmjbDDtdI0VPliNobC2em_QrD1Q-udVHrRw1ILkr6uTfsIupj8mxbrOxZNNBnEHLQEC7ZYtkvPiXimU7o3Rad3SBlLlzk1nUu6RPirX-LeWPT/s1600/gedung.png');
            background-size: cover; 
            background-position: center;
            background-repeat: no-repeat; 
            min-height: 70vh; 
            background-blend-mode: multiply;
            background-color: rgba(0, 0, 0, 0.2); 
        }

        @media(min-width:1024px) {
            .hero { background-attachment: fixed; }
        }

        /* Glassmorphism Effect */
        .glass {
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(10px);
            border: 1px solid rgba(255, 255, 255, 0.3);
            transition: .3s;
        }
        .glass:hover {
            transform: translateY(-8px);
            box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.1);
        }

        /* Nav Dropdown Desktop */
        .nav-dropdown:hover .dropdown-menu {
            display: block;
            animation: fadeIn 0.3s ease;
        }

        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(10px); }
            to { opacity: 1; transform: translateY(0); }
        }

        /* Slider Custom Styles */
        .scrollbar-hide::-webkit-scrollbar {
            display: none;
        }
        .scrollbar-hide {
            -ms-overflow-style: none;
            scrollbar-width: none;
        }
        #prodi-slider {
            scroll-behavior: smooth;
        }

        .tap:active { transform: scale(.95); }

        /* --- FITUR TAMBAHAN: ANIMASI & TRANSISI APLIKASI --- */
        #splash-screen {
            position: fixed;
            inset: 0;
            background: var(--ikmi-navy);
            z-index: 10000;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            transition: all 0.8s cubic-bezier(0.65, 0, 0.35, 1);
        }

        .reveal {
            opacity: 0;
            transform: translateY(40px);
            transition: all 0.9s cubic-bezier(0.17, 0.55, 0.55, 1);
        }

        .reveal.active {
            opacity: 1;
            transform: translateY(0);
        }

        .progress-loader {
            width: 150px;
            height: 4px;
            background: rgba(255,255,255,0.1);
            border-radius: 10px;
            overflow: hidden;
            margin-top: 25px;
        }

        .progress-bar-fill {
            height: 100%;
            background: var(--ikmi-gold);
            width: 0%;
            animation: fill-bar 1.5s ease-in-out forwards;
        }

        @keyframes fill-bar {
            0% { width: 0%; }
            100% { width: 100%; }
        }
    </style>
</head>

<body class="antialiased">

    <div id="splash-screen">
        <img src="https://siakad.ikmi.ac.id/images/logo-avatar.png" class="w-24 animate__animated animate__pulse animate__infinite">
        <div class="progress-loader">
            <div class="progress-bar-fill"></div>
        </div>
        <p class="text-white text-[10px] font-bold uppercase tracking-[0.5em] mt-5 opacity-40">IKMI Cerdas</p>
    </div>

    <div class="fixed top-0 left-0 w-full h-1 z-[100]">
        <div id="progress" class="h-full bg-yellow-400 w-0 transition-all duration-150"></div>
    </div>

    <nav class="fixed w-full z-50 bg-white/90 backdrop-blur border-b">
        <div class="max-w-7xl mx-auto px-6 py-4 flex justify-between items-center">
            <div class="flex items-center gap-3">
                <img src="https://siakad.ikmi.ac.id/images/logo-avatar.png" class="w-10">
                <div>
                    <h1 class="font-extrabold text-navy leading-none">STMIK IKMI CIREBON</h1>
                    <p class="text-[10px] font-bold text-amber-500 tracking-widest uppercase">IKMI Cerdas</p>
                </div>
            </div>

            <div class="hidden lg:flex gap-8 text-xs font-bold uppercase items-center">
                <a href="#beranda" class="hover:text-amber-500 transition">Beranda</a>
                <a href="#fitur" class="hover:text-amber-500 transition">Fitur</a>
                
                <div class="relative nav-dropdown group cursor-pointer">
                    <span class="hover:text-amber-500 transition flex items-center gap-1">Prodi <i class="fas fa-chevron-down text-[10px]"></i></span>
                    <div class="dropdown-menu hidden absolute top-full left-0 w-48 bg-white shadow-xl rounded-xl border mt-2 overflow-hidden py-2">
                        <a href="#prodi" class="block px-4 py-2 hover:bg-slate-50 text-navy">Informatika</a>
                        <a href="#prodi" class="block px-4 py-2 hover:bg-slate-50 text-navy">Sistem Informasi</a>
                        <a href="#prodi" class="block px-4 py-2 hover:bg-slate-50 text-navy">Rekayasa Perangkat Lunak</a>
                        <a href="#prodi" class="block px-4 py-2 hover:bg-slate-50 text-navy">Manajemen Informatika</a>
                         <a href="#prodi" class="block px-4 py-2 hover:bg-slate-50 text-navy">Sastra Jepang</a>
                    </div>
                </div>

                <a href="#Butuh Bantuan" class="bg-navy text-white px-5 py-2 rounded-full hover:bg-amber-500 transition">Butuh Bantuan</a>
            </div>

            <button id="menuBtn" class="lg:hidden text-2xl text-navy">
                <i class="fas fa-bars"></i>
            </button>
        </div>
    </nav>

    <section id="beranda" class="hero min-h-screen flex items-center pt-24 relative reveal">
        <div class="max-w-7xl mx-auto px-6 grid lg:grid-cols-2 gap-10 items-center">
            <div class="animate__animated animate__fadeInLeft">
                <span class="inline-block bg-yellow-400 text-navy px-3 py-1 rounded-full text-[10px] font-bold mb-4 uppercase tracking-wider">STMIK IKMI CIREBON</span>
                <h2 class="text-5xl md:text-7xl font-extrabold text-white mb-6 leading-tight">
                    IKMI <span class="text-yellow-400">Cerdas</span>
                </h2>
                <p class="text-slate-200 mb-8 max-w-lg text-lg">
                    Sistem informasi akademik STMIK IKMI Cirebon untuk mendukung pembelajaran dan manajemen kampus berbasis digital.
                </p>
                <div class="flex flex-wrap gap-4">
                    <a href="mahasiswa_login.php" class="tap bg-yellow-400 text-navy px-8 py-4 rounded-xl font-bold uppercase text-xs shadow-lg hover:bg-white transition">
                        Login Mahasiswa
                    </a>
                    <a href="#fitur" class="tap border border-white text-white px-8 py-4 rounded-xl font-bold uppercase text-xs hover:bg-white hover:text-navy transition">
                        Fitur
                    </a>
                </div>
            </div>
        </div>
    </section>

    <section id="fitur" class="py-28 bg-slate-50 reveal">
        <div class="max-w-7xl mx-auto px-6">
            <h3 class="text-4xl font-extrabold text-navy mb-16 border-l-8 border-yellow-400 pl-6">Fitur Akademik</h3>

            <div class="swiper fiturSwiper !pb-12">
                <div class="swiper-wrapper">
                    <div class="swiper-slide h-auto">
                        <div class="glass tap p-8 rounded-3xl h-full flex flex-col items-start">
                            <div class="w-14 h-14 bg-navy text-white rounded-2xl flex items-center justify-center text-2xl mb-6 shadow-lg">
                                <i class="fas fa-user-check"></i>
                            </div>
                            <h4 class="font-bold text-xl mb-3 text-navy">Presensi Digital</h4>
                            <p class="text-slate-500 text-sm leading-relaxed">Absensi mahasiswa berbasis sistem terintegrasi dengan verifikasi lokasi GPS dan waktu real-time.</p>
                        </div>
                    </div>
                    <div class="swiper-slide h-auto">
                        <div class="glass tap p-8 rounded-3xl h-full flex flex-col items-start">
                            <div class="w-14 h-14 bg-navy text-white rounded-2xl flex items-center justify-center text-2xl mb-6 shadow-lg">
                                <i class="fas fa-book-open"></i>
                            </div>
                            <h4 class="font-bold text-xl mb-3 text-navy">KRS Online</h4>
                            <p class="text-slate-500 text-sm leading-relaxed">Pengisian Kartu Rencana Studi cepat, aman, dan fleksibel langsung dari smartphone Anda.</p>
                        </div>
                    </div>
                    <div class="swiper-slide h-auto">
                        <div class="glass tap p-8 rounded-3xl h-full flex flex-col items-start">
                            <div class="w-14 h-14 bg-navy text-white rounded-2xl flex items-center justify-center text-2xl mb-6 shadow-lg">
                                <i class="fas fa-chart-line"></i>
                            </div>
                            <h4 class="font-bold text-xl mb-3 text-navy">KHS & Nilai</h4>
                            <p class="text-slate-500 text-sm leading-relaxed">Pantau perkembangan indeks prestasi (IPK) dan nilai mata kuliah secara transparan dan akurat.</p>
                        </div>
                    </div>
                </div>
                <div class="swiper-pagination"></div>
            </div>
        </div>
    </section>

    <section id="prodi" class="py-24 bg-white reveal">
        <div class="max-w-7xl mx-auto px-6">
            <div class="text-center mb-16">
                <span class="text-amber-500 font-bold text-sm tracking-widest uppercase">Pilihan Masa Depan Di Era AI</span>
                <h3 class="text-4xl font-extrabold text-navy mt-2">Program Studi Unggulan</h3>
                <p class="text-slate-500 mt-4 max-w-2xl mx-auto">Kurikulum berbasis industri yang dirancang untuk menghasilkan tenaga profesional di bidang teknologi Ai.</p>
            </div>

            <div class="relative group">
                <div id="prodi-slider" class="flex gap-6 overflow-x-auto scrollbar-hide snap-x snap-mandatory scroll-smooth pb-8">
                    
                    <div class="min-w-full md:min-w-[400px] snap-center">
                        <div class="bg-white border border-slate-100 rounded-[32px] p-8 shadow-sm hover:shadow-xl transition-all h-full flex flex-col">
                            <div class="w-14 h-14 bg-blue-50 text-navy rounded-2xl flex items-center justify-center text-2xl mb-6 shadow-inner">
                                <i class="fas fa-code"></i>
                            </div>
                            <h4 class="text-xl font-bold text-navy tracking-tight">S1 - Teknik Informatika</h4>
                            <p class="text-xs font-semibold text-amber-500 uppercase mt-1 mb-4">Akreditasi Baik Sekali</p>
                            <p class="text-sm text-slate-600 mb-6 flex-grow">Fokus pada AI, Cyber Security, dan pengembangan perangkat lunak skala besar.</p>
                            <div class="flex flex-wrap gap-2 pt-4 border-t border-slate-50">
                                <span class="px-3 py-1 bg-slate-50 rounded-lg text-[10px] font-bold">SOFTWARE ENGINEER</span>
                                <span class="px-3 py-1 bg-slate-50 rounded-lg text-[10px] font-bold">DATA SCIENTIST</span>
                            </div>
                        </div>
                    </div>

                    <div class="min-w-full md:min-w-[400px] snap-center">
                        <div class="bg-white border border-slate-100 rounded-[32px] p-8 shadow-sm hover:shadow-xl transition-all h-full flex flex-col">
                            <div class="w-14 h-14 bg-indigo-50 text-indigo-600 rounded-2xl flex items-center justify-center text-2xl mb-6 shadow-inner">
                                <i class="fas fa-chart-network"></i>
                            </div>
                            <h4 class="text-xl font-bold text-navy tracking-tight">S1 - Sistem Informasi</h4>
                            <p class="text-xs font-semibold text-amber-500 uppercase mt-1 mb-4">Focus on Digital Business</p>
                            <p class="text-sm text-slate-600 mb-6 flex-grow">Menjembatani gap bisnis dan IT melalui analisis sistem dan manajemen proyek digital.</p>
                            <div class="flex flex-wrap gap-2 pt-4 border-t border-slate-50">
                                <span class="px-3 py-1 bg-slate-50 rounded-lg text-[10px] font-bold">BUSINESS ANALYST</span>
                                <span class="px-3 py-1 bg-slate-50 rounded-lg text-[10px] font-bold">IT AUDITOR</span>
                            </div>
                        </div>
                    </div>

                    <div class="min-w-full md:min-w-[400px] snap-center">
                        <div class="bg-white border border-slate-100 rounded-[32px] p-8 shadow-sm hover:shadow-xl transition-all h-full flex flex-col">
                            <div class="w-14 h-14 bg-emerald-50 text-emerald-600 rounded-2xl flex items-center justify-center text-2xl mb-6 shadow-inner">
                                <i class="fas fa-laptop-binary"></i>
                            </div>
                            <h4 class="text-xl font-bold text-navy tracking-tight">S1 - Rekayasa Perangkat Lunak</h4>
                            <p class="text-xs font-semibold text-amber-500 uppercase mt-1 mb-4">Focus on Architecture</p>
                            <p class="text-sm text-slate-600 mb-6 flex-grow">Mendalami arsitektur aplikasi tingkat enterprise, testing, dan DevOps.</p>
                            <div class="flex flex-wrap gap-2 pt-4 border-t border-slate-50">
                                <span class="px-3 py-1 bg-slate-50 rounded-lg text-[10px] font-bold">SYSTEM ARCHITECT</span>
                                <span class="px-3 py-1 bg-slate-50 rounded-lg text-[10px] font-bold">DEVOPS</span>
                            </div>
                        </div>
                    </div>

                    <div class="min-w-full md:min-w-[400px] snap-center">
                        <div class="bg-white border border-slate-100 rounded-[32px] p-8 shadow-sm hover:shadow-xl transition-all h-full flex flex-col">
                            <div class="w-14 h-14 bg-orange-50 text-orange-600 rounded-2xl flex items-center justify-center text-2xl mb-6 shadow-inner">
                                <i class="fas fa-database"></i>
                            </div>
                            <h4 class="text-xl font-bold text-navy tracking-tight">D3 - Manajemen Informatika</h4>
                            <p class="text-xs font-semibold text-amber-500 uppercase mt-1 mb-4">Professional IT Skills</p>
                            <p class="text-sm text-slate-600 mb-6 flex-grow">Program vokasi 3 tahun yang dirancang agar lulusan siap langsung terjun ke dunia kerja.</p>
                            <div class="flex flex-wrap gap-4 pt-4 border-t border-slate-50">
                                <div class="text-center">
                                    <span class="text-[10px] font-bold block">3 TAHUN</span>
                                    <p class="text-[8px] text-slate-400">STUDI</p>
                                </div>
                                <div class="text-center border-l pl-4">
                                    <span class="text-[10px] font-bold block">PRAKTISI</span>
                                    <p class="text-[8px] text-slate-400">FOKUS</p>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="min-w-full md:min-w-[400px] snap-center">
                        <div class="bg-white border border-slate-100 rounded-[32px] p-8 shadow-sm hover:shadow-xl transition-all h-full flex flex-col">
                            <div class="w-14 h-14 bg-orange-50 text-orange-600 rounded-2xl flex items-center justify-center text-2xl mb-6 shadow-inner">
                                <i class="fas fa-database"></i>
                            </div>
                            <h4 class="text-xl font-bold text-navy tracking-tight">Sastra Jepang</h4>
                            <p class="text-xs font-semibold text-amber-500 uppercase mt-1 mb-4"></p>
                            <p class="text-sm text-slate-600 mb-6 flex-grow">Program vokasi 3 tahun yang dirancang agar lulusan siap langsung terjun ke dunia kerja.</p>
                            <div class="flex flex-wrap gap-4 pt-4 border-t border-slate-50">
                                <div class="text-center">
                                    <span class="text-[10px] font-bold block">3 TAHUN</span>
                                    <p class="text-[8px] text-slate-400">STUDI</p>
                                </div>
                                <div class="text-center border-l pl-4">
                                    <span class="text-[10px] font-bold block">PRAKTISI</span>
                                    <p class="text-[8px] text-slate-400">BAHASA</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="flex justify-center gap-2 mt-4" id="slider-dots"></div>
            </div>
        </div>
    </section>

    <footer class="bg-navy text-slate-300 py-16 text-center reveal">
        <div class="max-w-7xl mx-auto px-6">
            <img src="https://siakad.ikmi.ac.id/images/logo-avatar.png" class="w-16 mx-auto mb-6 grayscale brightness-200">
            <p class="font-bold text-white text-xl uppercase tracking-widest">STMIK IKMI CIREBON</p>
            <p class="text-sm mt-2 opacity-80 italic">The Center of Excellence in Information Technology</p>
            <p class="text-[10px] mt-12 opacity-50 uppercase tracking-widest">© 2026 IKMI CERDAS • Developed for Excellence</p>
        </div>
    </footer>

    <nav class="fixed bottom-0 inset-x-0 bg-white/95 backdrop-blur-md border-t shadow-2xl lg:hidden z-50">
        <div class="flex justify-around py-4 text-[10px] font-bold uppercase tracking-tighter">
            <a href="#beranda" class="flex flex-col items-center text-navy gap-1"><i class="fas fa-house text-lg"></i>Home</a>
            <a href="#fitur" class="flex flex-col items-center text-slate-400 gap-1"><i class="fas fa-layer-group text-lg"></i>Fitur</a>
            <a href="#prodi" class="flex flex-col items-center text-slate-400 gap-1"><i class="fas fa-graduation-cap text-lg"></i>Prodi</a>
            <a href="#" class="flex flex-col items-center text-slate-400 gap-1"><i class="fas fa-user-circle text-lg"></i>Bantuan</a>
        </div>
    </nav>

    <script src="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.js"></script>
    <script>
        // --- LOGIKA SPLASH SCREEN ---
        window.addEventListener('load', () => {
            const splash = document.getElementById('splash-screen');
            setTimeout(() => {
                splash.style.opacity = '0';
                splash.style.visibility = 'hidden';
                splash.style.transform = 'scale(1.1)';
                reveal(); // Jalankan reveal setelah splash hilang
            }, 1800);
        });

        // --- LOGIKA REVEAL ON SCROLL ---
        function reveal() {
            const reveals = document.querySelectorAll(".reveal");
            for (let i = 0; i < reveals.length; i++) {
                let windowHeight = window.innerHeight;
                let elementTop = reveals[i].getBoundingClientRect().top;
                let elementVisible = 100;
                if (elementTop < windowHeight - elementVisible) {
                    reveals[i].classList.add("active");
                }
            }
        }
        window.addEventListener("scroll", reveal);

        // Progress Bar on Scroll
        window.addEventListener('scroll', () => {
            const h = document.documentElement;
            const scrollPercent = (h.scrollTop / (h.scrollHeight - h.clientHeight)) * 100;
            const progressEl = document.getElementById('progress');
            if(progressEl) progressEl.style.width = scrollPercent + '%';
        });

        // Initialize Swiper (Fitur Akademik)
        new Swiper('.fiturSwiper', {
            slidesPerView: 1,
            spaceBetween: 25,
            loop: true,
            autoplay: {
                delay: 3500,
                disableOnInteraction: false,
            },
            pagination: {
                el: '.swiper-pagination',
                clickable: true,
            },
            breakpoints: {
                640: { slidesPerView: 2 },
                1024: { slidesPerView: 3 }
            }
        });

        // Prodi Auto Slider Logic
        const slider = document.getElementById('prodi-slider');
        let isPaused = false;

        function autoPlay() {
            if (!isPaused && slider) {
                const firstCard = slider.querySelector('div');
                const cardWidth = firstCard.offsetWidth + 24; 
                const totalWidth = slider.scrollWidth;
                const currentScroll = slider.scrollLeft;

                if (currentScroll + slider.offsetWidth >= totalWidth - 10) {
                    slider.scrollTo({ left: 0, behavior: 'smooth' });
                } else {
                    slider.scrollBy({ left: cardWidth, behavior: 'smooth' });
                }
            }
        }

        let slideInterval = setInterval(autoPlay, 3000);

        if(slider) {
            slider.addEventListener('mouseenter', () => isPaused = true);
            slider.addEventListener('mouseleave', () => isPaused = false);
            slider.addEventListener('touchstart', () => isPaused = true);
            slider.addEventListener('touchend', () => {
                setTimeout(() => isPaused = false, 2000);
            });
        }
    </script>
</body>
</html>