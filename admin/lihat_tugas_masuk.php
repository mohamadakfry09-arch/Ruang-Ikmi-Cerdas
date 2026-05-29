<?php
session_start();
include '../config/db_koneksi.php';

// 1. PROTEKSI HALAMAN
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'dosen') {
    header('Location: ../index.php');
    exit();
}

// 2. LOGIKA FITUR HAPUS TUGAS MAHASISWA
if (isset($_GET['aksi']) && $_GET['aksi'] == 'hapus' && isset($_GET['id'])) {
    $id_kumpul = mysqli_real_escape_string($koneksi, $_GET['id']);
    $query_file = mysqli_query($koneksi, "SELECT file_tugas FROM tugas_kumpul WHERE id_kumpul = '$id_kumpul'");
    $data_file = mysqli_fetch_assoc($query_file);
    
    if ($data_file) {
        $path = "../assets/uploads_tugas/" . $data_file['file_tugas'];
        if (file_exists($path)) { unlink($path); }
        $delete = mysqli_query($koneksi, "DELETE FROM tugas_kumpul WHERE id_kumpul = '$id_kumpul'");
        if ($delete) { echo "<script>alert('Tugas berhasil dihapus!'); window.location='lihat_tugas_masuk.php';</script>"; }
    }
}

// 3. LOGIKA FITUR REVISI
if (isset($_GET['aksi']) && $_GET['aksi'] == 'revisi' && isset($_GET['id'])) {
    $id = mysqli_real_escape_string($koneksi, $_GET['id']);
    mysqli_query($koneksi, "UPDATE tugas_kumpul SET status = 'Pending', nilai = NULL WHERE id_kumpul = '$id'");
    echo "<script>alert('Status tugas dikembalikan ke Pending!'); window.location='lihat_tugas_masuk.php';</script>";
}

// 4. LOGIKA INPUT NILAI
if (isset($_POST['submit_nilai'])) {
    $id_kumpul = mysqli_real_escape_string($koneksi, $_POST['id_kumpul']);
    $nilai = mysqli_real_escape_string($koneksi, $_POST['nilai']);
    $query_nilai = "UPDATE tugas_kumpul SET nilai = '$nilai', status = 'Diterima' WHERE id_kumpul = '$id_kumpul'";
    if (mysqli_query($koneksi, $query_nilai)) {
        echo "<script>alert('Nilai berhasil disimpan!'); window.location='lihat_tugas_masuk.php';</script>";
    }
}

// 5. AMBIL DATA TUGAS
$query = "SELECT tk.*, m.nama, m.nim, t.judul as judul_tugas 
          FROM tugas_kumpul tk 
          JOIN mahasiswa m ON tk.nim = m.nim 
          JOIN tugas t ON tk.id_tugas = t.id_tugas
          ORDER BY tk.status ASC, tk.tgl_kumpul DESC";
$result = mysqli_query($koneksi, $query);
$total_tugas = mysqli_num_rows($result);
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no, viewport-fit=cover">
    <title>Review Tugas - Ruang IKMI</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap');
        body { font-family: 'Plus Jakarta Sans', sans-serif; background-color: #f8fafc; }
        .glass-nav { background: rgba(255, 255, 255, 0.8); backdrop-filter: blur(12px); -webkit-backdrop-filter: blur(12px); }
        .tap-scale:active { transform: scale(0.96); transition: 0.1s; }
        .card-custom { transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1); }
        .card-custom:hover { transform: translateY(-5px); box-shadow: 0 20px 25px -5px rgb(0 0 0 / 0.1), 0 8px 10px -6px rgb(0 0 0 / 0.1); }
    </style>
