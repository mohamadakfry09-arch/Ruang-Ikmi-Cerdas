<?php
// admin/dashboard_dosen.php
session_start();

if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'dosen') {
    header('Location: ../index.php');
    exit();
}

header("Cache-Control: no-store, no-cache, must-revalidate, max-age=0");
header("Pragma: no-cache");

include '../config/db_koneksi.php';

$user_id = $_SESSION['user_id'];
$username = $_SESSION['username'] ?? 'Dosen';

// --- LOGIKA FITUR HAPUS TUGAS ---
if (isset($_GET['hapus_id'])) {
    $id_tugas = mysqli_real_escape_string($koneksi, $_GET['hapus_id']);
    $query_hapus = "DELETE FROM tugas WHERE id_tugas = '$id_tugas' AND dosen_id = '$user_id'";
    
    if (mysqli_query($koneksi, $query_hapus)) {
        $_SESSION['success'] = "Tugas berhasil dihapus!";
        header('Location: dashboard_dosen.php');
        exit();
    } else {
        $_SESSION['error'] = "Gagal menghapus tugas.";
    }
}

// --- LOGIKA SELESAI MENGAJAR ---
if (isset($_GET['selesai_ajar'])) {
    $id_jadwal = mysqli_real_escape_string($koneksi, $_GET['selesai_ajar']);
    $update_status = mysqli_query($koneksi, "UPDATE jadwal_kuliah SET status_ajar = 'Selesai' WHERE id_jadwal = '$id_jadwal' AND dosen_id = '$user_id'");
    
    if ($update_status) {
        $_SESSION['success'] = "Konfirmasi selesai mengajar telah dikirim!";
        header("Location: dashboard_dosen.php");
        exit();
    }
}

// --- STATISTIK UTAMA ---
$res_mhs = mysqli_query($koneksi, "SELECT COUNT(*) as total FROM mahasiswa");
$count_mhs = mysqli_fetch_assoc($res_mhs)['total'] ?? 0;

$res_tugas = mysqli_query($koneksi, "SELECT COUNT(*) as total FROM tugas WHERE dosen_id = '$user_id'");
$count_tugas = ($res_tugas) ? mysqli_fetch_assoc($res_tugas)['total'] : 0;

$res_absen_global = mysqli_query($koneksi, "SELECT COUNT(*) as total FROM absensi WHERE tanggal = CURDATE()");
$count_absen_hari_ini = mysqli_fetch_assoc($res_absen_global)['total'] ?? 0;

// --- STATISTIK KEHADIRAN KHUSUS DOSEN INI (HARI INI) ---
$res_hadir = mysqli_query($koneksi, "SELECT COUNT(*) as total FROM absensi WHERE tanggal = CURDATE() AND nama_dosen = '$username' AND keterangan = 'Hadir'");
$count_hadir = mysqli_fetch_assoc($res_hadir)['total'] ?? 0;

$res_alpa = mysqli_query($koneksi, "SELECT COUNT(*) as total FROM absensi WHERE tanggal = CURDATE() AND nama_dosen = '$username' AND keterangan = 'Alpa'");
$count_alpa = mysqli_fetch_assoc($res_alpa)['total'] ?? 0;

$q_izin_sakit = mysqli_query($koneksi, "SELECT COUNT(*) as jml FROM absensi WHERE tanggal=CURDATE() AND nama_dosen='$username' AND (keterangan='Izin' OR keterangan='Sakit')");
$count_izin = mysqli_fetch_assoc($q_izin_sakit)['jml'] ?? 0;

// --- LOGIKA PERSENTASE KEHADIRAN ---
$total_absen_tercatat = $count_hadir + $count_alpa + $count_izin;
$persen_hadir = ($total_absen_tercatat > 0) ? round(($count_hadir / $total_absen_tercatat) * 100) : 0;

// --- KONFIGURASI HARI ---
$daftar_hari = [
    'Sunday' => 'Minggu', 'Monday' => 'Senin', 'Tuesday' => 'Selasa', 
    'Wednesday' => 'Rabu', 'Thursday' => 'Kamis', 'Friday' => 'Jumat', 'Saturday' => 'Sabtu'
];
$hari_ini_indo = $daftar_hari[date('l')];
$hari_besok_indo = $daftar_hari[date('l', strtotime('+1 day'))];

