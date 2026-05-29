<?php
session_start();

// 1. PROTEKSI SESI (Wajib Login)
if (!isset($_SESSION['mhs_id'])) {
    header('Location: mahasiswa_login.php');
    exit();
}

// 2. KONEKSI DATABASE
include '../config/db_koneksi.php'; 

// --- 3. AMBIL DATA DINAMIS MAHASISWA ---
$mhs_id = $_SESSION['mhs_id'];
$query_mhs = mysqli_query($koneksi, "SELECT * FROM mahasiswa WHERE id = '$mhs_id'");
$data = mysqli_fetch_assoc($query_mhs);

$mhs_nama = $data['nama']    ?? $_SESSION['mhs_nama'];
$mhs_nim  = $data['nim']     ?? $_SESSION['mhs_nim'];
$kelas    = $data['kelas']   ?? 'Belum Diatur';     
$jurusan  = $data['jurusan'] ?? 'Belum Diatur';

if ($kelas == "") { $kelas = "Belum Diatur"; }
if ($jurusan == "") { $jurusan = "Belum Diatur"; }

// 4. DATA JADWAL (Simulasi)
$jadwal_hari_ini = [
    ['waktu' => '08:00 - 09:30', 'matkul' => 'Basis Data Lanjut', 'dosen' => 'Dr. Budi Santoso', 'ruang' => 'Lab 01'],
    ['waktu' => '10:00 - 11:30', 'matkul' => 'Algoritma Pemrograman', 'dosen' => 'Siti Aminah, M.Kom', 'ruang' => 'R. 302'],
];
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no, viewport-fit=cover">
    <title>Dashboard Mahasiswa - Ruang IKMI Cerdas</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap');
        body { font-family: 'Inter', sans-serif; -webkit-tap-highlight-color: transparent; }
        .tap-scale:active { transform: scale(0.95); transition: 0.1s; }
    </style>
