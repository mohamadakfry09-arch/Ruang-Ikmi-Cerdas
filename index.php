<?php
session_start();

// Jika sudah login, langsung lempar ke dashboard yang sesuai
if (isset($_SESSION['user_id'])) {
    $target = ($_SESSION['role'] === 'admin') ? 'admin/dashboard_admin.php' : 'admin/dashboard_dosen.php';
    header("Location: $target");
    exit();
}

$error_message = $_SESSION['error'] ?? null;
$success_message = $_SESSION['mhs_success'] ?? null;
unset($_SESSION['error'], $_SESSION['mhs_success']);
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, viewport-fit=cover">
    <meta name="apple-mobile-web-app-capable" content="yes">
    <title>Portal Staf - IKMI Cerdas (Kampus Merdeka)</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap');
        
        body { 
            font-family: 'Plus Jakarta Sans', sans-serif;
            background: #f1f5f9;
            overflow-x: hidden;
        }

        /* --- FITUR TAMBAHAN: CSS SPLASH & ANIMASI --- */
        #loader-wrapper {
            position: fixed;
            inset: 0;
            z-index: 10000;
            background: #1e3a8a;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            transition: all 0.8s cubic-bezier(0.77, 0, 0.175, 1);
        }

        .loader-logo {
            width: 80px;
            animation: pulse-ring 2s cubic-bezier(0.455, 0.03, 0.515, 0.955) infinite;
        }

        @keyframes pulse-ring {
            0% { transform: scale(0.8); opacity: 0.5; }
            50% { transform: scale(1.1); opacity: 1; }
            100% { transform: scale(0.8); opacity: 0.5; }
        }

        .loader-bar {
            width: 120px;
            height: 2px;
            background: rgba(255,255,255,0.1);
            margin-top: 20px;
            border-radius: 10px;
            overflow: hidden;
        }
        .loader-progress {
            width: 0%;
            height: 100%;
            background: #fbbf24;
            transition: width 1.5s ease-in-out;
        }

        .main-content {
            opacity: 0;
            transform: scale(0.98);
            transition: all 0.8s cubic-bezier(0.22, 1, 0.36, 1);
        }

        .main-content.visible {
            opacity: 1;
            transform: scale(1);
        }

        .group:focus-within {
            transform: translateX(5px);
            transition: transform 0.3s ease;
        }
        /* --- END FITUR TAMBAHAN --- */

        .ios-blur {
            background: rgba(255, 255, 255, 0.85);
            backdrop-filter: blur(20px);
            -webkit-backdrop-filter: blur(20px);
            border: 1px solid rgba(255, 255, 255, 0.5);
        }

        .merdeka-badge {
            background: linear-gradient(90deg, #fbbf24 0%, #f59e0b 100%);
        }

        .btn-interactive {
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        }

        .btn-interactive:active {
            transform: scale(0.97);
        }

        .input-borderless {
            background-color: #f8fafc;
            border: none !important;
            transition: all 0.25s ease;
        }

        .input-borderless:focus {
            background-color: #fff;
            outline: none;
            box-shadow: 0 10px 25px -5px rgba(30, 58, 138, 0.1);
            transform: translateY(-1px);
        }

        @keyframes slideUp {
            from { opacity: 0; transform: translateY(30px); }
            to { opacity: 1; transform: translateY(0); }
        }
        .animate-slide-up { animation: slideUp 0.7s cubic-bezier(0.16, 1, 0.3, 1) forwards; }
    </style>
</head>
<body class="min-h-screen flex items-center justify-center p-6">

    <div id="loader-wrapper">
        <img src="https://siakad.ikmi.ac.id/images/logo-avatar.png" class="loader-logo" alt="Loading...">
        <div class="loader-bar">
            <div class="loader-progress" id="js-loader-bar"></div>
        </div>
        <p class="text-white text-[10px] font-black uppercase tracking-[0.4em] mt-5 opacity-40">Akses Dosen & Administrasi Admin</p>
    </div>

    <div class="fixed top-0 left-0 w-full h-full -z-10 overflow-hidden">
        <div class="absolute top-[-10%] left-[-10%] w-[50%] h-[50%] bg-blue-100 rounded-full blur-[120px] opacity-60"></div>
        <div class="absolute bottom-[-10%] right-[-10%] w-[50%] h-[50%] bg-indigo-100 rounded-full blur-[120px] opacity-60"></div>
    </div>

    <div id="app-content" class="w-full max-w-[440px] animate-slide-up main-content">
        
        <div class="text-center mb-10">
            <div class="inline-block relative mb-6">
                <div class="absolute -inset-1 bg-blue-600 rounded-[2rem] blur opacity-20"></div>
                <div class="relative w-24 h-24 bg-white rounded-[2rem] shadow-2xl p-3 flex items-center justify-center border border-slate-100">
                    <img src="https://siakad.ikmi.ac.id/images/logo-avatar.png" 
                         alt="Logo IKMI" 
                         class="w-full h-full object-contain">
                </div>
            </div>
            
            <div class="flex justify-center mb-3">
                <span class="merdeka-badge text-[9px] font-black uppercase px-3 py-1 rounded-full text-blue-900 shadow-sm">Kampus Merdeka</span>
            </div>

            <h1 class="text-2xl font-black text-slate-900 tracking-tight leading-none uppercase italic">
                Portal <span class="text-blue-700 not-italic">IKMI Cerdas</span>
            </h1>
            <p class="text-slate-500 text-[10px] font-bold mt-2 uppercase tracking-[0.2em] opacity-70">
                Akses Dosen & Administrasi Admin
            </p>
        </div>

        <div class="ios-blur rounded-[2.5rem] p-8 shadow-[0_32px_64px_-12px_rgba(0,0,0,0.08)] relative overflow-hidden">
            
            <?php if ($error_message): ?>
                <div class="bg-rose-50 text-rose-600 p-4 rounded-2xl mb-6 text-xs font-bold border border-rose-100 flex items-center gap-3">
                    <i class="fas fa-circle-exclamation text-lg"></i>
                    <span><?= htmlspecialchars($error_message); ?></span>
                </div>
            <?php endif; ?>

            <?php if ($success_message): ?>
                <div class="bg-emerald-50 text-emerald-600 p-4 rounded-2xl mb-6 text-xs font-bold border border-emerald-100 flex items-center gap-3">
                    <i class="fas fa-circle-check text-lg"></i>
                    <span><?= htmlspecialchars($success_message); ?></span>
                </div>
            <?php endif; ?>

            <form action="auth.php" method="POST" class="space-y-6">
                <div class="space-y-2">
                    <label class="block text-slate-400 text-[10px] font-black uppercase mb-1 ml-4 tracking-widest">Identitas Login</label>
                    <div class="relative group">
                        <span class="absolute inset-y-0 left-0 pl-5 flex items-center text-slate-400 group-focus-within:text-blue-600 transition-colors">
                            <i class="fas fa-user-shield"></i>
                        </span>
                        <input type="text" name="username" placeholder="Username Anda" required
                            class="w-full pl-14 pr-6 py-4.5 input-borderless rounded-3xl font-bold text-slate-700 placeholder:text-slate-300 text-sm">
                    </div>
                </div>
                
                <div class="space-y-2">
                    <div class="flex justify-between items-center px-4">
                        <label class="block text-slate-400 text-[10px] font-black uppercase tracking-widest">Kata Sandi</label>
                        <a href="#" class="text-[9px] font-bold text-blue-600 hover:underline tracking-tighter">Lupa Akses?</a>
                    </div>
                    <div class="relative group">
                        <span class="absolute inset-y-0 left-0 pl-5 flex items-center text-slate-400 group-focus-within:text-blue-600 transition-colors">
                            <i class="fas fa-lock-open"></i>
                        </span>
                        <input type="password" name="password" id="password" placeholder="••••••••" required
                            class="w-full pl-14 pr-12 py-4.5 input-borderless rounded-3xl font-bold text-slate-700 placeholder:text-slate-300 text-sm">
                        <button type="button" onclick="togglePass()" class="absolute inset-y-0 right-0 pr-5 flex items-center text-slate-300 hover:text-blue-600 transition">
                            <i class="fas fa-eye" id="eye-icon"></i>
                        </button>
                    </div>
                </div>
                
                <button type="submit" name="login"
                    class="btn-interactive w-full bg-blue-800 hover:bg-blue-900 text-white font-black py-5 rounded-[2rem] shadow-xl shadow-blue-900/20 uppercase text-xs tracking-[0.2em] flex items-center justify-center gap-3 mt-4">
                    MASUK KE SISTEM <i class="fas fa-arrow-right-to-bracket"></i>
                </button>
            </form>

            <div class="mt-10 text-center border-t border-slate-100 pt-8">
                <p class="text-slate-400 text-[11px] font-bold uppercase tracking-widest">Akses Belum Aktif?</p>
                <a href="register_admin.php" class="btn-interactive inline-block mt-4 text-blue-800 font-black text-[11px] uppercase tracking-tighter hover:text-blue-900 transition bg-blue-50 px-8 py-3 rounded-2xl">
                    Registrasi Akun Baru
                </a>
            </div>
        </div>

        <div class="mt-12 text-center space-y-4">
            <div class="flex justify-center items-center gap-4 opacity-30 grayscale">
                <img src="https://upload.wikimedia.org/wikipedia/commons/b/b2/Logo_Kampus_Merdeka_Indonesia_Jaya.png" class="h-6">
                <div class="w-px h-4 bg-slate-400"></div>
                <img src="https://siakad.ikmi.ac.id/images/logo-avatar.png" class="h-6">
            </div>
            <p class="text-[9px] font-black text-slate-400 uppercase tracking-[0.4em] leading-relaxed">
                © <?php echo date('Y'); ?> STMIK IKMI CIREBON<br>
            </p>
        </div>
    </div>

    <script>
        function togglePass() {
            const passInput = document.getElementById('password');
            const eyeIcon = document.getElementById('eye-icon');
            if (passInput.type === 'password') {
                passInput.type = 'text';
                eyeIcon.classList.replace('fa-eye', 'fa-eye-slash');
            } else {
                passInput.type = 'password';
                eyeIcon.classList.replace('fa-eye-slash', 'fa-eye');
            }
        }

        /* FITUR TAMBAHAN: JS UNTUK SPLASH SCREEN */
        window.addEventListener('load', () => {
            const loaderBar = document.getElementById('js-loader-bar');
            const splash = document.getElementById('loader-wrapper');
            const content = document.getElementById('app-content');

            // Jalankan progress bar
            setTimeout(() => {
                loaderBar.style.width = '100%';
            }, 100);

            // Sembunyikan Splash & Tampilkan Konten
            setTimeout(() => {
                splash.style.transform = 'translateY(-100%)';
                content.classList.add('visible');
                
                // Hapus elemen dari DOM setelah animasi selesai
                setTimeout(() => {
                    splash.remove();
                }, 800);
            }, 1800); 
        });
    </script>
</body>
</html>