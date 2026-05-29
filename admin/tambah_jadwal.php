<?php
// admin/tambah_jadwal.php
session_start();
include '../config/db_koneksi.php';

// 1. Proteksi Admin
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    header('Location: ../index.php'); 
    exit();
}

// 2. Proses Simpan Jadwal
if (isset($_POST['simpan_jadwal'])) {
    // Escaping data untuk keamanan
    $hari    = mysqli_real_escape_string($koneksi, $_POST['hari']);
    $mulai   = mysqli_real_escape_string($koneksi, $_POST['jam_mulai']);
    $selesai = mysqli_real_escape_string($koneksi, $_POST['jam_selesai']);
    $matkul  = mysqli_real_escape_string($koneksi, $_POST['mata_kuliah']);
    $id_dosen= mysqli_real_escape_string($koneksi, $_POST['id_dosen']);
    $ruangan = mysqli_real_escape_string($koneksi, $_POST['ruangan']);
    $kelas   = mysqli_real_escape_string($koneksi, $_POST['kelas']);

    $query = "INSERT INTO jadwal_kuliah (hari, waktu_mulai, waktu_selesai, mata_kuliah, dosen_id, ruangan, kelas) 
              VALUES ('$hari', '$mulai', '$selesai', '$matkul', '$id_dosen', '$ruangan', '$kelas')";
    
    if (mysqli_query($koneksi, $query)) {
        $_SESSION['success'] = "Jadwal Kuliah $matkul ($kelas) berhasil diterbitkan!";
        header("Location: dashboard_admin.php");
        exit();
    }
}

// 3. Ambil Data Dosen untuk Dropdown
$dosen_list = mysqli_query($koneksi, "SELECT id_user, username FROM users WHERE role='dosen' ORDER BY username ASC");
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Buat Jadwal Baru - Ruang IKMI</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;600;700;800&display=swap');
        body { font-family: 'Plus Jakarta Sans', sans-serif; background: #f8fafc; }
        .tap-scale:active { transform: scale(0.98); transition: 0.1s; }
    </style>
</head>
<body class="p-6 lg:p-10">
    <div class="max-w-2xl mx-auto">
        <div class="flex items-center justify-between mb-8">
            <a href="dashboard_admin.php" class="w-10 h-10 bg-white rounded-xl flex items-center justify-center border border-slate-200 text-slate-400 hover:text-indigo-600 transition-all">
                <i class="fas fa-arrow-left"></i>
            </a>
            <h2 class="text-xl font-extrabold text-slate-800">Tambah Jadwal Kuliah</h2>
            <div class="w-10"></div>
        </div>

        <div class="bg-white rounded-[2.5rem] border border-slate-100 shadow-xl shadow-indigo-100/50 p-8 lg:p-10">
            <form action="" method="POST" class="space-y-6">
                
                <div>
                    <label class="block text-[10px] font-black text-slate-400 uppercase tracking-widest mb-2 ml-1">Mata Kuliah</label>
                    <input type="text" name="mata_kuliah" required placeholder="Contoh: Basis Data Lanjut"
                        class="w-full px-5 py-4 bg-slate-50 border border-slate-100 rounded-2xl focus:ring-2 focus:ring-indigo-500 focus:bg-white outline-none transition-all font-semibold text-slate-700">
                </div>

                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <label class="block text-[10px] font-black text-slate-400 uppercase tracking-widest mb-2 ml-1">Hari</label>
                        <select name="hari" required class="w-full px-5 py-4 bg-slate-50 border border-slate-100 rounded-2xl outline-none font-semibold text-slate-700 focus:ring-2 focus:ring-indigo-500 transition-all">
                            <option value="Senin">Senin</option>
                            <option value="Selasa">Selasa</option>
                            <option value="Rabu">Rabu</option>
                            <option value="Kamis">Kamis</option>
                            <option value="Jumat">Jumat</option>
                            <option value="Sabtu">Sabtu</option>
                        </select>
                    </div>
                    <div>
                        <label class="block text-[10px] font-black text-slate-400 uppercase tracking-widest mb-2 ml-1">Kelas</label>
                        <input type="text" name="kelas" required placeholder="Contoh: TI-22-A"
                            class="w-full px-5 py-4 bg-slate-50 border border-slate-100 rounded-2xl outline-none font-semibold text-slate-700 focus:ring-2 focus:ring-indigo-500 transition-all">
                    </div>
                </div>

                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <label class="block text-[10px] font-black text-slate-400 uppercase tracking-widest mb-2 ml-1">Jam Mulai</label>
                        <input type="time" name="jam_mulai" required class="w-full px-5 py-4 bg-slate-50 border border-slate-100 rounded-2xl outline-none font-semibold text-slate-700 focus:ring-2 focus:ring-indigo-500 transition-all">
                    </div>
                    <div>
                        <label class="block text-[10px] font-black text-slate-400 uppercase tracking-widest mb-2 ml-1">Jam Selesai</label>
                        <input type="time" name="jam_selesai" required class="w-full px-5 py-4 bg-slate-50 border border-slate-100 rounded-2xl outline-none font-semibold text-slate-700 focus:ring-2 focus:ring-indigo-500 transition-all">
                    </div>
                </div>

                <div>
                    <label class="block text-[10px] font-black text-slate-400 uppercase tracking-widest mb-2 ml-1">Dosen Pengampu</label>
                    <select name="id_dosen" required class="w-full px-5 py-4 bg-slate-50 border border-slate-100 rounded-2xl outline-none font-semibold text-slate-700 focus:ring-2 focus:ring-indigo-500 transition-all">
                        <option value="">Pilih Dosen...</option>
                        <?php while($d = mysqli_fetch_assoc($dosen_list)): ?>
                            <option value="<?= $d['id_user'] ?>"><?= htmlspecialchars($d['username']) ?></option>
                        <?php endwhile; ?>
                    </select>
                </div>

                <div>
                    <label class="block text-[10px] font-black text-slate-400 uppercase tracking-widest mb-2 ml-1">Ruangan</label>
                    <input type="text" name="ruangan" required placeholder="Contoh: Lab 01 atau Ruang 302"
                        class="w-full px-5 py-4 bg-slate-50 border border-slate-100 rounded-2xl outline-none font-semibold text-slate-700 focus:ring-2 focus:ring-indigo-500 transition-all">
                </div>

                <button type="submit" name="simpan_jadwal" 
                    class="w-full bg-indigo-600 text-white py-5 rounded-2xl font-bold shadow-xl shadow-indigo-200 hover:bg-indigo-700 hover:scale-[1.02] transition-all tap-scale flex items-center justify-center gap-3">
                    <i class="fas fa-paper-plane"></i>
                    Publikasikan Jadwal
                </button>
            </form>
        </div>
    </div>

    

</body>
</html>