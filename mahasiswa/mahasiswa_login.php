<?php
session_start();
if (isset($_SESSION['mhs_id'])) {
    header('Location: dashboard_mhs.php');
    exit();
}

// GENERATOR CAPTCHA SEDERHANA
if (!isset($_SESSION['captcha_login']) || isset($_GET['refresh'])) {
    $str = 'ABCDEFGHJKLMNPQRSTUVWXYZ23456789'; 
    $_SESSION['captcha_login'] = substr(str_shuffle($str), 0, 5);
}

$error_message = isset($_SESSION['mhs_error']) ? $_SESSION['mhs_error'] : null;
unset($_SESSION['mhs_error']);
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no, viewport-fit=cover">
    <title>Login - IKMI CERDAS</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap');
        body { font-family: 'Plus Jakarta Sans', sans-serif; background: #f8fafc; }
        
        /* Input TANPA BORDER */
        .login-input { 
            background-color: #f1f5f9; /* Warna latar belakang abu halus */
            border: none !important; /* Hapus semua border */
            height: 56px;
            transition: all 0.2s ease;
        }
        .login-input:focus { 
            background-color: #ffffff;
            box-shadow: 0 10px 15px -3px rgba(59, 130, 246, 0.1);
            outline: none;
        }
        .btn-active:active { transform: scale(0.98); }
        .merdeka-badge { background: linear-gradient(90deg, #fbbf24 0%, #f59e0b 100%); }
        .bg-ikmi { background: linear-gradient(135deg, #1e3a8a 0%, #3b82f6 100%); }
        
        /* Box Captcha Tanpa Border */
        .captcha-container {
            background-color: #f1f5f9;
            border: none !important;
        }
    </style>
</head>
<body class="min-h-screen flex flex-col items-center justify-center p-6">

    <div class="fixed top-0 w-full p-6 flex justify-between items-center z-50">
        <a href="index.php" class="text-slate-400 flex items-center gap-2 font-bold text-[11px] uppercase tracking-widest active:text-blue-600 transition-colors">
            <i class="fas fa-arrow-left"></i> Kembali
        </a>
    </div>

    <div class="w-full max-w-[400px] flex flex-col">
        
        <div class="text-center mb-8">
            <img src="https://siakad.ikmi.ac.id/images/logo-avatar.png" alt="Logo" class="w-20 h-20 mx-auto rounded-2xl shadow-xl mb-4 bg-white p-2 border-none">
            <div class="flex justify-center mb-3">
                <span class="merdeka-badge text-[9px] font-black uppercase px-3 py-1 rounded-full text-blue-900 shadow-sm border-none">Kampus Merdeka</span>
            </div>
            <h1 class="text-xl font-extrabold text-slate-800 tracking-tight leading-none uppercase">IKMI CERDAS</h1>
            <p class="text-xs font-semibold text-slate-400 mt-2 uppercase tracking-[0.2em]">Portal Mahasiswa</p>
        </div>

        <?php if ($error_message): ?>
            <div class="bg-rose-50 text-rose-600 p-4 rounded-2xl mb-6 text-xs font-bold flex items-center gap-3 border-none animate-shake">
                <i class="fas fa-circle-exclamation text-lg"></i>
                <span><?php echo htmlspecialchars($error_message); ?></span>
            </div>
        <?php endif; ?>

        <div class="bg-white p-8 rounded-[2.5rem] shadow-2xl shadow-slate-200/60 border-none">
            <form action="../process_auth_mhs.php" method="POST" class="space-y-5">
                <input type="hidden" name="login_mhs" value="1">

                <div class="space-y-2">
                    <label class="text-[10px] font-black text-slate-400 uppercase tracking-widest ml-1">Nomor Induk Mahasiswa</label>
                    <div class="relative">
                        <span class="absolute inset-y-0 left-0 pl-5 flex items-center text-slate-300">
                            <i class="fas fa-id-card text-lg"></i>
                        </span>
                        <input type="text" name="nim" required 
                               class="w-full pl-12 pr-6 login-input rounded-2xl text-sm font-bold placeholder:font-medium placeholder:text-slate-300 shadow-none" 
                               placeholder="Masukkan NIM">
                    </div>
                </div>

                <div class="space-y-2">
                    <div class="flex justify-between items-center px-1">
                        <label class="text-[10px] font-black text-slate-400 uppercase tracking-widest">Kata Sandi</label>
                        <a href="#" class="text-[10px] font-black text-blue-600 hover:underline border-none">Lupa?</a>
                    </div>
                    <div class="relative">
                        <span class="absolute inset-y-0 left-0 pl-5 flex items-center text-slate-300">
                            <i class="fas fa-lock text-lg"></i>
                        </span>
                        <input type="password" name="password" required 
                               class="w-full pl-12 pr-6 login-input rounded-2xl text-sm font-bold placeholder:font-medium placeholder:text-slate-300 shadow-none" 
                               placeholder="••••••••••••">
                    </div>
                </div>

                <div class="space-y-2 pt-1">
                    <label class="text-[10px] font-black text-slate-400 uppercase tracking-widest ml-1">Verifikasi</label>
                    <div class="flex items-center gap-3">
                        <div class="flex items-center rounded-2xl overflow-hidden flex-1 captcha-container h-[56px]">
                            <div class="text-slate-500 font-mono text-lg font-black px-4 flex-grow text-center select-none tracking-[0.3em] italic">
                                <?php echo $_SESSION['captcha_login']; ?>
                            </div>
                            <a href="?refresh=1" class="text-blue-600 px-4 hover:text-blue-800 transition-all border-none">
                                <i class="fas fa-sync-alt"></i>
                            </a>
                        </div>
                        <input type="text" name="captcha_input" required autocomplete="off"
                               class="w-24 h-[56px] bg-[#f1f5f9] border-none rounded-2xl text-sm font-black text-center focus:bg-white outline-none uppercase placeholder:text-[10px]" 
                               placeholder="KODE">
                    </div>
                </div>

                <button type="submit" class="w-full bg-ikmi text-white font-black py-4 rounded-2xl shadow-xl shadow-blue-500/20 btn-active mt-4 uppercase text-xs tracking-[0.2em] flex items-center justify-center gap-3 transition-all border-none">
                    <span>Masuk Sekarang</span>
                    <i class="fas fa-arrow-right text-xs"></i>
                </button>

                <div class="pt-3 text-center">
                    <p class="text-[11px] font-bold text-slate-400">
                        Belum punya akun? 
                        <a href="mahasiswa_register.php" class="text-blue-600 font-black hover:underline border-none">Registrasi Akun</a>
                    </p>
                </div>
            </form>
        </div>

        <div class="mt-12 text-center">
            <p class="text-[10px] font-bold text-slate-300 uppercase tracking-[0.4em]">
                STMIK IKMI CIREBON &copy; <?= date('Y'); ?>
            </p>
        </div>
    </div>

    <style>
        @keyframes shake {
            0%, 100% { transform: translateX(0); }
            25% { transform: translateX(-5px); }
            75% { transform: translateX(5px); }
        }
        .animate-shake { animation: shake 0.4s ease-in-out; }
    </style>

</body>
</html>