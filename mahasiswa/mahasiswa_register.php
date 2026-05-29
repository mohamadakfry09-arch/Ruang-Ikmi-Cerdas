<?php
session_start();
if (isset($_SESSION['mhs_id'])) {
    header('Location: dashboard_mhs.php');
    exit();
}
$error_message = isset($_SESSION['mhs_error']) ? $_SESSION['mhs_error'] : null;
unset($_SESSION['mhs_error']);
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no, viewport-fit=cover">
    <title>Registrasi Mahasiswa - IKMI Smart Student</title>
    
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap');
        
        body { 
            font-family: 'Plus Jakarta Sans', sans-serif; 
            background: linear-gradient(135deg, #f8fafc 0%, #e2e8f0 100%);
            -webkit-tap-highlight-color: transparent;
        }

        /* Borderless Input Style */
        .register-input { 
            background-color: #f1f5f9; 
            border: none !important;
            transition: all 0.25s cubic-bezier(0.4, 0, 0.2, 1);
        }

        .register-input:focus { 
            background-color: #fff; 
            outline: none; 
            box-shadow: 0 10px 25px -5px rgba(79, 70, 229, 0.1);
            transform: translateY(-1px);
        }

        .bg-ikmi {
            background: linear-gradient(135deg, #1e3a8a 0%, #3b82f6 100%);
        }

        .merdeka-badge {
            background: linear-gradient(90deg, #fbbf24 0%, #f59e0b 100%);
        }

        .btn-active:active { transform: scale(0.97); }

        /* Custom Select Arrow */
        .select-custom {
            appearance: none;
            -webkit-appearance: none;
            background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' fill='none' viewBox='0 0 24 24' stroke='%2394a3b8'%3E%3Cpath stroke-linecap='round' stroke-linejoin='round' stroke-width='2' d='M19 9l-7 7-7-7'%3E%3C/path%3E%3C/svg%3E");
            background-repeat: no-repeat;
            background-position: right 1rem center;
            background-size: 1em;
        }
    </style>
</head>
<body class="min-h-screen flex flex-col items-center justify-center p-4 text-[#1e293b]">

    <div class="fixed top-0 w-full p-6 flex justify-between items-center z-50">
        <a href="mahasiswa_login.php" class="text-blue-800 flex items-center gap-2 font-black text-[11px] uppercase tracking-widest active:opacity-40">
            <i class="fas fa-arrow-left"></i> Login
        </a>
        <span class="text-[10px] font-black text-slate-400 uppercase tracking-widest italic">New Account</span>
    </div>

    <div class="w-full max-w-[600px] flex flex-col mt-12 mb-12">
        
        <div class="text-center mb-8">
            <div class="inline-block relative mb-4">
                <div class="absolute -inset-1 bg-blue-500 rounded-2xl blur opacity-10"></div>
                <img src="https://siakad.ikmi.ac.id/images/logo-avatar.png" 
                     alt="Logo IKMI" 
                     class="relative w-16 h-16 mx-auto rounded-2xl shadow-xl bg-white p-2">
            </div>
            <div class="flex justify-center mb-3">
                <span class="merdeka-badge text-[9px] font-black uppercase px-3 py-1 rounded-full text-blue-900 shadow-sm">Kampus Merdeka</span>
            </div>
            <h1 class="text-2xl font-extrabold text-slate-800 tracking-tight leading-tight uppercase">
                Registrasi <span class="text-blue-600 italic">IKMI Smart Student</span>
            </h1>
            <p class="text-slate-500 text-[11px] font-bold mt-2 uppercase tracking-tighter opacity-70">Lengkapi data diri akademik anda dengan benar</p>
        </div>

        <?php if ($error_message): ?>
            <div class="bg-rose-100 text-rose-600 p-4 rounded-2xl mb-6 text-xs font-bold flex items-center gap-3 animate-shake">
                <i class="fas fa-circle-exclamation text-lg"></i>
                <span><?php echo htmlspecialchars($error_message); ?></span>
            </div>
        <?php endif; ?>

        <div class="p-2">
            <form action="../process_auth_mhs.php" method="POST" class="space-y-5">
                <input type="hidden" name="register_mhs" value="1">

                <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                    <div class="space-y-1.5">
                        <label class="text-[10px] font-black text-slate-400 uppercase tracking-widest ml-4">ID Mahasiswa (NIM)</label>
                        <div class="relative group">
                            <span class="absolute inset-y-0 left-0 pl-5 flex items-center text-slate-400 group-focus-within:text-blue-600 transition-colors">
                                <i class="fas fa-id-card-clip text-sm"></i>
                            </span>
                            <input type="text" name="nim" required 
                                   class="w-full pl-12 pr-6 py-4 register-input rounded-2xl text-slate-700 font-bold placeholder:font-normal placeholder:text-slate-300" 
                                   placeholder="Nomor Induk">
                        </div>
                    </div>

                    <div class="space-y-1.5">
                        <label class="text-[10px] font-black text-slate-400 uppercase tracking-widest ml-4">Nama Lengkap</label>
                        <div class="relative group">
                            <span class="absolute inset-y-0 left-0 pl-5 flex items-center text-slate-400 group-focus-within:text-blue-600 transition-colors">
                                <i class="fas fa-user-edit text-sm"></i>
                            </span>
                            <input type="text" name="nama" required 
                                   class="w-full pl-12 pr-6 py-4 register-input rounded-2xl text-slate-700 font-bold placeholder:font-normal placeholder:text-slate-300" 
                                   placeholder="Nama Sesuai KTM">
                        </div>
                    </div>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                    <div class="space-y-1.5">
                        <label class="text-[10px] font-black text-slate-400 uppercase tracking-widest ml-4">Program Studi</label>
                        <div class="relative group">
                            <span class="absolute inset-y-0 left-0 pl-5 flex items-center text-slate-400 group-focus-within:text-blue-600 transition-colors">
                                <i class="fas fa-graduation-cap text-sm"></i>
                            </span>
                            <select name="jurusan" required class="w-full pl-12 pr-10 py-4 register-input select-custom rounded-2xl text-slate-700 font-bold cursor-pointer">
                                <option value="" disabled selected>Pilih Prodi</option>
                                <option value="Teknik Informatika">Teknik Informatika (S1)</option>
                                <option value="Sistem Informasi">Sistem Informasi (S1)</option>
                                <option value="Manajemen Informatika">Manajemen Informatika (D3)</option>
                                <option value="RPL">Rekayasa Perangkat Lunak (S1)</option>
                            </select>
                        </div>
                    </div>

                    <div class="space-y-1.5">
                        <label class="text-[10px] font-black text-slate-400 uppercase tracking-widest ml-4">Tipe Kelas</label>
                        <div class="relative group">
                            <span class="absolute inset-y-0 left-0 pl-5 flex items-center text-slate-400 group-focus-within:text-blue-600 transition-colors">
                                <i class="fas fa-school text-sm"></i>
                            </span>
                            <select name="kelas" required class="w-full pl-12 pr-10 py-4 register-input select-custom rounded-2xl text-slate-700 font-bold cursor-pointer">
                                <option value="" disabled selected>Pilih Kelas</option>
                                <option value="Reguler">Reguler (Pagi)</option>
                                <option value="Karyawan A">Karyawan A (Sore)</option>
                                <option value="Karyawan B">Karyawan B (Weekend)</option>
                            </select>
                        </div>
                    </div>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                    <div class="space-y-1.5">
                        <label class="text-[10px] font-black text-slate-400 uppercase tracking-widest ml-4">Kata Sandi</label>
                        <div class="relative group">
                            <span class="absolute inset-y-0 left-0 pl-5 flex items-center text-slate-400 group-focus-within:text-blue-600 transition-colors">
                                <i class="fas fa-lock text-sm"></i>
                            </span>
                            <input type="password" name="password" required 
                                   class="w-full pl-12 pr-6 py-4 register-input rounded-2xl text-slate-700 font-bold placeholder:font-normal placeholder:text-slate-300" 
                                   placeholder="Min. 8 Karakter">
                        </div>
                    </div>

                    <div class="space-y-1.5">
                        <label class="text-[10px] font-black text-slate-400 uppercase tracking-widest ml-4">Ulangi Sandi</label>
                        <div class="relative group">
                            <span class="absolute inset-y-0 left-0 pl-5 flex items-center text-slate-400 group-focus-within:text-blue-600 transition-colors">
                                <i class="fas fa-shield-check text-sm"></i>
                            </span>
                            <input type="password" name="confirm_password" required 
                                   class="w-full pl-12 pr-6 py-4 register-input rounded-2xl text-slate-700 font-bold placeholder:font-normal placeholder:text-slate-300" 
                                   placeholder="Konfirmasi">
                        </div>
                    </div>
                </div>

                <button type="submit" class="w-full bg-ikmi hover:opacity-90 text-white font-black py-5 rounded-[2rem] shadow-xl shadow-blue-500/20 btn-active mt-6 uppercase text-xs tracking-[0.2em] flex items-center justify-center gap-3 transition-all">
                    <span>Konfirmasi Pendaftaran</span>
                    <i class="fas fa-user-plus"></i>
                </button>

                <div class="pt-6 text-center">
                    <p class="text-[10px] font-bold text-slate-400 uppercase tracking-widest">
                        Sudah punya akun? 
                        <a href="mahasiswa_login.php" class="text-blue-600 font-black hover:underline">Masuk Portal</a>
                    </p>
                </div>
            </form>
        </div>

        <div class="mt-12 text-center space-y-4">
            <div class="flex justify-center items-center gap-4 opacity-20">
                <img src="https://upload.wikimedia.org/wikipedia/commons/b/b2/Logo_Kampus_Merdeka_Indonesia_Jaya.png" class="h-5 filter grayscale">
                <div class="w-px h-3 bg-slate-400"></div>
                <img src="https://siakad.ikmi.ac.id/images/logo-avatar.png" class="h-5 filter grayscale">
            </div>
            <p class="text-[9px] font-black text-blue-900/30 uppercase tracking-[0.4em] leading-relaxed">
                © <?php echo date('Y'); ?> STMIK IKMI CIREBON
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