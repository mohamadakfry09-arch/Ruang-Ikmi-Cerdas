<?php
session_start();
include '../config/db_koneksi.php';

// Proteksi Login Mahasiswa
if (!isset($_SESSION['mhs_id'])) {
    header('Location: mahasiswa_login.php');
    exit();
}

// Data Dummy / Simulasi (Dapat dihubungkan ke Database)
$nama_mk = "Pemrograman Aplikasi Mobile";
$dosen = "Dr. Heru Wijaya, M.Kom";
$jml_mhs = 29;
$pertemuan_aktif = 12;
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, viewport-fit=cover">
    <title>Detail Kuliah - Ruang IKMI</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;600;700;800&display=swap');
        body { font-family: 'Plus Jakarta Sans', sans-serif; background: #f8fafc; }
        .tap-scale:active { transform: scale(0.98); transition: 0.1s; }
        
        /* Gaya Accordion Tradisional iOS */
        .accordion-content { max-height: 0; overflow: hidden; transition: max-height 0.3s ease-out; }
        .accordion-item.active .accordion-content { max-height: 1000px; transition: max-height 0.5s ease-in; }
        .accordion-item.active .chevron { transform: rotate(180deg); }
    </style>
</head>
<body class="pb-24">

    <header class="bg-indigo-700 p-8 text-white rounded-b-[3rem] shadow-xl relative overflow-hidden">
        <div class="relative z-10">
            <a href="dashboard_mhs.php" class="text-indigo-200 mb-4 inline-block"><i class="fas fa-arrow-left mr-2"></i> Kembali</a>
            <h1 class="text-2xl font-black leading-tight"><?= $nama_mk ?></h1>
            <p class="text-indigo-100 text-xs mt-2 opacity-80"><?= $dosen ?></p>
            
            <div class="flex gap-4 mt-6">
                <div class="bg-white/10 px-4 py-2 rounded-2xl backdrop-blur-md border border-white/10">
                    <p class="text-[8px] font-black uppercase opacity-60">Mahasiswa</p>
                    <p class="text-sm font-bold"><?= $jml_mhs ?> Mhs</p>
                </div>
                <div class="bg-white/10 px-4 py-2 rounded-2xl backdrop-blur-md border border-white/10">
                    <p class="text-[8px] font-black uppercase opacity-60">Sesi</p>
                    <p class="text-sm font-bold"><?= $pertemuan_aktif ?> / 16</p>
                </div>
            </div>
        </div>
        <div class="absolute -bottom-10 -right-10 w-40 h-40 bg-white/10 rounded-full blur-3xl"></div>
    </header>

    <div class="max-w-md mx-auto p-5 space-y-4">
        
        <div class="accordion-item active bg-white rounded-[2rem] shadow-sm border border-slate-100 overflow-hidden">
            <button onclick="toggleAccordion(this)" class="w-full p-6 flex justify-between items-center text-indigo-600">
                <span class="font-black text-xs uppercase tracking-widest flex items-center gap-3">
                    <i class="fas fa-link"></i> Utama & Integrasi
                </span>
                <i class="fas fa-chevron-down chevron transition-transform text-xs"></i>
            </button>
            <div class="accordion-content">
                <div class="px-6 pb-6 grid grid-cols-2 gap-3">
                    <a href="#" class="bg-emerald-500 p-4 rounded-2xl text-white text-center tap-scale shadow-lg shadow-emerald-100">
                        <i class="fab fa-whatsapp text-2xl mb-1"></i>
                        <p class="text-[8px] font-black uppercase">Grup WhatsApp</p>
                    </a>
                    <a href="#" class="bg-blue-600 p-4 rounded-2xl text-white text-center tap-scale shadow-lg shadow-blue-100">
                        <i class="fas fa-video text-2xl mb-1"></i>
                        <p class="text-[8px] font-black uppercase">Zoom Meeting</p>
                    </a>
                </div>
            </div>
        </div>

        <div class="accordion-item bg-white rounded-[2rem] shadow-sm border border-slate-100 overflow-hidden">
            <button onclick="toggleAccordion(this)" class="w-full p-6 flex justify-between items-center text-slate-800">
                <span class="font-black text-xs uppercase tracking-widest flex items-center gap-3">
                    <i class="fas fa-calendar-check"></i> Pertemuan & Ujian
                </span>
                <i class="fas fa-chevron-down chevron transition-transform text-xs text-slate-300"></i>
            </button>
            <div class="accordion-content">
                <div class="px-6 pb-6 space-y-3">
                    <div class="flex items-center justify-between p-4 bg-slate-50 rounded-2xl border border-slate-100">
                        <span class="text-xs font-bold text-slate-600 text-center">P-7 <br> <b class="text-rose-600 uppercase text-[10px]">UTS</b></span>
                        <a href="absensi.php" class="bg-indigo-600 text-white px-4 py-2 rounded-xl text-[10px] font-black">ABSEN</a>
                    </div>
                    <div class="flex items-center justify-between p-4 bg-slate-50 rounded-2xl border border-slate-100">
                        <span class="text-xs font-bold text-slate-600 text-center">P-16 <br> <b class="text-rose-600 uppercase text-[10px]">UAS</b></span>
                        <span class="text-[10px] font-black text-slate-300">TERKUNCI</span>
                    </div>
                </div>
            </div>
        </div>

        <div class="accordion-item bg-white rounded-[2rem] shadow-sm border border-slate-100 overflow-hidden">
            <button onclick="toggleAccordion(this)" class="w-full p-6 flex justify-between items-center text-slate-800">
                <span class="font-black text-xs uppercase tracking-widest flex items-center gap-3">
                    <i class="fas fa-file-pdf"></i> RPS & Referensi
                </span>
                <i class="fas fa-chevron-down chevron transition-transform text-xs text-slate-300"></i>
            </button>
            <div class="accordion-content">
                <div class="px-6 pb-6 space-y-4 text-center">
                    <div class="p-6 bg-rose-50 border-2 border-dashed border-rose-100 rounded-3xl">
                        <i class="fas fa-cloud-arrow-up text-rose-200 text-3xl mb-3"></i>
                        <p class="text-[10px] font-black text-rose-400 uppercase leading-relaxed">Dosen Belum Upload <br> Materi Referensi</p>
                    </div>
                    <button class="w-full py-4 bg-slate-100 text-slate-400 rounded-2xl font-black text-[10px] uppercase">Lihat RPS Lengkap</button>
                </div>
            </div>
        </div>

        <div class="accordion-item bg-white rounded-[2rem] shadow-sm border border-slate-100 overflow-hidden">
            <button onclick="toggleAccordion(this)" class="w-full p-6 flex justify-between items-center text-slate-800">
                <span class="font-black text-xs uppercase tracking-widest flex items-center gap-3">
                    <i class="fas fa-comments"></i> Forum Diskusi
                </span>
                <i class="fas fa-chevron-down chevron transition-transform text-xs text-slate-300"></i>
            </button>
            <div class="accordion-content">
                <div class="px-6 pb-6 space-y-4">
                    <div class="bg-indigo-50 p-4 rounded-2xl border border-indigo-100">
                        <p class="text-[10px] font-black text-indigo-600 mb-1">MHS_ID: 2024001</p>
                        <p class="text-xs text-slate-600">Mohon izin bertanya pak, apakah materi pertemuan 12 sudah diupload?</p>
                    </div>
                    <form class="relative">
                        <input type="text" placeholder="Tulis komentar..." class="w-full p-4 bg-slate-50 border border-slate-100 rounded-2xl text-xs outline-none focus:border-indigo-600">
                        <button type="submit" class="absolute right-2 top-2 w-10 h-10 bg-indigo-600 text-white rounded-xl"><i class="fas fa-paper-plane text-xs"></i></button>
                    </form>
                </div>
            </div>
        </div>

    </div>

    <nav class="fixed bottom-0 left-0 right-0 bg-white/90 backdrop-blur-md border-t border-slate-100 safe-area-inset z-50">
        <div class="flex justify-around items-center h-16">
            <a href="dashboard_mhs.php" class="text-slate-400 flex flex-col items-center tap-scale"><i class="fas fa-house text-lg"></i></a>
            <div class="relative -mt-10">
                <a href="absensi.php" class="bg-indigo-600 w-14 h-14 rounded-2xl flex items-center justify-center shadow-lg shadow-indigo-300 border-4 border-white tap-scale">
                    <i class="fas fa-calendar-check text-white text-xl"></i>
                </a>
            </div>
            <a href="../process_auth_mhs.php?logout_mhs=1" class="text-rose-400 flex flex-col items-center tap-scale"><i class="fas fa-power-off text-lg"></i></a>
        </div>
    </nav>

    <script>
        function toggleAccordion(btn) {
            const item = btn.parentNode;
            const isActive = item.classList.contains('active');
            
            // Tutup semua accordion yang sedang terbuka
            document.querySelectorAll('.accordion-item').forEach(acc => acc.classList.remove('active'));
            
            // Jika sebelumnya tidak aktif, maka buka
            if (!isActive) {
                item.classList.add('active');
            }
        }
    </script>

</body>
</html>