<?php
session_start();
include '../config/db_koneksi.php';
// Proteksi Login Mahasiswa
if (!isset($_SESSION['mhs_id'])) { header('Location: mahasiswa_login.php'); exit(); }

$query_mk = mysqli_query($koneksi, "SELECT mk.*, u.username as nama_dosen FROM mata_kuliah mk JOIN users u ON mk.id_dosen = u.id_user");
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Mata Kuliah - IKMI Cerdas</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body class="bg-slate-50">
    <div class="p-6 max-w-7xl mx-auto">
        <h2 class="text-2xl font-black text-slate-800 mb-6 uppercase tracking-tight">Daftar Mata Kuliah</h2>
        
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
            <?php while($mk = mysqli_fetch_assoc($query_mk)): ?>
            <div class="bg-white rounded-[2rem] shadow-xl shadow-slate-200/50 border border-slate-100 overflow-hidden transition-transform hover:scale-[1.02]">
                <div class="p-6 bg-indigo-600 text-white">
                    <div class="flex justify-between items-start">
                        <span class="text-[10px] font-black bg-white/20 px-3 py-1 rounded-full uppercase"><?= $mk['kode_mk'] ?></span>
                        <i class="fas fa-book-open opacity-50"></i>
                    </div>
                    <h3 class="text-xl font-bold mt-4 leading-tight"><?= $mk['nama_mk'] ?></h3>
                    <p class="text-xs text-indigo-100 mt-2 italic"><?= $mk['nama_dosen'] ?></p>
                </div>
                <div class="p-6 flex justify-between items-center">
                    <div class="text-[10px] font-bold text-slate-400 uppercase">
                        <i class="fas fa-users mr-1"></i> 29 Mhs • 16 Pertemuan
                    </div>
                    <a href="detail_kuliah.php?id=<?= $mk['id_mk'] ?>" class="bg-indigo-600 text-white px-6 py-2 rounded-xl text-[10px] font-black uppercase tracking-widest shadow-lg shadow-indigo-100">Masuk</a>
                </div>
            </div>
            <?php endwhile; ?>
        </div>
    </div>
</body>
</html>