<?php
// admin/dashboard_admin.php
session_start();

// 1. Proteksi Halaman - HANYA ADMIN
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    header('Location: ../index.php');
    exit();
}

// 2. Mencegah cache browser
header("Cache-Control: no-store, no-cache, must-revalidate, max-age=0");
header("Pragma: no-cache");

include '../config/db_koneksi.php';

// --- 3. LOGIKA HAPUS JADWAL ---
if (isset($_GET['hapus_jadwal_id'])) {
    $id_jadwal = mysqli_real_escape_string($koneksi, $_GET['hapus_jadwal_id']);
    $query_hapus = "DELETE FROM jadwal_kuliah WHERE id_jadwal = '$id_jadwal'";
    
    if (mysqli_query($koneksi, $query_hapus)) {
        $_SESSION['success'] = "Jadwal kuliah berhasil dihapus!";
        header('Location: dashboard_admin.php');
        exit();
    }
}

// 4. Ambil Statistik Global
$q_mhs = mysqli_query($koneksi, "SELECT COUNT(*) as total FROM mahasiswa");
$count_mhs = mysqli_fetch_assoc($q_mhs)['total'] ?? 0;

$q_dosen = mysqli_query($koneksi, "SELECT COUNT(*) as total FROM users WHERE role='dosen'");
$count_dosen = mysqli_fetch_assoc($q_dosen)['total'] ?? 0;

$count_tugas = 0;
$check_tugas = mysqli_query($koneksi, "SHOW TABLES LIKE 'tugas'");
if(mysqli_num_rows($check_tugas) > 0) {
    $q_tugas = mysqli_query($koneksi, "SELECT COUNT(*) as total FROM tugas");
    $count_tugas = mysqli_fetch_assoc($q_tugas)['total'] ?? 0;
}

$count_absen = 0;
$check_absen = mysqli_query($koneksi, "SHOW TABLES LIKE 'absensi'");
if(mysqli_num_rows($check_absen) > 0) {
    $q_absen = mysqli_query($koneksi, "SELECT COUNT(*) as total FROM absensi");
    $count_absen = mysqli_fetch_assoc($q_absen)['total'] ?? 0;
}

// --- LOGIKA MONITORING GLOBAL HARI INI ---
$q_global_hadir = mysqli_query($koneksi, "SELECT COUNT(*) as total FROM absensi WHERE tanggal = CURDATE() AND keterangan = 'Hadir'");
$global_hadir = mysqli_fetch_assoc($q_global_hadir)['total'] ?? 0;

$q_global_izin = mysqli_query($koneksi, "SELECT COUNT(*) as total FROM absensi WHERE tanggal = CURDATE() AND (keterangan = 'Izin' OR keterangan = 'Sakit')");
$global_izin = mysqli_fetch_assoc($q_global_izin)['total'] ?? 0;

// --- LOGIKA JADWAL BESOK (PENGINGAT) ---
$hari_besok = date('l', strtotime('+1 day'));
$daftar_hari = [
    'Sunday' => 'Minggu', 'Monday' => 'Senin', 'Tuesday' => 'Selasa', 
    'Wednesday' => 'Rabu', 'Thursday' => 'Kamis', 'Friday' => 'Jumat', 'Saturday' => 'Sabtu'
];

// PERBAIKAN DI SINI: Definisikan $hari_indo untuk hari ini
$hari_indo = $daftar_hari[date('l')]; 
$hari_besok_indo = $daftar_hari[$hari_besok];

// Ambil list mata kuliah untuk besok
$query_besok = mysqli_query($koneksi, "SELECT j.*, u.username as nama_dosen FROM jadwal_kuliah j JOIN users u ON j.dosen_id = u.id_user WHERE j.hari = '$hari_besok_indo' ORDER BY j.waktu_mulai ASC");
$jumlah_besok = mysqli_num_rows($query_besok);

