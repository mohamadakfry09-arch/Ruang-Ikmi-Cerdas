<?php
session_start();

// 1. Proteksi Halaman: Cek status login
if (!isset($_SESSION['user_id'])) {
    header('Location: ../index.php');
    exit();
}

// 2. Proteksi Halaman: Pastikan hanya admin yang bisa mengakses
if ($_SESSION['role'] !== 'admin') {
    $_SESSION['error'] = "Anda tidak diizinkan mengakses halaman Kelola Pengguna.";
    header('Location: dashboard_dosen.php'); 
    exit();
}

include '../config/db_koneksi.php';

// Ambil pesan notifikasi dari session
$success_message = isset($_SESSION['success']) ? $_SESSION['success'] : null;
$error_message = isset($_SESSION['error']) ? $_SESSION['error'] : null;
unset($_SESSION['success'], $_SESSION['error']);
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kelola Pengguna - Ruang IKMI Cerdas</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;600;700;800&display=swap');
        body { font-family: 'Plus Jakarta Sans', sans-serif; }
        .sidebar { width: 16rem; }
        .main-content { margin-left: 16rem; }
        .tap-scale { transition: transform 0.1s ease; }
        .tap-scale:active { transform: scale(0.95); }
    </style>
</head>
<body class="bg-gray-50">

    <div class="bg-white shadow-sm p-4 flex justify-between items-center fixed w-full z-10 border-b">
        <h1 class="text-xl font-bold text-indigo-700 flex items-center gap-2">
            <i class="fas fa-user-shield"></i> Admin Dashboard
        </h1>
        <div class="flex items-center gap-4">
            <span class="text-sm text-gray-500 italic hidden sm:block">Login as: <?php echo $_SESSION['username']; ?></span>
            <a href="../auth.php?logout=true" class="text-red-500 hover:text-red-700 font-bold text-sm bg-red-50 px-4 py-2 rounded-lg transition tap-scale">
                <i class="fas fa-sign-out-alt"></i> Logout
            </a>
        </div>
    </div>

    <div class="sidebar bg-slate-900 text-white fixed h-full pt-20 border-r border-slate-800">
        <div class="p-6">
            <p class="mb-6 text-[10px] font-black uppercase tracking-[0.2em] text-slate-500">Menu Navigasi</p>
            <ul class="space-y-2">
                <li>
                    <a href="dashboard_admin.php" class="flex items-center gap-3 p-3 rounded-xl hover:bg-slate-800 transition text-sm">
                        <i class="fas fa-th-large w-5"></i> Dashboard
                    </a>
                </li>
                <li>
                    <a href="tugas_baru.php" class="flex items-center gap-3 p-3 rounded-xl hover:bg-slate-800 transition text-sm">
                        <i class="fas fa-tasks w-5"></i> Buat Tugas Baru
                    </a>
                </li>
                <li>
                    <a href="tambah_mahasiswa.php" class="flex items-center gap-3 p-3 rounded-xl hover:bg-slate-800 transition text-sm">
                        <i class="fas fa-user-plus w-5"></i> Tambah Mahasiswa
                    </a>
                </li>
                <li>
                    <a href="lihat_absen.php" class="flex items-center gap-3 p-3 rounded-xl hover:bg-slate-800 transition text-sm">
                        <i class="fas fa-clipboard-list w-5"></i> Lihat Absen
                    </a>
                </li>
                <li>
                    <a href="kelola_pengguna.php" class="flex items-center gap-3 p-3 rounded-xl bg-indigo-600 text-white font-bold shadow-lg shadow-indigo-900/20 text-sm">
                        <i class="fas fa-users-cog w-5"></i> Kelola Pengguna
                    </a>
                </li>
            </ul>
        </div>
    </div>

    <div class="main-content pt-24 p-8">
        
        <div class="max-w-5xl mx-auto">
            <h2 class="text-2xl font-black text-slate-800 mb-2">Manajemen Akun</h2>
            <p class="text-slate-500 text-sm mb-8">Tambahkan atau kelola hak akses Dosen dan Admin sistem.</p>
            
            <?php if ($success_message): ?>
                <div class="bg-emerald-50 border border-emerald-200 text-emerald-700 px-4 py-3 rounded-xl mb-6 flex items-center gap-3 shadow-sm">
                    <i class="fas fa-check-circle"></i>
                    <span class="text-sm font-bold"><?php echo htmlspecialchars($success_message); ?></span>
                </div>
            <?php endif; ?>

            <?php if ($error_message): ?>
                <div class="bg-rose-50 border border-rose-200 text-rose-700 px-4 py-3 rounded-xl mb-6 flex items-center gap-3 shadow-sm">
                    <i class="fas fa-exclamation-triangle"></i>
                    <span class="text-sm font-bold"><?php echo htmlspecialchars($error_message); ?></span>
                </div>
            <?php endif; ?>
            
            <div class="bg-white p-8 rounded-3xl shadow-sm border border-slate-100 max-w-xl mb-12">
                <h3 class="text-lg font-bold text-slate-800 mb-6 flex items-center gap-2">
                    <i class="fas fa-plus-circle text-indigo-500"></i> Registrasi Baru
                </h3>
                <form action="process.php" method="POST" class="space-y-5">
                    <input type="hidden" name="action" value="tambah_pengguna">
                    
                    <div>
                        <label class="block text-slate-600 text-xs font-black uppercase tracking-widest mb-2">Username</label>
                        <input class="w-full bg-slate-50 border border-slate-200 rounded-xl py-3 px-4 text-slate-700 font-bold focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:bg-white transition" 
                               name="username" type="text" placeholder="Masukkan username" required>
                    </div>

                    <div>
                        <label class="block text-slate-600 text-xs font-black uppercase tracking-widest mb-2">Password</label>
                        <input class="w-full bg-slate-50 border border-slate-200 rounded-xl py-3 px-4 text-slate-700 font-bold focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:bg-white transition" 
                               name="password" type="password" placeholder="Minimal 8 karakter" required>
                    </div>

                    <div>
                        <label class="block text-slate-600 text-xs font-black uppercase tracking-widest mb-2">Hak Akses (Role)</label>
                        <select class="w-full bg-slate-50 border border-slate-200 rounded-xl py-3 px-4 text-slate-700 font-bold focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:bg-white transition" 
                                name="role" required>
                            <option value="">-- Pilih Role --</option>
                            <option value="dosen">Dosen</option>
                            <option value="admin">Administrator</option>
                        </select>
                    </div>

                    <div class="pt-2">
                        <button class="w-full bg-indigo-600 hover:bg-indigo-700 text-white font-black py-4 rounded-xl shadow-lg shadow-indigo-200 transition duration-150 uppercase tracking-widest text-xs" 
                                type="submit">
                            Daftarkan Pengguna
                        </button>
                    </div>
                </form>
            </div>

            <h3 class="text-xl font-bold text-slate-800 mb-6 flex items-center gap-2">
                <i class="fas fa-list-ul text-indigo-500"></i> Daftar Pengguna Aktif
            </h3>
            <div class="bg-white rounded-3xl shadow-sm border border-slate-100 overflow-hidden">
                <?php 
                // --- LOGIKA PENDETEKSI KOLOM OTOMATIS ---
                // Mengambil nama kolom pertama dari tabel users secara dinamis (biasanya ID)
                $res_cols = mysqli_query($koneksi, "SHOW COLUMNS FROM users");
                $first_col = mysqli_fetch_assoc($res_cols)['Field']; // Ini akan berisi 'id' atau 'user_id' dll
                
                $query_list = "SELECT * FROM users ORDER BY role ASC, username ASC";
                $result_list = mysqli_query($koneksi, $query_list);

                if (!$result_list) {
                    echo "<div class='p-6 text-red-500 font-bold'>Error Query: " . mysqli_error($koneksi) . "</div>";
                } else {
                ?>
                <table class="min-w-full divide-y divide-slate-100">
                    <thead class="bg-slate-50">
                        <tr>
                            <th class="px-6 py-4 text-left text-[10px] font-black text-slate-400 uppercase tracking-[0.2em]">ID</th>
                            <th class="px-6 py-4 text-left text-[10px] font-black text-slate-400 uppercase tracking-[0.2em]">Username</th>
                            <th class="px-6 py-4 text-left text-[10px] font-black text-slate-400 uppercase tracking-[0.2em]">Role</th>
                            <th class="px-6 py-4 text-center text-[10px] font-black text-slate-400 uppercase tracking-[0.2em]">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-50">
                        <?php while($user = mysqli_fetch_assoc($result_list)): 
                            // Gunakan nama kolom yang terdeteksi secara otomatis
                            $current_id = $user[$first_col]; 
                        ?>
                        <tr class="hover:bg-slate-50 transition">
                            <td class="px-6 py-4 whitespace-nowrap text-sm font-bold text-slate-400">#<?php echo $current_id; ?></td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm font-extrabold text-slate-700">
                                <?php echo htmlspecialchars($user['username']); ?>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                <span class="px-3 py-1 rounded-full text-[10px] font-black uppercase tracking-wider <?php echo ($user['role'] == 'admin' ? 'bg-red-50 text-red-600 border border-red-100' : 'bg-indigo-50 text-indigo-600 border border-indigo-100'); ?>">
                                    <?php echo $user['role']; ?>
                                </span>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-center text-sm font-medium">
                                <div class="flex justify-center gap-3">
                                    <a href="edit_pengguna.php?id=<?php echo $current_id; ?>" class="text-indigo-600 hover:bg-indigo-50 px-3 py-1.5 rounded-lg transition border border-transparent hover:border-indigo-100">
                                        <i class="fas fa-edit"></i> Edit
                                    </a>
                                    <a href="process.php?action=hapus_pengguna&id=<?php echo $current_id; ?>" 
                                       onclick="return confirm('Peringatan! Akun ini akan dihapus permanen. Lanjutkan?')" 
                                       class="text-rose-600 hover:bg-rose-50 px-3 py-1.5 rounded-lg transition border border-transparent hover:border-rose-100">
                                        <i class="fas fa-trash-alt"></i> Hapus
                                    </a>
                                </div>
                            </td>
                        </tr>
                        <?php endwhile; ?>
                    </tbody>
                </table>
                <?php } ?>
            </div>
            
            <p class="mt-12 text-center text-[10px] font-bold text-slate-300 uppercase tracking-[0.4em]">IKMI Smart Infrastructure &copy; <?php echo date('Y'); ?></p>
        </div>
    </div>

</body>
</html>