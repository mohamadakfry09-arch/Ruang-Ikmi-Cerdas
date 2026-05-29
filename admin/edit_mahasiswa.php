<?php
// admin/edit_mahasiswa.php
session_start();
include '../config/db_koneksi.php';

if (!isset($_SESSION['user_id']) || !in_array($_SESSION['role'], ['admin', 'dosen'])) {
    header('Location: ../index.php');
    exit();
}

$id = (int)$_GET['id'];
$query = mysqli_query($koneksi, "SELECT * FROM mahasiswa WHERE id = $id");
$m = mysqli_fetch_assoc($query);

if (!$m) { header('Location: daftar_mahasiswa.php'); exit(); }

if (isset($_POST['update'])) {
    $nama = mysqli_real_escape_string($koneksi, $_POST['nama']);
    $nim = mysqli_real_escape_string($koneksi, $_POST['nim']);
    $jurusan = mysqli_real_escape_string($koneksi, $_POST['jurusan']);

    $update = mysqli_query($koneksi, "UPDATE mahasiswa SET nama='$nama', nim='$nim', jurusan='$jurusan' WHERE id=$id");
    if ($update) {
        $_SESSION['success'] = "Data berhasil diperbarui!";
        header('Location: daftar_mahasiswa.php');
        exit();
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Mahasiswa - Ruang IKMI</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;600;700;800&display=swap');
        body { font-family: 'Plus Jakarta Sans', sans-serif; background: #f8fafc; }
    </style>
</head>
<body class="p-6">
    <div class="max-w-md mx-auto">
        <header class="flex items-center justify-between mb-8">
            <a href="daftar_mahasiswa.php" class="text-indigo-600 font-bold"><i class="fas fa-chevron-left mr-2"></i> Kembali</a>
            <h2 class="text-xl font-black text-slate-800 uppercase">Edit Profil</h2>
            <div class="w-10"></div>
        </header>

        <form action="" method="POST" class="bg-white p-8 rounded-[2.5rem] shadow-xl border border-slate-100 space-y-5">
            <div>
                <label class="text-[10px] font-black text-slate-400 uppercase tracking-widest ml-1">Nama Mahasiswa</label>
                <input type="text" name="nama" value="<?= htmlspecialchars($m['nama']) ?>" required class="w-full p-4 bg-slate-50 border border-slate-100 rounded-2xl font-bold outline-none focus:border-indigo-600 transition-all">
            </div>
            <div>
                <label class="text-[10px] font-black text-slate-400 uppercase tracking-widest ml-1">Nomor Induk (NIM)</label>
                <input type="text" name="nim" value="<?= htmlspecialchars($m['nim']) ?>" required class="w-full p-4 bg-slate-50 border border-slate-100 rounded-2xl font-bold outline-none focus:border-indigo-600 transition-all">
            </div>
            <div>
                <label class="text-[10px] font-black text-slate-400 uppercase tracking-widest ml-1">Program Studi</label>
                <input type="text" name="jurusan" value="<?= htmlspecialchars($m['jurusan'] ?? '') ?>" class="w-full p-4 bg-slate-50 border border-slate-100 rounded-2xl font-bold outline-none focus:border-indigo-600 transition-all">
            </div>
            <button type="submit" name="update" class="w-full bg-indigo-600 text-white font-black py-5 rounded-2xl shadow-xl shadow-indigo-100 uppercase tracking-widest text-[10px]">Simpan Perubahan</button>
        </form>
    </div>
</body>
</html>