$username = $_SESSION['username'] ?? 'Admin';
$success_message = $_SESSION['success'] ?? null;
unset($_SESSION['success']);
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no, viewport-fit=cover">
    <title>IKMI Admin Portal - Kampus Merdeka</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap');
        body { font-family: 'Plus Jakarta Sans', sans-serif; background-color: #f0f4f8; }
        .bg-ikmi-gradient { background: linear-gradient(135deg, #1e3a8a 0%, #3b82f6 100%); }
        .merdeka-badge { background: linear-gradient(90deg, #fbbf24 0%, #f59e0b 100%); }
        .glass-header { background: rgba(255, 255, 255, 0.8); backdrop-filter: blur(15px); border-bottom: 1px solid rgba(226, 232, 240, 0.8); }
        .stat-card { transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1); }
        .stat-card:hover { transform: translateY(-5px); box-shadow: 0 20px 25px -5px rgba(0, 0, 0, 0.05); }
        .tap-scale:active { transform: scale(0.95); }
        .no-scrollbar::-webkit-scrollbar { display: none; }
    </style>
</head>
<body class="flex min-h-screen pb-20 md:pb-0">

    <aside class="hidden lg:flex flex-col w-72 bg-slate-900 h-screen fixed left-0 top-0 text-white p-8 z-50">
        <div class="flex items-center gap-3 mb-10 border-b border-slate-800 pb-6">
            <img src="https://siakad.ikmi.ac.id/images/logo-avatar.png" class="w-12 h-12 bg-white rounded-2xl p-1 shadow-lg shadow-indigo-500/20">
            <div>
                <p class="font-black text-blue-400 leading-none">STMIK IKMI</p>
                <p class="text-[10px] text-slate-500 font-bold uppercase tracking-widest mt-1">Admin Control</p>
            </div>
        </div>
        <nav class="space-y-3 flex-1 font-bold text-xs uppercase tracking-widest">
            <a href="dashboard_admin.php" class="flex items-center gap-4 bg-blue-600 px-5 py-3.5 rounded-2xl shadow-lg shadow-blue-900/20 transition-all"><i class="fas fa-house"></i> Dashboard</a>
            <a href="daftar_mahasiswa.php" class="flex items-center gap-4 text-slate-400 hover:text-white hover:bg-slate-800 px-5 py-3.5 rounded-2xl transition-all"><i class="fas fa-user-graduate"></i> Data Mahasiswa</a>
            <a href="kelola_pengguna.php" class="flex items-center gap-4 text-slate-400 hover:text-white hover:bg-slate-800 px-5 py-3.5 rounded-2xl transition-all"><i class="fas fa-users-cog"></i> Kelola Staf</a>
        </nav>
        <div class="pt-6 border-t border-slate-800">
            <a href="../auth.php?logout=true" onclick="return confirm('Keluar sistem?')" class="flex items-center gap-4 text-rose-400 hover:bg-rose-500/10 px-5 py-3.5 rounded-2xl font-bold transition-all"><i class="fas fa-power-off"></i> Logout</a>
        </div>
    </aside>

    <main class="flex-1 flex flex-col lg:ml-72 w-full text-xs">
        <header class="glass-header sticky top-0 z-40 px-6 py-4 flex justify-between items-center lg:px-10">
            <div class="flex items-center gap-3">
                <div class="lg:hidden w-10 h-10 bg-white rounded-xl p-1 border border-slate-100 shadow-sm flex items-center justify-center">
                    <img src="https://siakad.ikmi.ac.id/images/logo-avatar.png" class="w-8 h-8">
                </div>
                <h2 class="text-lg lg:text-2xl font-extrabold text-slate-800 leading-none">Admin</h2>
            </div>
            <div class="flex items-center gap-4">
                <div class="text-right hidden sm:block">
                    <p class="text-[10px] text-slate-400 font-black uppercase mb-1 leading-none">Admin</p>
                    <p class="text-sm font-bold text-slate-700 leading-none"><?= htmlspecialchars($username) ?></p>
                </div>
                <div class="w-11 h-11 bg-blue-100 text-blue-600 rounded-2xl flex items-center justify-center font-bold border-2 border-blue-200">
                    <?= strtoupper(substr($username, 0, 1)) ?>
                </div>
            </div>
        </header>

        <div class="p-6 lg:p-10 space-y-10">
            <?php if ($success_message): ?>
                <div class="bg-emerald-50 border border-emerald-100 text-emerald-700 p-4 rounded-3xl flex items-center gap-3 shadow-sm animate-bounce">
                    <i class="fas fa-check-circle text-lg"></i> <p class="text-sm font-bold"><?= htmlspecialchars($success_message) ?></p>
                </div>
            <?php endif; ?>

            <section class="bg-ikmi-gradient rounded-[2.5rem] p-8 text-white relative overflow-hidden shadow-2xl shadow-blue-200">
                <div class="relative z-10 lg:w-2/3">
                    <div class="flex items-center gap-2 mb-6">
                        <span class="merdeka-badge text-blue-900 text-[9px] font-black uppercase px-3 py-1 rounded-full tracking-widest shadow-sm">Kampus Merdeka</span>
                    </div>
                    <h1 class="text-3xl font-extrabold mb-2 leading-tight uppercase tracking-tight text-white">Selamat Datang, <?= $username ?>!</h1>
                    <p class="text-blue-100/80 text-sm font-medium leading-relaxed">Sistem Akademik STMIK IKMI Cirebon. Pantau aktivitas kampus hari ini.</p>
                </div>
                <i class="fas fa-user-shield absolute -right-8 -bottom-8 text-[12rem] opacity-10 rotate-12"></i>
            </section>

            <section class="bg-amber-50 border border-amber-200 p-6 rounded-[2.5rem] shadow-sm relative overflow-hidden">
                <div class="flex flex-col md:flex-row md:items-center justify-between gap-6 relative z-10">
                    <div class="flex items-start gap-5">
                        <div class="w-14 h-14 bg-amber-500 text-white rounded-2xl flex items-center justify-center text-xl shadow-lg shadow-amber-200 shrink-0">
                            <i class="fas fa-calendar-day animate-bounce"></i>
                        </div>
                        <div class="min-w-0">
                            <p class="text-[10px] font-black text-amber-600 uppercase tracking-[0.2em] leading-none mb-2">Status Agenda Esok</p>
                            <h4 class="text-base font-extrabold text-slate-800 leading-tight">
                                <?php if($jumlah_besok > 0): ?>
                                    Tercatat <span class="text-amber-600"><?= $jumlah_besok ?> Sesi Kuliah</span> untuk hari <?= $hari_besok_indo ?>.
                                <?php else: ?>
                                    Tidak ada jadwal kuliah untuk hari <?= $hari_besok_indo ?>.
                                <?php endif; ?>
                            </h4>
                            
                            <?php if($jumlah_besok > 0): ?>
                            <div class="flex flex-wrap gap-2 mt-4">
                                <?php 
                                mysqli_data_seek($query_besok, 0); // Reset pointer loop
                                while($b = mysqli_fetch_assoc($query_besok)): ?>
                                    <div class="bg-white border border-amber-200 text-slate-700 px-3 py-2 rounded-xl text-[10px] font-bold shadow-sm flex items-center gap-3 group">
                                        <div class="flex items-center gap-2">
                                            <span class="w-1.5 h-1.5 bg-amber-400 rounded-full"></span>
                                            <?= htmlspecialchars($b['mata_kuliah']) ?> (<?= $b['kelas'] ?>)
                                        </div>
                                        <div class="flex items-center gap-1 border-l border-amber-100 pl-2">
                                            <a href="edit_jadwal.php?id=<?= $b['id_jadwal'] ?>" class="text-blue-500 hover:text-blue-700 p-1 transition-colors" title="Edit">
                                                <i class="fas fa-pen text-[9px]"></i>
                                            </a>
                                            <a href="?hapus_jadwal_id=<?= $b['id_jadwal'] ?>" onclick="return confirm('Hapus jadwal ini?')" class="text-rose-500 hover:text-rose-700 p-1 transition-colors" title="Hapus">
                                                <i class="fas fa-times text-[9px]"></i>
                                            </a>
                                        </div>
                                    </div>
                                <?php endwhile; ?>
                            </div>
                            <p class="text-[11px] text-amber-700 mt-4 font-bold italic">Siapkan materi dan tugas dari sekarang!</p>
                            <?php endif; ?>
                        </div>
                    </div>
                    <div class="shrink-0">
                        <a href="tambah_jadwal.php" class="px-6 py-3 bg-white border border-amber-200 text-amber-600 rounded-2xl font-black uppercase text-[10px] tracking-widest hover:bg-amber-500 hover:text-white transition-all shadow-sm block text-center tap-scale">Update Jadwal</a>
                    </div>
                </div>
                <i class="fas fa-clock absolute -right-4 -top-4 text-7xl text-amber-200/30"></i>
            </section>

            <div class="grid grid-cols-2 lg:grid-cols-4 gap-4 lg:gap-8">
                <div class="bg-white p-6 rounded-[2.5rem] stat-card border border-slate-50 shadow-sm text-center lg:text-left">
                    <div class="w-10 h-10 bg-indigo-50 text-indigo-600 rounded-2xl flex items-center justify-center text-md mb-4 mx-auto lg:mx-0 shadow-inner"><i class="fas fa-user-graduate"></i></div>
                    <p class="text-slate-400 text-[10px] font-black uppercase tracking-widest mb-1">Mahasiswa</p>
                    <h3 class="text-2xl font-black text-slate-800"><?= number_format($count_mhs) ?></h3>
                </div>
                <div class="bg-white p-6 rounded-[2.5rem] stat-card border border-slate-50 shadow-sm text-center lg:text-left">
                    <div class="w-10 h-10 bg-emerald-50 text-emerald-600 rounded-2xl flex items-center justify-center text-md mb-4 mx-auto lg:mx-0 shadow-inner"><i class="fas fa-chalkboard-teacher"></i></div>
                    <p class="text-slate-400 text-[10px] font-black uppercase tracking-widest mb-1">Dosen</p>
                    <h3 class="text-2xl font-black text-slate-800"><?= number_format($count_dosen) ?></h3>
                </div>
                <div class="bg-white p-6 rounded-[2.5rem] stat-card border border-slate-50 shadow-sm text-center lg:text-left">
                    <div class="w-10 h-10 bg-purple-50 text-purple-600 rounded-2xl flex items-center justify-center text-md mb-4 mx-auto lg:mx-0 shadow-inner"><i class="fas fa-file-invoice"></i></div>
                    <p class="text-slate-400 text-[10px] font-black uppercase tracking-widest mb-1">Total Tugas</p>
                    <h3 class="text-2xl font-black text-slate-800"><?= number_format($count_tugas) ?></h3>
                </div>
                <div class="bg-white p-6 rounded-[2.5rem] stat-card border border-slate-50 shadow-sm text-center lg:text-left">
                    <div class="w-10 h-10 bg-amber-50 text-amber-600 rounded-2xl flex items-center justify-center text-md mb-4 mx-auto lg:mx-0 shadow-inner"><i class="fas fa-calendar-check"></i></div>
                    <p class="text-slate-400 text-[10px] font-black uppercase tracking-widest mb-1">Data Absen</p>
                    <h3 class="text-2xl font-black text-slate-800"><?= number_format($count_absen) ?></h3>
                </div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div class="bg-white p-6 rounded-[2.5rem] border border-slate-100 shadow-sm flex items-center gap-6 stat-card group">
                    <div class="w-16 h-16 bg-emerald-100 text-emerald-600 rounded-3xl flex items-center justify-center text-2xl shrink-0 transition-transform group-hover:scale-110 group-hover:rotate-6">
                        <i class="fas fa-users-check"></i>
                    </div>
                    <div>
                        <p class="text-[10px] font-black text-slate-400 uppercase tracking-widest leading-none mb-2">Total Hadir (Hari Ini)</p>
                        <h4 class="text-2xl font-black text-slate-800 leading-none"><?= $global_hadir ?> <span class="text-xs text-slate-400 font-bold ml-1 uppercase">Siswa</span></h4>
                    </div>
                </div>
                <div class="bg-white p-6 rounded-[2.5rem] border border-slate-100 shadow-sm flex items-center gap-6 stat-card group">
                    <div class="w-16 h-16 bg-amber-100 text-amber-600 rounded-3xl flex items-center justify-center text-2xl shrink-0 transition-transform group-hover:scale-110 group-hover:rotate-6">
                        <i class="fas fa-envelope-open-text"></i>
                    </div>
                    <div>
                        <p class="text-[10px] font-black text-slate-400 uppercase tracking-widest leading-none mb-2">Izin & Sakit (Global)</p>
                        <h4 class="text-2xl font-black text-slate-800 leading-none"><?= $global_izin ?> <span class="text-xs text-slate-400 font-bold ml-1 uppercase">Siswa</span></h4>
                    </div>
                </div>
            </div>

            <div class="flex items-center justify-between px-2">
                <h3 class="text-sm font-black text-slate-400 uppercase tracking-[0.3em] leading-none flex items-center gap-2"> 
                    <span class="w-2.5 h-2.5 bg-rose-500 rounded-full animate-ping"></span>  Monitoring (<?= $hari_indo ?>)
                </h3>
            </div>
            
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4 pb-12"> 
                <?php 
                $monitor = mysqli_query($koneksi, "SELECT j.*, u.username as nama_dosen FROM jadwal_kuliah j JOIN users u ON j.dosen_id = u.id_user WHERE j.hari = '$hari_indo' ORDER BY j.waktu_mulai ASC"); 
                if(mysqli_num_rows($monitor) > 0):
                    while($m = mysqli_fetch_assoc($monitor)): 
                ?> 
                <div class="bg-white p-5 rounded-3xl border border-slate-100 flex items-center justify-between shadow-sm stat-card"> 
                    <div class="flex items-center gap-4"> 
                        <div class="w-10 h-10 <?= $m['status_ajar'] == 'Selesai' ? 'bg-emerald-100 text-emerald-600' : 'bg-amber-100 text-amber-600' ?> rounded-2xl flex items-center justify-center shrink-0"> 
                            <i class="fas <?= $m['status_ajar'] == 'Selesai' ? 'fa-check' : 'fa-spinner fa-spin' ?> text-xs"></i> 
                        </div> 
                        <div class="min-w-0"> 
                            <p class="font-bold text-slate-800 truncate leading-tight text-sm"><?= $m['mata_kuliah'] ?></p> 
                            <p class="text-[9px] text-slate-400 font-bold uppercase truncate mt-1"><?= $m['nama_dosen'] ?> • <?= $m['kelas'] ?></p> 
                        </div> 
                    </div> 
                    <div class="flex items-center gap-1">
                        <a href="edit_jadwal.php?id=<?= $m['id_jadwal'] ?>" class="w-8 h-8 bg-blue-50 text-blue-500 rounded-xl flex items-center justify-center hover:bg-blue-600 hover:text-white transition-all"><i class="fas fa-pen text-[10px]"></i></a>
                        <a href="?hapus_jadwal_id=<?= $m['id_jadwal'] ?>" onclick="return confirm('Hapus jadwal ini?')" class="w-8 h-8 bg-rose-50 text-rose-500 rounded-xl flex items-center justify-center hover:bg-rose-500 hover:text-white transition-all tap-scale"> 
                            <i class="fas fa-trash-alt text-[10px]"></i> 
                        </a> 
                    </div>
                </div> 
                <?php endwhile; else: ?>
                <div class="col-span-full bg-slate-100 p-10 rounded-[2.5rem] border border-dashed border-slate-300 text-center">
                    <p class="text-xs font-bold text-slate-400 uppercase italic tracking-widest">Tidak ada perkuliahan hari ini</p>
                </div>
                <?php endif; ?>
            </div>

            <h3 class="text-sm font-black text-slate-400 uppercase tracking-[0.3em] px-2 leading-none">Master Management</h3>
            <div class="grid grid-cols-2 md:grid-cols-5 gap-4">
                <a href="tambah_mahasiswa.php" class="bg-white p-6 rounded-[2.5rem] border border-slate-50 shadow-sm tap-scale text-center group hover:bg-indigo-600 transition-all font-bold">
                    <div class="w-12 h-12 bg-indigo-50 text-indigo-600 rounded-2xl flex items-center justify-center mb-3 mx-auto shadow-inner group-hover:bg-white/20 group-hover:text-white font-bold transition-all"><i class="fas fa-user-plus"></i></div>
                    <h4 class="text-[9px] font-black uppercase text-slate-800 group-hover:text-white transition-colors">Tambah Mahasiswa</h4>
                </a>
                <a href="tambah_jadwal.php" class="bg-white p-6 rounded-[2.5rem] border border-slate-50 shadow-sm tap-scale text-center group hover:bg-rose-600 transition-all font-bold">
                    <div class="w-12 h-12 bg-rose-50 text-rose-600 rounded-2xl flex items-center justify-center mb-3 mx-auto shadow-inner group-hover:bg-white/20 group-hover:text-white font-bold transition-all"><i class="fas fa-calendar-plus"></i></div>
                    <h4 class="text-[9px] font-black uppercase text-slate-800 group-hover:text-white transition-colors">Buat Jadwal</h4>
                </a>
                <a href="daftar_mahasiswa.php" class="bg-white p-6 rounded-[2.5rem] border border-slate-50 shadow-sm tap-scale text-center group hover:bg-emerald-500 transition-all font-bold">
                    <div class="w-12 h-12 bg-emerald-50 text-emerald-600 rounded-2xl flex items-center justify-center mb-3 mx-auto shadow-inner group-hover:bg-white/20 group-hover:text-white font-bold transition-all"><i class="fas fa-list-check"></i></div>
                    <h4 class="text-[9px] font-black uppercase text-slate-800 group-hover:text-white transition-colors">Data Mahasiswa</h4>
                </a>
                <a href="kelola_pengguna.php" class="bg-white p-6 rounded-[2.5rem] border border-slate-50 shadow-sm tap-scale text-center group hover:bg-purple-600 transition-all font-bold">
                    <div class="w-12 h-12 bg-purple-50 text-purple-600 rounded-2xl flex items-center justify-center mb-3 mx-auto shadow-inner group-hover:bg-white/20 group-hover:text-white font-bold transition-all"><i class="fas fa-shield-halved"></i></div>
                    <h4 class="text-[9px] font-black uppercase text-slate-800 group-hover:text-white transition-colors">Staff Admin</h4>
                </a>
                <a href="lihat_absen.php" class="bg-white p-6 rounded-[2.5rem] border border-slate-50 shadow-sm tap-scale text-center group hover:bg-amber-500 transition-all font-bold">
                    <div class="w-12 h-12 bg-amber-50 text-amber-600 rounded-2xl flex items-center justify-center mb-3 mx-auto shadow-inner group-hover:bg-white/20 group-hover:text-white font-bold transition-all"><i class="fas fa-clock-rotate-left"></i></div>
                    <h4 class="text-[9px] font-black uppercase text-slate-800 group-hover:text-white transition-colors">Laporan Absen</h4>
                </a>
            </div>
        </div>
    </main>

    <nav class="lg:hidden fixed bottom-6 left-6 right-6 h-20 bg-white/80 backdrop-blur-xl border border-white/20 rounded-[2.5rem] shadow-2xl z-50 px-8 flex justify-around items-center">
        <a href="dashboard_admin.php" class="flex flex-col items-center text-blue-600 tap-scale"><i class="fas fa-house-chimney text-xl leading-none"></i><span class="text-[8px] font-black uppercase mt-1">Home</span></a>
        <a href="daftar_mahasiswa.php" class="flex flex-col items-center text-slate-400 tap-scale font-bold"><i class="fas fa-user-group text-xl leading-none"></i><span class="text-[8px] font-black uppercase mt-1">Siswa</span></a>
        <div class="relative -mt-16"><a href="tambah_jadwal.php" class="w-16 h-16 bg-rose-600 rounded-[1.8rem] flex items-center justify-center shadow-xl shadow-rose-300 border-4 border-white tap-scale transition-transform"><i class="fas fa-calendar-plus text-white text-2xl"></i></a></div>
        <a href="lihat_absen.php" class="flex flex-col items-center text-slate-400 tap-scale font-bold"><i class="fas fa-calendar-days text-xl leading-none"></i><span class="text-[8px] font-black uppercase mt-1">Absen</span></a>
        <a href="../auth.php?logout=true" onclick="return confirm('Exit?')" class="flex flex-col items-center text-rose-400 tap-scale font-bold"><i class="fas fa-power-off text-xl leading-none"></i><span class="text-[8px] font-black uppercase mt-1">Exit</span></a>
    </nav>

</body>
</html>