</head>
<body class="bg-slate-50 text-slate-800 pb-24 md:pb-0">

    <nav class="bg-indigo-700 text-white shadow-md sticky top-0 z-50">
        <div class="max-w-7xl mx-auto px-6">
            <div class="flex justify-between h-16 items-center">
                <div class="flex items-center gap-3">
                    <div class="w-10 h-10 bg-white rounded-xl p-1 overflow-hidden">
                        <img src="https://siakad.ikmi.ac.id/images/logo-avatar.png" class="w-full h-full object-contain">
                    </div>
                    <span class="text-lg font-bold">Ruang IKMI<span class="text-indigo-200">_Cerdas</span></span>
                </div>
                <div class="flex items-center gap-4">
                    <div class="text-right hidden sm:block">
                        <p class="text-[10px] text-indigo-200 uppercase font-bold">Mahasiswa</p>
                        <p class="text-sm font-medium"><?= htmlspecialchars($mhs_nama) ?></p>
                    </div>
                    <a href="edit_profil.php" class="w-9 h-9 bg-indigo-600 rounded-full flex items-center justify-center border border-indigo-400 overflow-hidden tap-scale shadow-inner">
                        <?php if(!empty($data['foto'])): ?>
                            <img src="../uploads_profile/<?= $data['foto'] ?>" class="w-full h-full object-cover">
                        <?php else: ?>
                            <span class="font-black"><?= strtoupper(substr($mhs_nama, 0, 1)) ?></span>
                        <?php endif; ?>
                    </a>
                </div>
            </div>
        </div>
    </nav>

    <main class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-6">
        <header class="mb-6">
            <h2 class="text-2xl font-extrabold text-slate-900 leading-tight">Halo, <?= explode(' ', $mhs_nama)[0] ?>! 👋</h2>
            <p class="text-slate-500 text-sm">Cek progres tugas dan nilai akademikmu.</p>
        </header>

        <div class="grid grid-cols-1 lg:grid-cols-12 gap-6">
            <div class="lg:col-span-8 space-y-6">
                
                <section class="bg-white rounded-3xl shadow-sm border border-slate-200 overflow-hidden">
                    <div class="px-6 py-4 border-b border-slate-100 flex justify-between items-center bg-indigo-50/50">
                        <h3 class="font-bold text-slate-800 flex items-center gap-2 text-sm uppercase tracking-widest">
                            <i class="fas fa-clipboard-list text-indigo-600"></i> Tugas & Progres
                        </h3>
                    </div>
                    <div class="p-4 space-y-4">
                        <?php
                        // Query Tugas yang BELUM dikumpulkan atau BELUM Diterima
                        $query_tugas = mysqli_query($koneksi, "
                            SELECT t.*, u.username as nama_dosen, tk.status as status_kumpul, tk.nilai 
                            FROM tugas t 
                            JOIN users u ON t.dosen_id = u.id_user 
                            LEFT JOIN tugas_kumpul tk ON t.id_tugas = tk.id_tugas AND tk.nim = '$mhs_nim'
                            WHERE t.deadline >= NOW() 
                            AND (tk.status IS NULL OR tk.status != 'Diterima')
                            ORDER BY t.created_at DESC
                        ");
                        
                        if(mysqli_num_rows($query_tugas) > 0):
                            while($t = mysqli_fetch_assoc($query_tugas)):
                        ?>
                        <div class="p-5 bg-slate-50 rounded-[2rem] border border-slate-100 relative group transition-all hover:border-indigo-300">
                            <div class="flex justify-between items-start mb-3">
                                <div>
                                    <span class="px-3 py-1 bg-indigo-100 text-indigo-600 rounded-full text-[9px] font-black uppercase"><?= htmlspecialchars($t['mata_kuliah']) ?></span>
                                    <h4 class="text-sm font-black text-slate-800 mt-2"><?= htmlspecialchars($t['judul']) ?></h4>
                                </div>
                                <div class="text-right">
                                    <p class="text-[8px] font-black text-rose-500 uppercase">Deadline</p>
                                    <p class="text-[10px] font-bold text-slate-700"><?= date('d M, H:i', strtotime($t['deadline'])) ?></p>
                                </div>
                            </div>
                            
                            <div class="mt-4">
                                <?php if ($t['status_kumpul'] == 'Pending'): ?>
                                    <div class="flex items-center justify-center gap-2 w-full py-3 bg-amber-100 text-amber-600 border border-amber-200 rounded-xl text-[10px] font-black uppercase">
                                        <i class="fas fa-clock"></i> Menunggu Penilaian Dosen
                                    </div>
                                <?php else: ?>
                                    <a href="upload_tugas.php?id_tugas=<?= $t['id_tugas'] ?>" 
                                       class="w-full py-4 bg-indigo-600 text-white rounded-2xl flex items-center justify-center gap-3 font-extrabold text-xs uppercase shadow-lg tap-scale">
                                        <i class="fas fa-cloud-upload-alt"></i> Unggah Tugas
                                    </a>
                                <?php endif; ?>
                            </div>
                        </div>
                        <?php endwhile; else: ?>
                        <p class="text-center py-10 text-slate-400 text-xs font-bold uppercase tracking-widest">Semua tugas sudah diselesaikan ✨</p>
                        <?php endif; ?>
                    </div>
                </section>

                <?php if($_SESSION['role'] === 'admin'): ?>
                <section class="space-y-4">
                    <h3 class="font-bold text-slate-800 px-2 text-sm uppercase tracking-widest flex items-center gap-2">
                        <i class="fas fa-database text-indigo-600"></i> Rekap Nilai Sistem (Admin)
                    </h3>
                    <div class="bg-white rounded-[2.5rem] shadow-sm border border-slate-100 overflow-hidden">
                        <table class="w-full text-left">
                            <thead class="bg-slate-50 text-[10px] font-black uppercase text-slate-400">
                                <tr>
                                    <th class="p-6">Mahasiswa</th>
                                    <th class="p-6">Mata Kuliah</th>
                                    <th class="p-6 text-center">Akhir</th>
                                    <th class="p-6 text-center">Grade</th>
                                    <th class="p-6">Dosen</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-slate-50">
                                <?php 
                                $query_rekap = mysqli_query($koneksi, "SELECT m.nama, m.nim, m.kelas, n.* FROM nilai n JOIN mahasiswa m ON n.mhs_id = m.id ORDER BY m.kelas ASC, m.nama ASC");
                                while($r = mysqli_fetch_assoc($query_rekap)): 
                                ?>
                                <tr class="hover:bg-slate-50 transition-colors">
                                    <td class="p-6">
                                        <p class="font-bold text-slate-800 text-sm"><?= $r['nama'] ?></p>
                                        <p class="text-[10px] text-slate-400 font-mono"><?= $r['nim'] ?> | <?= $r['kelas'] ?></p>
                                    </td>
                                    <td class="p-6 text-sm font-medium text-slate-600"><?= $r['matkul'] ?></td>
                                    <td class="p-6 text-center font-black text-indigo-600"><?= $r['akhir'] ?></td>
                                    <td class="p-6 text-center"><span class="bg-indigo-50 text-indigo-600 px-3 py-1 rounded-lg font-bold text-xs"><?= $r['grade'] ?></span></td>
                                    <td class="p-6 text-xs text-slate-400"><?= $r['dosen_penginput'] ?></td>
                                </tr>
                                <?php endwhile; ?>
                            </tbody>
                        </table>
                    </div>
                </section>
                <?php endif; ?>
            </div>

            <div class="lg:col-span-4 space-y-6">
                <section class="bg-white rounded-3xl shadow-sm border border-slate-200 p-5">
                    <h3 class="font-bold text-slate-800 mb-4 text-sm uppercase tracking-widest text-center">Akses Menu</h3>
                    <div class="grid grid-cols-3 lg:grid-cols-1 gap-3">
                        <a href="absensi.php" class="flex flex-col lg:flex-row items-center gap-3 p-3 bg-emerald-50 rounded-2xl text-emerald-700 transition font-bold tap-scale group">
                            <span class="w-10 h-10 bg-emerald-600 text-white rounded-xl flex items-center justify-center shadow-lg"><i class="fas fa-user-check"></i></span>
                            <span class="text-[10px] lg:text-sm">Absensi</span>
                        </a>
                        <a href="nilai.php" class="flex flex-col lg:flex-row items-center gap-3 p-3 bg-amber-50 rounded-2xl text-amber-700 transition font-bold tap-scale group">
                            <span class="w-10 h-10 bg-amber-600 text-white rounded-xl flex items-center justify-center shadow-lg"><i class="fas fa-star"></i></span>
                            <span class="text-[10px] lg:text-sm text-center">Nilai</span>
                        </a>
                        <a href="diskusi.php" class="flex flex-col lg:flex-row items-center gap-3 p-3 bg-purple-50 rounded-2xl text-purple-700 transition font-bold tap-scale group">
                            <span class="w-10 h-10 bg-purple-600 text-white rounded-xl flex items-center justify-center shadow-lg"><i class="fas fa-comments"></i></span>
                            <span class="text-[10px] lg:text-sm text-center">Diskusi</span>
                        </a>
                    </div>
                </section>
            </div>
        </div>
    </main>

    <nav class="md:hidden fixed bottom-0 left-0 right-0 bg-white/90 backdrop-blur-md border-t border-slate-100 z-50">
        <div class="flex justify-around items-center h-16">
            <a href="dashboard_mhs.php" class="flex flex-col items-center gap-1 text-indigo-600 tap-scale">
                <i class="fas fa-home text-lg"></i><span class="text-[9px] font-bold uppercase">Beranda</span>
            </a>
            <a href="nilai.php" class="flex flex-col items-center gap-1 text-slate-400 tap-scale">
                <i class="fas fa-poll text-lg"></i><span class="text-[9px] font-bold uppercase">Nilai</span>
            </a>
            <a href="../process_auth_mhs.php?logout_mhs=1" class="flex flex-col items-center gap-1 text-rose-500 tap-scale">
                <i class="fas fa-sign-out-alt text-lg"></i><span class="text-[9px] font-bold uppercase">Keluar</span>
            </a>
        </div>
    </nav>

</body>
</html>