</head>
<body class="pb-28">

    <nav class="glass-nav sticky top-0 z-50 border-b border-slate-200/60 px-6 py-4">
        <div class="max-w-7xl mx-auto flex items-center justify-between">
            <div class="flex items-center gap-4">
                <a href="dashboard_dosen.php" class="w-10 h-10 bg-slate-100 rounded-xl flex items-center justify-center text-slate-500 tap-scale">
                    <i class="fas fa-chevron-left"></i>
                </a>
                <div>
                    <h1 class="text-lg font-extrabold text-slate-800 leading-none">Review Tugas</h1>
                    <p class="text-[10px] font-bold text-indigo-500 uppercase tracking-widest mt-1"><?= $total_tugas ?> File Masuk</p>
                </div>
            </div>
            <div class="w-10 h-10 bg-white rounded-xl p-1 shadow-sm border border-slate-200 overflow-hidden">
                <img src="https://siakad.ikmi.ac.id/images/logo-avatar.png" class="w-full h-full object-contain">
            </div>
        </div>
    </nav>

    <main class="max-w-7xl mx-auto p-6">
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
            <?php if ($total_tugas > 0): ?>
                <?php while($data = mysqli_fetch_assoc($result)): 
                    $is_done = ($data['nilai'] !== NULL);
                ?>
                <div class="card-custom bg-white rounded-[2.5rem] border border-slate-100 p-6 flex flex-col relative overflow-hidden">
                    
                    <div class="absolute top-6 right-6">
                        <a href="?aksi=hapus&id=<?= $data['id_kumpul'] ?>" 
                           onclick="return confirm('Hapus permanen tugas ini?')"
                           class="w-8 h-8 bg-rose-50 text-rose-500 rounded-lg flex items-center justify-center tap-scale">
                            <i class="fas fa-trash-alt text-xs"></i>
                        </a>
                    </div>

                    <div class="flex items-center gap-4 mb-6">
                        <div class="w-14 h-14 bg-gradient-to-tr from-indigo-600 to-indigo-400 text-white rounded-2xl flex items-center justify-center font-bold text-xl shadow-lg shadow-indigo-100">
                            <?= strtoupper(substr($data['nama'], 0, 1)) ?>
                        </div>
                        <div class="min-w-0">
                            <h3 class="font-bold text-slate-800 truncate text-sm"><?= htmlspecialchars($data['nama']) ?></h3>
                            <p class="text-[10px] font-black text-slate-400 uppercase tracking-tighter"><?= $data['nim'] ?></p>
                        </div>
                    </div>

                    <div class="bg-slate-50/80 rounded-3xl p-5 border border-slate-100 mb-6">
                        <span class="text-[9px] font-black text-slate-400 uppercase tracking-widest block mb-1">Judul Tugas</span>
                        <p class="text-xs font-bold text-slate-700 leading-relaxed mb-4"><?= htmlspecialchars($data['judul_tugas']) ?></p>
                        <div class="flex items-center justify-between">
                            <span class="text-[10px] font-bold text-slate-400">
                                <i class="far fa-clock mr-1"></i> <?= date('d M, H:i', strtotime($data['tgl_kumpul'])) ?>
                            </span>
                            <span class="px-3 py-1 rounded-full text-[8px] font-black uppercase tracking-tighter <?= $is_done ? 'bg-emerald-100 text-emerald-600' : 'bg-amber-100 text-amber-600' ?>">
                                <?= $is_done ? 'Selesai' : 'Menunggu' ?>
                            </span>
                        </div>
                    </div>

                    <div class="grid grid-cols-2 gap-3 mb-6">
                        <a href="../assets/uploads_tugas/<?= $data['file_tugas'] ?>" target="_blank" 
                           class="bg-indigo-50 text-indigo-600 py-3 rounded-2xl text-[10px] font-black uppercase flex items-center justify-center gap-2 tap-scale">
                            <i class="fas fa-file-alt"></i> Berkas
                        </a>
                        <a href="?aksi=revisi&id=<?= $data['id_kumpul'] ?>" 
                           onclick="return confirm('Minta revisi?')"
                           class="bg-orange-50 text-orange-600 py-3 rounded-2xl text-[10px] font-black uppercase flex items-center justify-center gap-2 tap-scale">
                            <i class="fas fa-undo"></i> Revisi
                        </a>
                    </div>

                    <div class="mt-auto pt-5 border-t border-dashed border-slate-200">
                        <?php if (!$is_done): ?>
                            <form action="" method="POST" class="flex gap-2">
                                <input type="hidden" name="id_kumpul" value="<?= $data['id_kumpul'] ?>">
                                <input type="number" name="nilai" placeholder="Nilai" required min="0" max="100"
                                       class="w-20 px-3 py-3 bg-slate-50 border border-slate-200 rounded-xl text-xs outline-none font-bold text-center">
                                <button type="submit" name="submit_nilai" 
                                        class="flex-1 py-3 bg-indigo-600 text-white rounded-xl text-[10px] font-black uppercase tap-scale">
                                    Simpan
                                </button>
                            </form>
                        <?php else: ?>
                            <div class="flex justify-between items-center bg-emerald-50 p-4 rounded-2xl border border-emerald-100">
                                <p class="text-[10px] font-bold text-emerald-800">Skor Akhir</p>
                                <span class="text-xl font-black text-emerald-600"><?= $data['nilai'] ?></span>
                            </div>
                        <?php endif; ?>
                    </div>
                </div>
                <?php endwhile; ?>
            <?php else: ?>
                <div class="col-span-full py-20 flex flex-col items-center">
                    <i class="fas fa-inbox text-5xl text-slate-200 mb-4"></i>
                    <h3 class="text-slate-400 font-black uppercase text-xs tracking-[0.4em]">Belum ada tugas</h3>
                </div>
            <?php endif; ?>
        </div>
    </main>

    <nav class="md:hidden fixed bottom-0 left-0 right-0 glass-nav border-t border-slate-100 z-50">
        <div class="flex justify-around items-center h-20 px-6">
            <a href="dashboard_dosen.php" class="flex flex-col items-center text-slate-400 tap-scale">
                <i class="fas fa-th-large text-xl"></i>
                <span class="text-[8px] font-black uppercase mt-1">Beranda</span>
            </a>
            <div class="relative -mt-12">
                <a href="tugas_baru.php" class="w-14 h-14 bg-indigo-600 rounded-2xl flex items-center justify-center shadow-xl shadow-indigo-300 border-4 border-white tap-scale">
                    <i class="fas fa-plus text-white text-lg"></i>
                </a>
            </div>
            <a href="lihat_tugas_masuk.php" class="flex flex-col items-center text-indigo-600 tap-scale">
                <i class="fas fa-check-double text-xl"></i>
                <span class="text-[8px] font-black uppercase mt-1">Review</span>
            </a>
        </div>
    </nav>
</body>
</html>