// --- JADWAL HARI INI ---
$query_jadwal_dosen = mysqli_query($koneksi, "SELECT * FROM jadwal_kuliah WHERE dosen_id = '$user_id' AND hari = '$hari_ini_indo' ORDER BY waktu_mulai ASC");

// --- JADWAL BESOK (UNTUK FITUR PENGINGAT) ---
$query_jadwal_besok = mysqli_query($koneksi, "SELECT * FROM jadwal_kuliah WHERE dosen_id = '$user_id' AND hari = '$hari_besok_indo' ORDER BY waktu_mulai ASC");
$jumlah_jadwal_besok = mysqli_num_rows($query_jadwal_besok);

$success_message = $_SESSION['success'] ?? null;
$error_message = $_SESSION['error'] ?? null;
unset($_SESSION['success'], $_SESSION['error']);
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no, viewport-fit=cover">
    <title>Dashboard Dosen - IKMI Smart Campus</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap');
        body { font-family: 'Plus Jakarta Sans', sans-serif; background-color: #f1f5f9; }
        .bg-ikmi-gradient { background: linear-gradient(135deg, #1e3a8a 0%, #3b82f6 100%); }
        .merdeka-badge { background: linear-gradient(90deg, #fbbf24 0%, #f59e0b 100%); }
        .glass-header { background: rgba(255, 255, 255, 0.85); backdrop-filter: blur(15px); -webkit-backdrop-filter: blur(15px); border-bottom: 1px solid rgba(226, 232, 240, 0.8); }
        .stat-card { transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1); }
        .stat-card:hover { transform: translateY(-5px); box-shadow: 0 20px 25px -5px rgba(0, 0, 0, 0.05); }
        .tap-effect:active { transform: scale(0.95); transition: 0.1s; }
        .no-scrollbar::-webkit-scrollbar { display: none; }
        
        @media print {
            body * { visibility: hidden; }
            .print-area, .print-area * { visibility: visible; }
            .print-area { position: absolute; left: 0; top: 0; width: 100%; border-radius: 0 !important; border:none !important; box-shadow: none !important; }
            .no-print { display: none !important; }
        }
    </style>
</head>
<body class="flex min-h-screen pb-24 md:pb-0 text-slate-800">

    <aside class="w-72 bg-slate-900 text-white p-8 hidden lg:flex flex-col fixed h-full z-50">
        <div class="flex items-center gap-3 mb-10 border-b border-slate-800 pb-6">
            <div class="w-12 h-12 bg-white rounded-2xl p-1 shadow-lg">
                <img src="https://siakad.ikmi.ac.id/images/logo-avatar.png" class="w-full h-full object-contain">
            </div>
            <div>
                <h1 class="text-lg font-black tracking-tight leading-none text-blue-400 uppercase text-xs">Ruang IKMI</h1>
                <p class="text-[10px] text-slate-500 font-bold uppercase tracking-widest mt-1">Dosen Portal</p>
            </div>
        </div>
        <nav class="flex-1 space-y-3 font-bold text-xs uppercase tracking-widest">
            <a href="dashboard_dosen.php" class="flex items-center gap-4 bg-blue-600 px-5 py-3.5 rounded-2xl shadow-lg text-white">
                <i class="fas fa-grid-2 text-lg"></i> Dashboard
            </a>
            <a href="buat_absen.php" class="flex items-center gap-4 px-5 py-3.5 rounded-2xl text-slate-400 hover:text-white hover:bg-slate-800 transition-all">
                <i class="fas fa-clipboard-user text-lg"></i> Absensi
            </a>
            <a href="tugas_baru.php" class="flex items-center gap-4 px-5 py-3.5 rounded-2xl text-slate-400 hover:text-white hover:bg-slate-800 transition-all">
                <i class="fas fa-file-signature text-lg"></i> Buat Tugas
            </a>
        </nav>
        <div class="pt-6 border-t border-slate-800">
            <a href="../auth.php?logout=true" class="flex items-center gap-4 px-5 py-3.5 text-rose-400 hover:bg-rose-500/10 rounded-2xl font-bold transition-all">
                <i class="fas fa-power-off"></i> Logout
            </a>
        </div>
    </aside>

    <main class="flex-1 flex flex-col lg:ml-72 w-full text-xs">
        <header class="glass-header sticky top-0 z-40 px-6 py-4 flex justify-between items-center lg:px-10 no-print">
            <div class="flex items-center gap-3">
                <div class="lg:hidden w-10 h-10 bg-white border border-slate-200 rounded-xl p-1">
                    <img src="https://siakad.ikmi.ac.id/images/logo-avatar.png" class="w-full h-full object-contain">
                </div>
                <h2 class="text-lg lg:text-2xl font-extrabold text-slate-800 leading-none">Dashboard Pengajar</h2>
            </div>
            <div class="flex items-center gap-4">
                <div class="text-right hidden sm:block">
                    <p class="text-[10px] text-slate-400 font-black uppercase mb-1 tracking-tighter">DOSEN IKMI</p>
                    <p class="text-sm font-bold text-slate-700 leading-none"><?= htmlspecialchars($username) ?></p>
                </div>
                <div class="w-11 h-11 bg-ikmi-gradient rounded-2xl flex items-center justify-center text-white font-bold shadow-lg">
                    <?= strtoupper(substr($username, 0, 1)) ?>
                </div>
            </div>
        </header>

        <div class="p-6 lg:p-10 space-y-10">
            <?php if ($success_message): ?>
                <div class="bg-emerald-50 border border-emerald-100 text-emerald-700 p-4 rounded-[2rem] flex items-center gap-3 shadow-sm no-print">
                    <i class="fas fa-check-circle"></i> <span class="text-sm font-bold"><?= $success_message ?></span>
                </div>
            <?php endif; ?>

            <?php if($jumlah_jadwal_besok > 0): ?>
            <section class="no-print">
                <div class="bg-amber-50 border border-amber-100 p-6 rounded-[2.5rem] flex flex-col md:flex-row items-start md:items-center gap-5 shadow-sm">
                    <div class="w-14 h-14 bg-amber-500 text-white rounded-2xl flex items-center justify-center text-xl shadow-lg shadow-amber-200 animate-pulse shrink-0">
                        <i class="fas fa-bell"></i>
                    </div>
                    <div class="flex-1 min-w-0">
                        <p class="text-[10px] font-black text-amber-600 uppercase tracking-widest leading-none mb-1">Pengingat Mengajar Besok</p>
                        <h4 class="text-sm font-bold text-slate-800 leading-tight">Anda memiliki <?= $jumlah_jadwal_besok ?> sesi mengajar untuk hari <?= $hari_besok_indo ?>:</h4>
                        
                        <div class="flex flex-wrap gap-2 mt-3">
                            <?php 
                            mysqli_data_seek($query_jadwal_besok, 0);
                            while($jb = mysqli_fetch_assoc($query_jadwal_besok)): 
                            ?>
                                <span class="bg-white border border-amber-200 text-slate-700 px-3 py-1.5 rounded-xl text-[10px] font-bold shadow-sm flex items-center gap-2">
                                    <span class="w-1.5 h-1.5 bg-amber-400 rounded-full"></span>
                                    <?= htmlspecialchars($jb['mata_kuliah']) ?> (Kelas: <?= $jb['kelas'] ?>)
                                </span>
                            <?php endwhile; ?>
                        </div>
                        <p class="text-[10px] text-slate-500 mt-3 font-medium italic">Pastikan materi dan absen sudah siap diunggah.</p>
                    </div>
                </div>
            </section>
            <?php endif; ?>

            <section class="mb-10">
                <div class="flex justify-between items-center mb-6 px-2 no-print">
                    <div>
                        <h3 class="text-xs font-black text-slate-400 uppercase tracking-[0.2em] flex items-center gap-2">
                            <span class="w-2 h-2 bg-indigo-500 rounded-full animate-pulse"></span> Live Monitor Kehadiran
                        </h3>
                    </div>
                    <div class="flex gap-2">
                        <button onclick="window.print()" class="p-2.5 bg-slate-100 text-slate-600 rounded-xl hover:bg-indigo-600 hover:text-white transition-all tap-effect" title="Download Rekap">
                            <i class="fas fa-download text-xs"></i>
                        </button>
                        <a href="monitor_absen.php" class="px-4 py-2 bg-white border border-slate-200 text-[10px] font-black uppercase tracking-widest text-indigo-600 rounded-xl shadow-sm tap-effect">
                            Detail
                        </a>
                    </div>
                </div>

                <div class="print-area space-y-4">
                    <div class="bg-white p-6 rounded-[2rem] border border-slate-100 shadow-sm flex justify-between items-center">
                        <div>
                            <p class="text-[10px] font-black text-indigo-600 uppercase tracking-widest mb-1">Status Kehadiran Hari Ini</p>
                            <h2 class="text-lg font-bold text-slate-800">Sesi Mengajar <span class="text-slate-400 font-medium">(<?= $hari_ini_indo ?>)</span></h2>
                        </div>
                        <div class="text-right">
                            <span class="text-2xl font-black text-indigo-600 leading-none"><?= $persen_hadir ?>%</span>
                            <p class="text-[9px] font-bold text-slate-400 uppercase tracking-tighter mt-1">Rasio Hadir</p>
                        </div>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                        <div class="bg-white p-5 rounded-[1.8rem] border-l-4 border-l-emerald-500 border-y border-r border-slate-100 shadow-sm flex items-center justify-between">
                            <div>
                                <p class="text-[10px] font-black text-slate-400 uppercase mb-1">Hadir</p>
                                <h4 class="text-2xl font-black text-slate-800 leading-none"><?= $count_hadir ?><span class="text-xs font-bold text-slate-300 ml-1">Mhs</span></h4>
                            </div>
                            <div class="w-10 h-10 bg-emerald-50 text-emerald-500 rounded-full flex items-center justify-center">
                                <i class="fas fa-check text-xs"></i>
                            </div>
                        </div>

                        <div class="bg-white p-5 rounded-[1.8rem] border-l-4 border-l-amber-500 border-y border-r border-slate-100 shadow-sm flex items-center justify-between">
                            <div>
                                <p class="text-[10px] font-black text-slate-400 uppercase mb-1">Izin/Sakit</p>
                                <h4 class="text-2xl font-black text-slate-800 leading-none"><?= $count_izin ?><span class="text-xs font-bold text-slate-300 ml-1">Mhs</span></h4>
                            </div>
                            <div class="w-10 h-10 bg-amber-50 text-amber-500 rounded-full flex items-center justify-center">
                                <i class="fas fa-envelope text-xs"></i>
                            </div>
                        </div>

                        <div class="bg-white p-5 rounded-[1.8rem] border-l-4 border-l-rose-500 border-y border-r border-slate-100 shadow-sm flex items-center justify-between">
                            <div>
                                <p class="text-[10px] font-black text-slate-400 uppercase mb-1">Tidak Hadir</p>
                                <h4 class="text-2xl font-black text-slate-800 leading-none"><?= $count_alpa ?></h4>
                            </div>
                            <div class="w-10 h-10 bg-rose-50 text-rose-500 rounded-full flex items-center justify-center">
                                <i class="fas fa-xmark text-xs"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </section>

            <div class="grid grid-cols-1 sm:grid-cols-3 gap-5 lg:gap-8 no-print">
                <div class="bg-white p-6 rounded-[2.5rem] stat-card border border-slate-100 shadow-sm">
                    <div class="w-12 h-12 bg-blue-50 text-blue-600 rounded-2xl flex items-center justify-center text-xl mb-6 shadow-inner"><i class="fas fa-user-graduate"></i></div>
                    <p class="text-slate-400 text-[10px] font-black uppercase tracking-widest mb-1">Database Mahasiswa</p>
                    <h3 class="text-3xl font-black text-slate-800"><?= number_format($count_mhs) ?></h3>
                </div>
                <div class="bg-white p-6 rounded-[2.5rem] stat-card border border-slate-100 shadow-sm">
                    <div class="w-12 h-12 bg-amber-50 text-amber-600 rounded-2xl flex items-center justify-center text-xl mb-6 shadow-inner"><i class="fas fa-book-bookmark"></i></div>
                    <p class="text-slate-400 text-[10px] font-black uppercase tracking-widest mb-1">Total Tugas Anda</p>
                    <h3 class="text-3xl font-black text-slate-800"><?= number_format($count_tugas) ?></h3>
                </div>
                <div class="bg-white p-6 rounded-[2.5rem] stat-card border border-slate-100 shadow-sm">
                    <div class="w-12 h-12 bg-emerald-50 text-emerald-600 rounded-2xl flex items-center justify-center text-xl mb-6 shadow-inner"><i class="fas fa-clock-rotate-left"></i></div>
                    <p class="text-slate-400 text-[10px] font-black uppercase tracking-widest mb-1">Absensi Global</p>
                    <h3 class="text-3xl font-black text-slate-800"><?= number_format($count_absen_hari_ini) ?></h3>
                </div>
            </div>

            <section class="no-print">
                <div class="flex items-center gap-3 mb-6 px-2 leading-none">
                    <div class="w-8 h-[3px] bg-blue-600 rounded-full"></div>
                    <h3 class="text-sm font-black text-slate-800 uppercase tracking-[0.3em]">AGENDA MENGAJAR HARI INI</h3>
                </div>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                    <?php if (mysqli_num_rows($query_jadwal_dosen) > 0): ?>
                        <?php while($jd = mysqli_fetch_assoc($query_jadwal_dosen)): ?>
                        <div class="bg-white p-6 rounded-[2.5rem] border border-slate-100 shadow-sm flex justify-between items-center stat-card group">
                            <div class="min-w-0">
                                <span class="text-[9px] font-black text-blue-600 uppercase tracking-widest bg-blue-50 px-2 py-1 rounded-md italic"><?= $jd['hari'] ?></span>
                                <h4 class="font-extrabold text-slate-800 text-base mt-2 truncate leading-tight group-hover:text-blue-700 transition-colors uppercase"><?= htmlspecialchars($jd['mata_kuliah']) ?></h4>
                                <p class="text-[10px] text-slate-500 font-bold uppercase mt-2"><i class="fas fa-door-open mr-1"></i> Kelas: <?= $jd['kelas'] ?> • <?= $jd['ruangan'] ?? 'N/A' ?></p>
                            </div>
                            <div class="text-right border-l border-slate-50 pl-6 shrink-0">
                                <p class="text-sm font-black text-slate-900 mb-3 leading-none italic"><?= date('H:i', strtotime($jd['waktu_mulai'])) ?> WIB</p>
                                <?php if($jd['status_ajar'] !== 'Selesai'): ?>
                                    <a href="?selesai_ajar=<?= $jd['id_jadwal'] ?>" onclick="return confirm('Selesaikan sesi kelas ini?')" class="px-4 py-2 bg-rose-500 text-white text-[9px] font-black uppercase rounded-xl tap-effect shadow-lg shadow-rose-200 block transition-all hover:bg-rose-600">Selesai</a>
                                <?php else: ?>
                                    <span class="px-4 py-2 bg-emerald-100 text-emerald-600 text-[8px] font-black uppercase rounded-xl block italic border border-emerald-200">Terverifikasi</span>
                                <?php endif; ?>
                            </div>
                        </div>
                        <?php endwhile; ?>
                    <?php else: ?>
                        <div class="col-span-full py-10 text-center bg-slate-50 rounded-[2.5rem] border border-dashed border-slate-300 text-slate-400 font-bold italic tracking-widest uppercase text-[10px]">Tidak ada jadwal mengajar hari ini.</div>
                    <?php endif; ?>
                </div>
            </section>

            <section class="no-print pb-10">
                <div class="flex items-center gap-3 mb-6 px-2 leading-none">
                    <div class="w-8 h-[3px] bg-amber-500 rounded-full"></div>
                    <h3 class="text-sm font-black text-slate-800 uppercase tracking-[0.3em]">MANAJEMEN PERKULIAHAN</h3>
                </div>
                <div class="flex gap-4 overflow-x-auto no-scrollbar pb-6 lg:grid lg:grid-cols-5 lg:overflow-visible">
                    <a href="tugas_baru.php" class="min-w-[150px] bg-white p-6 rounded-[2.5rem] border border-slate-100 shadow-sm tap-effect text-center group hover:bg-blue-900 transition-all">
                        <div class="w-14 h-14 bg-blue-50 text-blue-600 rounded-2xl flex items-center justify-center mb-4 mx-auto group-hover:bg-white/20 group-hover:text-white font-bold shadow-inner"><i class="fas fa-file-signature text-xl"></i></div>
                        <h3 class="text-[10px] font-black text-slate-800 group-hover:text-white uppercase tracking-tighter">Post Tugas</h3>
                    </a>
                    <a href="buat_absen.php" class="min-w-[150px] bg-white p-6 rounded-[2.5rem] border border-slate-100 shadow-sm tap-effect text-center group hover:bg-emerald-600 transition-all">
                        <div class="w-14 h-14 bg-emerald-50 text-emerald-600 rounded-2xl flex items-center justify-center mb-4 mx-auto group-hover:bg-white/20 group-hover:text-white font-bold shadow-inner"><i class="fas fa-calendar-plus text-xl"></i></div>
                        <h3 class="text-[10px] font-black text-slate-800 group-hover:text-white uppercase tracking-tighter">Buka Absensi</h3>
                    </a>
                    <a href="diskusi.php" class="min-w-[150px] bg-white p-6 rounded-[2.5rem] border border-slate-100 shadow-sm tap-effect text-center group hover:bg-purple-600 transition-all">
                        <div class="w-14 h-14 bg-purple-50 text-purple-600 rounded-2xl flex items-center justify-center mb-4 mx-auto group-hover:bg-white/20 group-hover:text-white font-bold transition-all shadow-inner"><i class="fas fa-comments text-xl"></i></div>
                        <h3 class="text-[10px] font-black text-slate-800 group-hover:text-white uppercase tracking-tighter">Diskusi</h3>
                    </a>
                    <a href="lihat_tugas_masuk.php" class="min-w-[150px] bg-white p-6 rounded-[2.5rem] border border-slate-100 shadow-sm tap-effect text-center group hover:bg-rose-600 transition-all">
                        <div class="w-14 h-14 bg-rose-50 text-rose-500 rounded-2xl flex items-center justify-center mb-4 mx-auto group-hover:bg-white/20 group-hover:text-white font-bold transition-all shadow-inner"><i class="fas fa-inbox text-xl"></i></div>
                        <h3 class="text-[10px] font-black text-slate-800 group-hover:text-white uppercase tracking-tighter">Koreksi Tugas</h3>
                    </a>
                    <a href="rekap_absen.php" class="min-w-[150px] bg-white p-6 rounded-[2.5rem] border border-slate-100 shadow-sm tap-effect text-center group hover:bg-slate-800 transition-all">
                        <div class="w-14 h-14 bg-indigo-50 text-indigo-600 rounded-2xl flex items-center justify-center mb-4 mx-auto group-hover:bg-white/20 group-hover:text-white font-bold shadow-inner">
                            <i class="fas fa-file-medical text-xl"></i>
                        </div>
                        <h3 class="text-[10px] font-black text-slate-800 group-hover:text-white uppercase tracking-tighter">Rekap Absen</h3>
                    </a>
                </div>
            </section>
        </div>

        <footer class="mt-auto p-10 text-center text-slate-400 text-[9px] font-black uppercase tracking-[0.4em] hidden lg:block no-print">
            &copy; <?= date('Y') ?> STMIK IKMI CIREBON | PORTAL KAMPUS MERDEKA v3.2
        </footer>
    </main>

    <nav class="lg:hidden fixed bottom-6 left-6 right-6 h-20 bg-white/80 backdrop-blur-xl border border-white/20 rounded-[2.5rem] shadow-2xl safe-area-bottom z-50 px-8 no-print">
        <div class="flex justify-between items-center h-full">
            <a href="dashboard_dosen.php" class="flex flex-col items-center text-blue-600 tap-effect">
                <i class="fas fa-house-chimney text-xl leading-none"></i>
                <span class="text-[8px] font-black uppercase mt-1.5 tracking-tighter">Home</span>
            </a>
            <a href="buat_absen.php" class="flex flex-col items-center text-slate-400 tap-effect">
                <i class="fas fa-calendar-check text-xl leading-none"></i>
                <span class="text-[8px] font-black uppercase mt-1.5 tracking-tighter">Absen</span>
            </a>
            <div class="relative -mt-16">
                <a href="tugas_baru.php" class="bg-blue-800 w-16 h-16 rounded-[1.8rem] flex items-center justify-center shadow-2xl shadow-blue-300 border-4 border-white tap-effect transition-transform scale-110">
                    <i class="fas fa-plus text-white text-2xl leading-none"></i>
                </a>
            </div>
            <a href="lihat_tugas_masuk.php" class="flex flex-col items-center text-slate-400 tap-effect">
                <i class="fas fa-inbox text-xl leading-none"></i>
                <span class="text-[8px] font-black uppercase mt-1.5 tracking-tighter">Review</span>
            </a>
            <a href="../auth.php?logout=true" class="flex flex-col items-center text-rose-50 tap-effect">
                <div class="w-8 h-8 bg-rose-500 rounded-lg flex items-center justify-center text-white">
                    <i class="fas fa-power-off text-xs"></i>
                </div>
            </a>
        </div>
    </nav>
</body>
</html>