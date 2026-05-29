<?php
// register_admin.php
session_start();
include 'config/db_koneksi.php';

// Inisialisasi variabel error dan success
$error = null;
$success = null;

// Proses registrasi
if (isset($_POST['register'])) {
    // Ambil data dari form
    $username = mysqli_real_escape_string($koneksi, trim($_POST['username']));
    $role     = mysqli_real_escape_string($koneksi, $_POST['role']);
    $password = trim($_POST['password']);

    // 1. VALIDASI INPUT
    if (empty($username) || empty($password) || empty($role)) {
        $error = "Semua field harus diisi!";
    } 
    // Validasi panjang password
    elseif (strlen($password) < 6) {
        $error = "Password minimal 6 karakter!";
    }
    // Validasi role
    elseif (!in_array($role, ['admin', 'dosen'])) {
        $error = "Role tidak valid!";
    } 
    else {
        // 2. CEK USERNAME SUDAH ADA ATAU BELUM
        $cek_query = "SELECT * FROM users WHERE username = '$username'";
        $cek = mysqli_query($koneksi, $cek_query);
        
        if (!$cek) {
            $error = "Error database: " . mysqli_error($koneksi);
        } 
        elseif (mysqli_num_rows($cek) > 0) {
            $error = "Username '$username' sudah terdaftar! Silakan gunakan username lain.";
        } 
        else {
            // 3. HASH PASSWORD
            $password_hashed = password_hash($password, PASSWORD_DEFAULT);
            
            // 4. INSERT KE DATABASE
            $insert_query = "INSERT INTO users (username, password, role) VALUES ('$username', '$password_hashed', '$role')";
            
            if (mysqli_query($koneksi, $insert_query)) {
                // 5. AUTO-LOGIN SETELAH REGISTRASI BERHASIL
                $new_user_id = mysqli_insert_id($koneksi);
                
                // Set session
                $_SESSION['user_id']  = $new_user_id;
                $_SESSION['username'] = $username;
                $_SESSION['role']     = $role;
                
                // Set pesan success di session untuk ditampilkan di dashboard
                $_SESSION['success'] = "Selamat datang, $username! Akun Anda berhasil didaftarkan.";

                // 6. REDIRECT KE DASHBOARD SESUAI ROLE
                if ($role === 'admin') {
                    header('Location: admin/dashboard_admin.php');
                } else {
                    header('Location: admin/dashboard_dosen.php');
                }
                exit();
            } else {
                $error = "Gagal mendaftar: " . mysqli_error($koneksi);
            }
        }
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar Staf - IKMI Cerdas</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;600;700;800&display=swap');
        body { font-family: 'Plus Jakarta Sans', sans-serif; }
    </style>
</head>
<body class="bg-gradient-to-br from-slate-100 to-indigo-50 min-h-screen flex items-center justify-center p-4">
    
    <div class="w-full max-w-md">
        <div class="bg-white rounded-3xl shadow-2xl overflow-hidden border border-slate-200">
            
            <!-- Header -->
            <div class="bg-gradient-to-br from-indigo-600 to-indigo-800 p-10 text-center text-white relative overflow-hidden">
                <div class="bg-white/20 w-16 h-16 rounded-2xl flex items-center justify-center mx-auto mb-4 backdrop-blur-md">
                    <i class="fas fa-user-plus text-3xl"></i>
                </div>
                <h2 class="text-2xl font-black text-white uppercase tracking-tight">Daftar Akun</h2>
                <p class="text-indigo-100 text-sm mt-2">Registrasi Admin & Dosen</p>
                
                <div class="absolute -top-10 -right-10 w-32 h-32 bg-white/10 rounded-full"></div>
                <div class="absolute -bottom-10 -left-10 w-40 h-40 bg-white/5 rounded-full"></div>
            </div>

            <!-- Form -->
            <div class="p-8">
                <!-- Error Message -->
                <?php if($error): ?>
                    <div class="bg-rose-50 border-l-4 border-rose-500 text-rose-700 p-4 rounded-xl mb-6 text-sm flex items-start gap-3">
                        <i class="fas fa-exclamation-circle mt-0.5"></i>
                        <span><?= htmlspecialchars($error) ?></span>
                    </div>
                <?php endif; ?>

                <!-- Success Message -->
                <?php if($success): ?>
                    <div class="bg-emerald-50 border-l-4 border-emerald-500 text-emerald-700 p-4 rounded-xl mb-6 text-sm flex items-start gap-3">
                        <i class="fas fa-check-circle mt-0.5"></i>
                        <span><?= htmlspecialchars($success) ?></span>
                    </div>
                <?php endif; ?>

                <form method="POST" action="" class="space-y-5">
                    
                    <!-- Username -->
                    <div>
                        <label class="block text-xs font-black text-slate-600 uppercase mb-2 tracking-widest">
                            <i class="fas fa-user text-indigo-600 mr-1"></i> Username
                        </label>
                        <div class="relative">
                            <span class="absolute inset-y-0 left-0 pl-4 flex items-center text-slate-400">
                                <i class="fas fa-user text-sm"></i>
                            </span>
                            <input 
                                type="text" 
                                name="username" 
                                required 
                                placeholder="Masukkan username"
                                value="<?= isset($_POST['username']) ? htmlspecialchars($_POST['username']) : '' ?>"
                                class="w-full pl-11 pr-4 py-3.5 rounded-2xl bg-slate-50 border-2 border-slate-200 focus:outline-none focus:border-indigo-600 focus:bg-white transition-all text-sm font-semibold"
                            >
                        </div>
                        <p class="text-xs text-slate-400 mt-1 ml-1">Username akan digunakan untuk login</p>
                    </div>
                    
                    <!-- Role -->
                    <div>
                        <label class="block text-xs font-black text-slate-600 uppercase mb-2 tracking-widest">
                            <i class="fas fa-user-tag text-indigo-600 mr-1"></i> Role Jabatan
                        </label>
                        <div class="relative">
                            <span class="absolute inset-y-0 left-0 pl-4 flex items-center text-slate-400 pointer-events-none z-10">
                                <i class="fas fa-user-shield text-sm"></i>
                            </span>
                            <select 
                                name="role" 
                                class="w-full pl-11 pr-4 py-3.5 rounded-2xl bg-slate-50 border-2 border-slate-200 outline-none cursor-pointer text-sm font-semibold appearance-none focus:border-indigo-600 focus:bg-white transition-all"
                            >
                                <option value="dosen" <?= (isset($_POST['role']) && $_POST['role'] === 'dosen') ? 'selected' : '' ?>>Dosen</option>
                                <option value="admin" <?= (isset($_POST['role']) && $_POST['role'] === 'admin') ? 'selected' : '' ?>>Administrator</option>
                            </select>
                            <span class="absolute inset-y-0 right-0 pr-4 flex items-center pointer-events-none">
                                <i class="fas fa-chevron-down text-slate-400 text-xs"></i>
                            </span>
                        </div>
                        <p class="text-xs text-slate-400 mt-1 ml-1">Pilih sesuai jabatan Anda</p>
                    </div>
                    
                    <!-- Password -->
                    <div>
                        <label class="block text-xs font-black text-slate-600 uppercase mb-2 tracking-widest">
                            <i class="fas fa-lock text-indigo-600 mr-1"></i> Password
                        </label>
                        <div class="relative">
                            <span class="absolute inset-y-0 left-0 pl-4 flex items-center text-slate-400">
                                <i class="fas fa-lock text-sm"></i>
                            </span>
                            <input 
                                type="password" 
                                name="password" 
                                required 
                                placeholder="Minimal 6 karakter"
                                class="w-full pl-11 pr-4 py-3.5 rounded-2xl bg-slate-50 border-2 border-slate-200 focus:outline-none focus:border-indigo-600 focus:bg-white transition-all text-sm"
                            >
                        </div>
                        <p class="text-xs text-slate-400 mt-1 ml-1">Gunakan kombinasi huruf dan angka</p>
                    </div>
                    
                    <!-- Submit Button -->
                    <button 
                        type="submit"
                        name="register" 
                        class="w-full bg-indigo-600 hover:bg-indigo-700 text-white font-black py-4 rounded-2xl shadow-xl shadow-indigo-200 transition-all transform active:scale-95 uppercase text-xs tracking-[0.2em]"
                    >
                        <i class="fas fa-user-check mr-2"></i> Daftar & Masuk Dashboard
                    </button>
                </form>

                <!-- Link ke Login -->
                <div class="mt-6 text-center border-t border-slate-100 pt-6">
                    <p class="text-slate-400 text-xs font-medium">Sudah punya akun?</p>
                    <a href="index.php" class="inline-block mt-2 text-indigo-600 font-black text-xs uppercase tracking-tighter hover:text-indigo-800 transition">
                        <i class="fas fa-sign-in-alt mr-1"></i> Login Disini 
                        <i class="fas fa-arrow-right ml-1 text-[10px]"></i>
                    </a>
                </div>
            </div>
        </div>

        <!-- Footer -->
        <p class="text-center text-slate-500 text-[10px] font-bold uppercase tracking-[0.3em] mt-8">
            &copy; <?= date('Y'); ?> ICT SUPPORT IKMI CIREBON
        </p>
    </div>

    <script>
        // Auto-hide alert after 5 seconds
        setTimeout(function() {
            const alerts = document.querySelectorAll('[class*="border-l-4"]');
            alerts.forEach(alert => {
                alert.style.transition = 'opacity 0.5s';
                alert.style.opacity = '0';
                setTimeout(() => alert.remove(), 500);
            });
        }, 5000);
    </script>

</body>
</html>