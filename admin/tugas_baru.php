<?php
session_start();
include '../config/db_koneksi.php';

// 1. PROTEKSI HALAMAN
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'dosen') { 
    header('Location: ../index.php'); 
    exit(); 
}

$dosen_id = $_SESSION['user_id'];
$query_mk = mysqli_query($koneksi, "SELECT DISTINCT mata_kuliah FROM jadwal_kuliah WHERE dosen_id = '$dosen_id'");

$error = null;
if (isset($_POST['tambah_tugas'])) {
    $matkul = mysqli_real_escape_string($koneksi, $_POST['matkul']);
    $judul = mysqli_real_escape_string($koneksi, $_POST['judul']);
    $deskripsi = mysqli_real_escape_string($koneksi, $_POST['deskripsi']);
    $deadline = $_POST['deadline'];
    $file_materi = "";

    // FITUR TAMBAHAN: Upload Lampiran Materi dari Dosen
    if (!empty($_FILES['file_lampiran']['name'])) {
        $target_dir = "../uploads_tugas/materi/";
        if (!is_dir($target_dir)) mkdir($target_dir, 0777, true);
        
        $file_ext = strtolower(pathinfo($_FILES["file_lampiran"]["name"], PATHINFO_EXTENSION));
        $file_materi = "MATERI_" . time() . "_" . rand(100,999) . "." . $file_ext;
        move_uploaded_file($_FILES["file_lampiran"]["tmp_name"], $target_dir . $file_materi);
    }

    if(empty($matkul) || empty($judul) || empty($deadline)) {
        $error = "Mata kuliah, Judul, dan Deadline wajib diisi!";
    } else {
        // Kolom 'file_materi' harus ada di tabel 'tugas' Anda
        $query = "INSERT INTO tugas (judul, deskripsi, deadline, mata_kuliah, dosen_id, file_materi, created_at) 
                  VALUES ('$judul', '$deskripsi', '$deadline', '$matkul', '$dosen_id', '$file_materi', NOW())";
        
        if(mysqli_query($koneksi, $query)) {
            $_SESSION['success'] = "Tugas berhasil dipublikasikan! Mahasiswa dapat langsung mengumpulkan sekarang.";
            header('Location: dashboard_dosen.php');
            exit();
        } else {
            $error = "Gagal menyimpan data: " . mysqli_error($koneksi);
        }
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no, viewport-fit=cover">
    <title>IKMI Smart Campus - Publikasi Tugas</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap');
        :root { --ikmi-blue: #003366; --ikmi-gold: #FFCC00; }
        body { font-family: 'Plus Jakarta Sans', sans-serif; background-color: #F8F9FA; color: #1c1c1e; }
        .ikmi-card { background: #ffffff; border-radius: 28px; box-shadow: 0 15px 35px rgba(0, 51, 102, 0.05); }
        .input-academic { background: #F8F9FA; border: 2px solid #E9ECEF; transition: all 0.3s ease; }
        .input-academic:focus-within { background: #ffffff; border-color: var(--ikmi-blue); box-shadow: 0 0 0 4px rgba(0, 51, 102, 0.1); }
        .btn-ikmi { background: linear-gradient(135deg, var(--ikmi-blue) 0%, #004080 100%); transition: all 0.3s ease; }
        .btn-ikmi:active { transform: scale(0.96); }
    </style>
</head>
<body class="min-h-screen">

    <header class="bg-white/80 backdrop-blur-md sticky top-0 z-50 px-6 py-4 border-b border-slate-100">
        <div class="max-w-5xl mx-auto flex items-center justify-between">
            <div class="flex items-center gap-3">
                <img src="https://siakad.ikmi.ac.id/images/logo-avatar.png" class="w-10 h-10 object-contain">
                <div>
                    <h1 class="font-extrabold text-slate-900 text-lg leading-none">STMIK IKMI</h1>
                    <p class="text-[10px] font-bold text-blue-800 uppercase tracking-widest mt-1">TUGAS MAHASISWA</p>
                </div>
            </div>
            <a href="dashboard_dosen.php" class="w-10 h-10 rounded-full bg-slate-100 flex items-center justify-center text-slate-500">
                <i class="fas fa-times"></i>
            </a>
        </div>
    </header>

    <main class="max-w-2xl mx-auto p-4 md:p-12 pb-32">
        <div class="mb-8 text-center">
            <h2 class="text-3xl font-extrabold text-slate-900 tracking-tight">Kirim Penugasan</h2>
            <p class="text-slate-500 text-sm mt-2">Mahasiswa dapat langsung mengirimkan jawaban setelah tugas ini terbit.</p>
        </div>

        <div class="ikmi-card overflow-hidden border border-slate-100">
            <div class="flex h-2 w-full">
                <div class="bg-[#003366] w-3/4"></div>
                <div class="bg-[#FFCC00] w-1/4"></div>
            </div>
            
            <form action="" method="POST" enctype="multipart/form-data" class="p-6 md:p-10 space-y-6">
                <?php if($error): ?>
                    <div class="p-4 bg-rose-50 text-rose-600 rounded-2xl flex items-center gap-3 text-sm font-bold border border-rose-100 animate-pulse">
                        <i class="fas fa-circle-exclamation text-lg"></i> <?= htmlspecialchars($error) ?>
                    </div>
                <?php endif; ?>

                <div class="space-y-2">
                    <label class="text-[11px] font-black uppercase tracking-[0.15em] text-slate-400 ml-1">Mata Kuliah</label>
                    <div class="input-academic rounded-2xl relative">
                        <span class="absolute left-5 top-1/2 -translate-y-1/2 text-[#003366]"><i class="fas fa-graduation-cap"></i></span>
                        <select name="matkul" required class="w-full pl-12 pr-10 py-4 bg-transparent focus:outline-none font-bold text-slate-700 appearance-none text-sm">
                            <option value="" disabled selected>Pilih Mata Kuliah</option>
                            <?php while($mk = mysqli_fetch_assoc($query_mk)): ?>
                                <option value="<?= $mk['mata_kuliah'] ?>"><?= $mk['mata_kuliah'] ?></option>
                            <?php endwhile; ?>
                        </select>
                    </div>
                </div>

                <div class="space-y-2">
                    <label class="text-[11px] font-black uppercase tracking-[0.15em] text-slate-400 ml-1">Judul Penugasan</label>
                    <div class="input-academic rounded-2xl relative">
                        <span class="absolute left-5 top-1/2 -translate-y-1/2 text-[#003366]"><i class="fas fa-file-signature"></i></span>
                        <input type="text" name="judul" placeholder="Contoh: Tugas Mandiri Pertemuan 1" required class="w-full pl-12 pr-5 py-4 bg-transparent focus:outline-none font-bold text-slate-700 text-sm">
                    </div>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div class="space-y-2">
                        <label class="text-[11px] font-black uppercase tracking-[0.15em] text-slate-400 ml-1">Batas Akhir (Deadline)</label>
                        <div class="input-academic rounded-2xl relative">
                            <span class="absolute left-5 top-1/2 -translate-y-1/2 text-rose-600"><i class="fas fa-clock"></i></span>
                            <input type="datetime-local" name="deadline" required class="w-full pl-12 pr-5 py-4 bg-transparent focus:outline-none font-bold text-slate-700 text-sm">
                        </div>
                    </div>

                    <div class="space-y-2">
                        <label class="text-[11px] font-black uppercase tracking-[0.15em] text-slate-400 ml-1">Lampiran (Opsional)</label>
                        <div class="input-academic rounded-2xl relative flex items-center">
                            <input type="file" name="file_lampiran" class="w-full px-4 py-3.5 text-[10px] text-slate-500 file:mr-4 file:py-1 file:px-3 file:rounded-full file:border-0 file:text-[10px] file:font-bold file:bg-blue-50 file:text-blue-700">
                        </div>
                    </div>
                </div>

                <div class="space-y-2">
                    <label class="text-[11px] font-black uppercase tracking-[0.15em] text-slate-400 ml-1">Instruksi Lengkap</label>
                    <div class="input-academic rounded-[24px] p-2">
                        <textarea name="deskripsi" rows="5" placeholder="Tulis instruksi di sini agar mahasiswa bisa langsung mengerjakan hari ini..." class="w-full p-4 bg-transparent focus:outline-none font-medium text-slate-600 text-sm leading-relaxed"></textarea>
                    </div>
                </div>

                <button type="submit" name="tambah_tugas" class="w-full btn-ikmi py-5 text-white font-extrabold rounded-2xl uppercase tracking-[0.2em] text-[11px] flex items-center justify-center gap-3 shadow-xl shadow-blue-900/20 active:scale-95">
                    <span>Terbitkan & Aktifkan Pengumpulan</span>
                    <i class="fas fa-paper-plane text-ikmi-gold"></i>
                </button>
            </form>
        </div>
    </main>

    <div class="fixed bottom-6 left-1/2 -translate-x-1/2 w-[92%] max-w-md bg-white/90 backdrop-blur-lg h-20 rounded-[35px] flex justify-around items-center px-6 shadow-2xl z-50 md:hidden border border-slate-100">
        <a href="dashboard_dosen.php" class="text-slate-400"><i class="fas fa-home-alt text-xl"></i></a>
        <a href="buat_absen.php" class="text-slate-400"><i class="fas fa-calendar-check text-xl"></i></a>
        <div class="relative -top-10">
            <div class="w-16 h-16 bg-[#003366] rounded-full flex items-center justify-center text-white shadow-2xl border-[6px] border-[#F8F9FA]"><i class="fas fa-plus text-2xl"></i></div>
        </div>
        <a href="lihat_tugas_masuk.php" class="text-slate-400"><i class="fas fa-inbox-in text-xl"></i></a>
        <a href="../auth.php?logout=true" class="text-rose-400"><i class="fas fa-power-off text-xl"></i></a>
    </div>
</body>
</html>