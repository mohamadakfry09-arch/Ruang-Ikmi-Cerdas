<?php
// admin/tambah_mahasiswa.php
session_start();
include '../config/db_koneksi.php';

// Proteksi halaman - hanya admin
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    $_SESSION['error'] = "Hanya Admin yang dapat menambah mahasiswa.";
    header('Location: dashboard_' . ($_SESSION['role'] ?? 'admin') . '.php');
    exit();
}

// Generate CAPTCHA code
$_SESSION['captcha_code'] = substr(str_shuffle('ABCDEFGHJKLMNPQRSTUVWXYZ23456789'), 0, 6);

$success_message = $_SESSION['success'] ?? null;
$error_message = $_SESSION['error'] ?? null;
unset($_SESSION['success'], $_SESSION['error']);
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no, viewport-fit=cover">
    <meta name="apple-mobile-web-app-capable" content="yes">
    <title>Pendaftaran Mahasiswa - IKMI Portal</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap');
        
        body { 
            font-family: 'Plus Jakarta Sans', sans-serif; 
            background-color: #f8fafc;
            color: #1e293b;
            -webkit-tap-highlight-color: transparent;
        }

        /* iOS Background Blur */
        .glass-nav {
            background: rgba(255, 255, 255, 0.8);
            backdrop-filter: blur(20px);
            -webkit-backdrop-filter: blur(20px);
            border-bottom: 1px solid rgba(226, 232, 240, 0.8);
        }

        /* Smooth Tap Interaction */
        .tap-scale { transition: transform 0.1s ease; }
        .tap-scale:active { transform: scale(0.96); }

        /* Modern Blue Gradient */
        .bg-ikmi-gradient {
            background: linear-gradient(135deg, #1e3a8a 0%, #3b82f6 100%);
        }

        /* Custom Scroll Hide */
        .no-scrollbar::-webkit-scrollbar { display: none; }

        #loader { display: none; }
        @keyframes spin { 0% { transform: rotate(0deg); } 100% { transform: rotate(360deg); } }
        .spinner { animation: spin 1s linear infinite; }
    </style>
</head>
<body class="min-h-screen pb-12">

    <nav class="glass-nav sticky top-0 z-50 px-6 py-4 flex items-center justify-between pt-[env(safe-area-inset-top)]">
        <a href="dashboard_admin.php" class="w-10 h-10 flex items-center justify-center bg-white border border-slate-200 rounded-2xl text-slate-600 tap-scale shadow-sm">
            <i class="fas fa-chevron-left"></i>
        </a>
        <div class="text-center">
            <h1 class="text-[10px] font-black uppercase tracking-[0.2em] text-blue-600">STMIK IKMI Cirebon</h1>
            <p class="text-sm font-extrabold text-slate-800">Data Mahasiswa</p>
        </div>
        <img src="https://siakad.ikmi.ac.id/images/logo-avatar.png" class="w-8 h-8 rounded-lg">
    </nav>

    <div class="max-w-xl mx-auto p-6 mt-4">
        
        <div class="mb-8 px-2">
            <h2 class="text-2xl font-extrabold text-slate-900 tracking-tight">Registrasi Baru</h2>
            <p class="text-slate-500 text-sm mt-1 font-medium">Input data mahasiswa untuk akses portal akademik cerdas.</p>
        </div>

        <?php if ($success_message): ?>
            <div class="bg-emerald-50 border border-emerald-100 text-emerald-700 p-4 rounded-[1.5rem] mb-6 flex items-center gap-3 shadow-sm shadow-emerald-100">
                <i class="fas fa-check-circle text-lg"></i>
                <span class="text-xs font-bold"><?= htmlspecialchars($success_message) ?></span>
            </div>
        <?php endif; ?>

        <?php if ($error_message): ?>
            <div class="bg-rose-50 border border-rose-100 text-rose-700 p-4 rounded-[1.5rem] mb-6 flex items-center gap-3 shadow-sm shadow-rose-100">
                <i class="fas fa-circle-exclamation text-lg"></i>
                <span class="text-xs font-bold"><?= htmlspecialchars($error_message) ?></span>
            </div>
        <?php endif; ?>

        <form action="process_mhs.php" method="POST" id="formMhs" class="space-y-6">
            <input type="hidden" name="action" value="tambah_mahasiswa">

            <div class="bg-white p-6 rounded-[2.5rem] shadow-sm border border-slate-100 space-y-5">
                <div class="flex items-center gap-3 mb-2 px-1">
                    <div class="w-8 h-8 bg-blue-50 text-blue-600 rounded-xl flex items-center justify-center text-xs">
                        <i class="fas fa-user-graduate"></i>
                    </div>
                    <h3 class="text-[10px] font-black uppercase tracking-widest text-slate-400">Identitas Mahasiswa</h3>
                </div>

                <div class="space-y-2">
                    <label class="text-[11px] font-bold text-slate-500 ml-1">NIM (Nomor Induk Mahasiswa)</label>
                    <input type="text" name="nim" placeholder="Contoh: 2021012345" required 
                        class="w-full px-5 py-4 bg-slate-50 border border-slate-100 rounded-2xl outline-none font-bold text-slate-700 focus:ring-2 focus:ring-blue-100 focus:bg-white transition-all">
                </div>

                <div class="space-y-2">
                    <label class="text-[11px] font-bold text-slate-500 ml-1">Nama Lengkap</label>
                    <input type="text" name="nama" placeholder="Masukkan nama sesuai KTP/Ijazah" required 
                        class="w-full px-5 py-4 bg-slate-50 border border-slate-100 rounded-2xl outline-none font-bold text-slate-700 focus:ring-2 focus:ring-blue-100 focus:bg-white transition-all">
                </div>

                <div class="space-y-2">
                    <label class="text-[11px] font-bold text-slate-500 ml-1">Program Studi</label>
                    <div class="relative">
                        <select name="prodi" required 
                            class="w-full px-5 py-4 bg-slate-50 border border-slate-100 rounded-2xl outline-none font-bold text-slate-700 appearance-none focus:ring-2 focus:ring-blue-100 focus:bg-white transition-all">
                            <option value="" disabled selected>Pilih Prodi</option>
                            <option value="Teknik Informatika">Teknik Informatika (S1)</option>
                            <option value="Sistem Informasi">Sistem Informasi (S1)</option>
                            <option value="Rekayasa Perangkat Lunak">RPL (S1)</option>
                            <option value="Manajemen Informatika">Manajemen Informatika (D3)</option>
                            <option value="Komputerisasi Akuntansi">Komputerisasi Akuntansi (D3)</option>
                        </select>
                        <i class="fas fa-chevron-down absolute right-5 top-1/2 -translate-y-1/2 text-slate-300 pointer-events-none text-xs"></i>
                    </div>
                </div>
            </div>

            <div class="bg-white p-6 rounded-[2.5rem] shadow-sm border border-slate-100 space-y-5">
                <div class="flex items-center gap-3 mb-2 px-1">
                    <div class="w-8 h-8 bg-amber-50 text-amber-600 rounded-xl flex items-center justify-center text-xs">
                        <i class="fas fa-key"></i>
                    </div>
                    <h3 class="text-[10px] font-black uppercase tracking-widest text-slate-400">Keamanan Akses</h3>
                </div>

                <div class="space-y-2">
                    <label class="text-[11px] font-bold text-slate-500 ml-1">Kata Sandi Akun</label>
                    <div class="relative">
                        <input type="password" name="password" id="passInput" placeholder="Min. 6 Karakter" required 
                            class="w-full px-5 py-4 bg-slate-50 border border-slate-100 rounded-2xl outline-none font-bold text-slate-700 focus:ring-2 focus:ring-blue-100 focus:bg-white transition-all">
                        <button type="button" onclick="togglePass()" class="absolute right-5 top-1/2 -translate-y-1/2 text-slate-300 tap-scale p-2">
                            <i class="fas fa-eye" id="eyeIcon"></i>
                        </button>
                    </div>
                </div>

                <div class="bg-slate-50 p-4 rounded-[1.5rem] border border-slate-100">
                    <div class="flex flex-col sm:flex-row items-center gap-4">
                        <div class="bg-slate-900 text-white px-6 py-3 rounded-2xl font-mono text-xl font-black tracking-[0.3em] shadow-lg shadow-slate-200 select-none transform -rotate-1">
                            <?= $_SESSION['captcha_code'] ?>
                        </div>
                        <input type="text" name="captcha" placeholder="Input Kode" required 
                            class="w-full px-4 py-3 bg-white border border-slate-200 rounded-xl outline-none font-black text-center text-indigo-600 uppercase tracking-widest">
                    </div>
                </div>
            </div>

            <div class="pt-4 px-2 space-y-4">
                <button type="submit" id="submitBtn" class="w-full bg-ikmi-gradient text-white font-black py-5 rounded-3xl shadow-xl shadow-blue-200 tap-scale flex items-center justify-center gap-3">
                    <span id="btnText">Daftarkan Mahasiswa</span>
                    <i class="fas fa-circle-notch spinner text-lg" id="loader"></i>
                    <i class="fas fa-arrow-right text-xs" id="arrowIcon"></i>
                </button>
                
                <a href="dashboard_admin.php" class="block text-center py-2 text-[10px] font-black text-slate-400 uppercase tracking-[0.2em] hover:text-rose-500 transition-colors tap-scale">
                    Batal & Kembali
                </a>
            </div>
        </form>

        <div class="mt-16 text-center">
            <p class="text-[9px] font-bold text-slate-300 uppercase tracking-[0.4em]">
                Secure Digital Architecture &copy; STMIK IKMI Cirebon
            </p>
        </div>
    </div>

    <script>
        function togglePass() {
            const input = document.getElementById('passInput');
            const icon = document.getElementById('eyeIcon');
            if (input.type === "password") {
                input.type = "text";
                icon.classList.replace('fa-eye', 'fa-eye-slash');
            } else {
                input.type = "password";
                icon.classList.replace('fa-eye-slash', 'fa-eye');
            }
        }

        document.getElementById('formMhs').onsubmit = function() {
            document.getElementById('btnText').innerText = "Memproses...";
            document.getElementById('loader').style.display = "block";
            document.getElementById('arrowIcon').style.display = "none";
            document.getElementById('submitBtn').classList.add('opacity-80', 'pointer-events-none');
        };
    </script>
</body>
</html>