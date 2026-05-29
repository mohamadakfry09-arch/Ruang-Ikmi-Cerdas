<?php
// admin/edit_jadwal.php
session_start();
include '../config/db_koneksi.php';

// 1. Proteksi Halaman
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    header('Location: ../index.php');
    exit();
}

// 2. Ambil data jadwal berdasarkan ID yang dikirim
if (!isset($_GET['id'])) {
    header('Location: dashboard_admin.php');
    exit();
}

$id_jadwal = mysqli_real_escape_string($koneksi, $_GET['id']);
$query_data = mysqli_query($koneksi, "SELECT * FROM jadwal_kuliah WHERE id_jadwal = '$id_jadwal'");
$data = mysqli_fetch_assoc($query_data);

if (!$data) {
    echo "Data tidak ditemukan!";
    exit();
}

// 3. Proses Update Data
if (isset($_POST['update_jadwal'])) {
    $matkul = mysqli_real_escape_string($koneksi, $_POST['mata_kuliah']);
    $kelas = mysqli_real_escape_string($koneksi, $_POST['kelas']);
    $hari = mysqli_real_escape_string($koneksi, $_POST['hari']);
    $jam = mysqli_real_escape_string($koneksi, $_POST['waktu_mulai']);
    $dosen_id = mysqli_real_escape_string($koneksi, $_POST['dosen_id']);

    $query_update = "UPDATE jadwal_kuliah SET 
                     mata_kuliah = '$matkul', 
                     kelas = '$kelas', 
                     hari = '$hari', 
                     waktu_mulai = '$jam',
                     dosen_id = '$dosen_id'
                     WHERE id_jadwal = '$id_jadwal'";

    if (mysqli_query($koneksi, $query_update)) {
        $_SESSION['success'] = "Jadwal berhasil diperbarui!";
        header('Location: dashboard_admin.php');
        exit();
    } else {
        $error = "Gagal memperbarui data.";
    }
}

// Ambil daftar dosen untuk dropdown
$list_dosen = mysqli_query($koneksi, "SELECT id_user, username FROM users WHERE role = 'dosen'");
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Jadwal - Ruang IKMI</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body class="bg-slate-50 flex items-center justify-center min-h-screen p-6">

    <div class="w-full max-w-lg bg-white rounded-[2.5rem] shadow-2xl p-8 border border-slate-100">
        <div class="flex items-center gap-4 mb-8">
            <a href="dashboard_admin.php" class="text-slate-400 hover:text-blue-600 transition-colors">
                <i class="fas fa-arrow-left text-xl"></i>
            </a>
            <h2 class="text-xl font-black text-slate-800 uppercase tracking-tight">Edit Jadwal Kuliah</h2>
        </div>

        <?php if(isset($error)): ?>
            <div class="bg-rose-50 text-rose-600 p-4 rounded-2xl mb-6 font-bold text-xs"><?= $error ?></div>
        <?php endif; ?>

        <form action="" method="POST" class="space-y-5">
            <div>
                <label class="text-[10px] font-black uppercase text-slate-400 ml-1">Mata Kuliah</label>
                <input type="text" name="mata_kuliah" value="<?= $data['mata_kuliah'] ?>" required
                       class="w-full p-4 bg-slate-50 border-none rounded-2xl font-bold text-slate-700 focus:ring-2 focus:ring-blue-500 outline-none">
            </div>

            <div class="grid grid-cols-2 gap-4">
                <div>
                    <label class="text-[10px] font-black uppercase text-slate-400 ml-1">Kelas</label>
                    <input type="text" name="kelas" value="<?= $data['kelas'] ?>" required
                           class="w-full p-4 bg-slate-50 border-none rounded-2xl font-bold text-slate-700 focus:ring-2 focus:ring-blue-500 outline-none">
                </div>
                <div>
                    <label class="text-[10px] font-black uppercase text-slate-400 ml-1">Hari</label>
                    <select name="hari" class="w-full p-4 bg-slate-50 border-none rounded-2xl font-bold text-slate-700 outline-none">
                        <?php 
                        $hari_array = ['Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', 'Sabtu', 'Minggu'];
                        foreach($hari_array as $h) {
                            $selected = ($data['hari'] == $h) ? 'selected' : '';
                            echo "<option value='$h' $selected>$h</option>";
                        }
                        ?>
                    </select>
                </div>
            </div>

            <div>
                <label class="text-[10px] font-black uppercase text-slate-400 ml-1">Dosen Pengampu</label>
                <select name="dosen_id" class="w-full p-4 bg-slate-50 border-none rounded-2xl font-bold text-slate-700 outline-none">
                    <?php while($d = mysqli_fetch_assoc($list_dosen)): ?>
                        <option value="<?= $d['id_user'] ?>" <?= ($data['dosen_id'] == $d['id_user']) ? 'selected' : '' ?>>
                            <?= $d['username'] ?>
                        </option>
                    <?php endwhile; ?>
                </select>
            </div>

            <div>
                <label class="text-[10px] font-black uppercase text-slate-400 ml-1">Waktu Mulai</label>
                <input type="time" name="waktu_mulai" value="<?= $data['waktu_mulai'] ?>" required
                       class="w-full p-4 bg-slate-50 border-none rounded-2xl font-bold text-slate-700 outline-none">
            </div>

            <button type="submit" name="update_jadwal" 
                    class="w-full bg-blue-600 text-white font-black py-5 rounded-3xl shadow-xl shadow-blue-200 mt-4 uppercase text-xs tracking-widest active:scale-95 transition-all">
                Simpan Perubahan
            </button>
        </form>
    </div>

</body>
</html>