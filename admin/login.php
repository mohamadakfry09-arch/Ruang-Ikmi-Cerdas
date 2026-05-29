<?php
session_start();

// Jika sudah login, langsung lempar ke dashboard masing-masing
if (isset($_SESSION['user_id'])) {
    if ($_SESSION['role'] === 'admin') {
        header('Location: admin/dashboard_admin.php');
    } else {
        header('Location: admin/dashboard_dosen.php');
    }
    exit();
}

// Ambil pesan error jika ada
$error_message = isset($_SESSION['error']) ? $_SESSION['error'] : null;
$success_message = isset($_SESSION['success']) ? $_SESSION['success'] : null;
unset($_SESSION['error'], $_SESSION['success']);
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Staf - Ruang IKMI Cerdas</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;600;700;800&display=swap');
        body { font-family: 'Plus Jakarta Sans', sans-serif; }
    </style>
</head>
<body class="bg-slate-100 min-h-screen flex items-center justify-center p-4">

    <div class="w-full max-w-md">
        <div class="bg-white shadow-2xl rounded-[2.5rem] overflow-hidden border border-slate-200">
            
            <div class="bg-indigo-700 p-10 text-center text-white relative">
                <div class="bg-white/20 w-16 h-16 rounded-2xl flex items-center justify-center mx-auto mb-4 backdrop-blur-md">
                    <i class="fas fa-user-shield text-3xl"></i>
                </div>
                <h2 class="text-2xl font-black uppercase tracking-widest leading-none">Portal Staf</h2>
                <p class="text-indigo-100 text-xs mt-2 font-medium">admin & Dosen</p>
                
                <div class="absolute -top-10 -right-10 w-32 h-32 bg-white/10 rounded-full"></div>
            </div>

            <div class="p-8">
                <?php if ($error_message): ?>
                    <div class="bg-rose-50 border-l-4 border-rose-500 text-rose-700 p-4 rounded-xl mb-6 text-sm font-bold flex items-center gap-3">
                        <i class="fas fa-exclamation-circle"></i>
                        <span><?= htmlspecialchars($error_message); ?></span>
                    </div>
                <?php endif; ?>

                <?php if ($success_message): ?>
                    <div class="bg-emerald-50 border-l-4 border-emerald-500 text-emerald-700 p-4 rounded-xl mb-6 text-sm font-bold flex items-center gap-3">
                        <i class="fas fa-check-circle"></i>
                        <span><?= htmlspecialchars($success_message); ?></span>
                    </div>
                <?php endif; ?>

                <form action="auth.php" method="POST" class="space-y-5">
                    <div>
                        <label class="block text-slate-600 text-[10px] font-black uppercase mb-2 ml-1 tracking-widest">Username</label>
                        <div class="relative group">
                            <span class="absolute inset-y-0 left-0 pl-4 flex items-center text-slate-400 group-focus-within:text-indigo-600 transition">
                                <i class="fas fa-user"></i>
                            </span>
                            <input type="text" name="username" placeholder="Masukkan Username" required
                                class="w-full pl-11 pr-5 py-4 bg-slate-50 border-2 border-slate-50 rounded-2xl focus:outline-none focus:border-indigo-600 focus:bg-white transition-all text-sm font-semibold">
                        </div>
                    </div>
                    
                    <div>
                        <label class="block text-slate-600 text-[10px] font-black uppercase mb-2 ml-1 tracking-widest">Password</label>
                        <div class="relative group">
                            <span class="absolute inset-y-0 left-0 pl-4 flex items-center text-slate-400 group-focus-within:text-indigo-600 transition">
                                <i class="fas fa-lock"></i>
                            </span>
                            <input type="password" name="password" placeholder="••••••••" required
                                class="w-full pl-11 pr-5 py-4 bg-slate-50 border-2 border-slate-50 rounded-2xl focus:outline-none focus:border-indigo-600 focus:bg-white transition-all text-sm">
                        </div>
                    </div>
                    
                    <button type="submit" name="login"
                        class="w-full bg-indigo-600 hover:bg-indigo-700 text-white font-black py-4 rounded-2xl shadow-xl shadow-indigo-200 transition-all transform active:scale-95 uppercase text-xs tracking-[0.2em]">
                        Masuk Sistem <i class="fas fa-sign-in-alt ml-2"></i>
                    </button>
                </form>

                <div class="mt-8 text-center border-t border-slate-100 pt-6">
                    <p class="text-slate-400 text-xs font-medium">Belum terdaftar sebagai staf?</p>
                    <a href="register_admin.php" class="inline-block mt-2 text-indigo-600 font-black text-xs uppercase tracking-tighter hover:text-indigo-800 transition">
                        Daftar Akun Baru <i class="fas fa-arrow-right ml-1 text-[10px]"></i>
                    </a>
                </div>
            </div>
        </div>

        <p class="text-center text-slate-400 text-[10px] font-bold uppercase tracking-[0.3em] mt-8">
            &copy; <?= date('Y'); ?> ICT SUPPORT IKMI CIREBON
        </p>
    </div>

</body>
</html>