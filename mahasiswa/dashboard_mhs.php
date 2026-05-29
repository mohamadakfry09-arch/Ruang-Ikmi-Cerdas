<?php
session_start();
include '../config/db_koneksi.php';

// 1. PROTEKSI SESI (Wajib Login)
if (!isset($_SESSION['mhs_id'])) {
    header('Location: mahasiswa_login.php');
    exit();
}

// 2. AMBIL DATA DINAMIS MAHASISWA DARI DATABASE
$mhs_id = $_SESSION['mhs_id'];
$query_mhs = mysqli_query($koneksi, "SELECT * FROM mahasiswa WHERE id = '$mhs_id'");
$data = mysqli_fetch_assoc($query_mhs);

$mhs_nama     = $data['nama'] ?? $_SESSION['mhs_nama'];
$mhs_nim      = $data['nim']  ?? $_SESSION['mhs_nim'];
$mhs_jurusan  = $data['jurusan'] ?? 'Program Studi'; 
$mhs_kelas    = $data['kelas'] ?? 'Belum Diatur';
$mhs_foto     = $data['foto']; 

// --- 4. LOGIKA NOTIFIKASI TUGAS BARU (DINAMIS) ---
$query_notif_tugas = mysqli_query($koneksi, "
    SELECT COUNT(*) as total 
    FROM tugas t 
    LEFT JOIN tugas_kumpul tk ON t.id_tugas = tk.id_tugas AND tk.nim = '$mhs_nim'
    WHERE t.deadline >= NOW() 
    AND (tk.status IS NULL OR tk.status = 'Ditolak')
");
$data_notif = mysqli_fetch_assoc($query_notif_tugas);
$jumlah_tugas_baru = $data_notif['total'] ?? 0;

// Pengaturan Nama Hari Indonesia
$daftar_hari = [
    'Sunday' => 'Minggu', 'Monday' => 'Senin', 'Tuesday' => 'Selasa', 
    'Wednesday' => 'Rabu', 'Thursday' => 'Kamis', 'Friday' => 'Jumat', 'Saturday' => 'Sabtu'
];
$hari_ini_indo = $daftar_hari[date('l')];
$hari_besok_indo = $daftar_hari[date('l', strtotime('+1 day'))];

// --- 5. AMBIL DATA JADWAL HARI INI ---
$query_jadwal = mysqli_query($koneksi, "
    SELECT j.*, u.username as nama_dosen 
    FROM jadwal_kuliah j
    JOIN users u ON j.dosen_id = u.id_user
    WHERE j.kelas = '$mhs_kelas' AND j.hari = '$hari_ini_indo'
    ORDER BY waktu_mulai ASC
");

// --- 6. AMBIL DATA JADWAL BESOK (Fitur Pengingat) ---
$query_besok_mhs = mysqli_query($koneksi, "
    SELECT j.*, u.username as nama_dosen 
    FROM jadwal_kuliah j 
    JOIN users u ON j.dosen_id = u.id_user 
    WHERE j.kelas = '$mhs_kelas' AND j.hari = '$hari_besok_indo' 
    ORDER BY waktu_mulai ASC
");
$jumlah_jadwal_besok = mysqli_num_rows($query_besok_mhs);
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no, viewport-fit=cover">
    <title>IKMI CERDAS</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css">
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap');
        body { font-family: 'Plus Jakarta Sans', sans-serif; background-color: #f8fafc; }
        .bg-ikmi-gradient { background: linear-gradient(135deg, #1e3a8a 0%, #3b82f6 100%); }
        .ios-blur { background: rgba(255, 255, 255, 0.85); backdrop-filter: blur(20px); -webkit-backdrop-filter: blur(20px); }
        .tap-scale { transition: transform 0.2s ease; }
        .tap-scale:active { transform: scale(0.95); }
    </style>
</head>
<body class="text-slate-800 pb-24 lg:pb-8">

    <aside class="hidden lg:flex flex-col w-72 bg-slate-900 h-screen fixed left-0 top-0 text-white p-8 z-50">
        <div class="flex items-center gap-3 mb-10 border-b border-slate-800 pb-6">
            <img src="https://siakad.ikmi.ac.id/images/logo-avatar.png" class="w-10 h-10 bg-white rounded-xl p-1">
            <div>
                <p class="font-black text-blue-400 leading-none">STMIK IKMI CIREBON</p>
                <p class="text-[10px] text-slate-500 font-bold uppercase tracking-widest mt-1">Ikmi_Cerdas</p>
            </div>
        </div>
        <nav class="space-y-3 flex-1 font-bold text-xs uppercase tracking-widest">
            <a href="dashboard_mhs.php" class="flex items-center gap-4 bg-blue-600 text-white px-5 py-4 rounded-2xl transition-all shadow-lg shadow-blue-900/20"><i class="fas fa-home"></i> Dashboard</a>
            <a href="absensi.php" class="flex items-center gap-4 text-slate-400 hover:text-white hover:bg-slate-800 px-5 py-4 rounded-2xl transition-all"><i class="fas fa-calendar-check"></i> Absensi</a>
            <a href="upload_tugas.php" class="flex items-center gap-4 text-slate-400 hover:text-white hover:bg-slate-800 px-5 py-4 rounded-2xl transition-all"><i class="fas fa-tasks"></i> Tugas Kuliah</a>
        </nav>
        <div class="pt-6 border-t border-slate-800">
            <a href="javascript:void(0)" onclick="openLogoutModal()" class="flex items-center gap-4 text-rose-400 hover:bg-rose-500/10 px-5 py-3 rounded-2xl font-bold transition-all"><i class="fas fa-power-off"></i> Logout</a>
        </div>
    </aside>

    <nav class="ios-blur sticky top-0 z-40 lg:ml-72 border-b border-slate-200">
        <div class="max-w-7xl mx-auto px-6 h-16 flex justify-between items-center">
            <div class="flex items-center gap-3">
                <div class="lg:hidden w-10 h-10 bg-white border border-slate-200 rounded-xl p-1">
                    <img src="https://siakad.ikmi.ac.id/images/logo-avatar.png" class="w-full h-full object-contain">
                </div>
                <h1 class="text-lg font-black text-slate-900 tracking-tight leading-none uppercase">IKMI<span class="text-blue-600 italic">_CERDAS</span></h1>
            </div>
            <div class="flex items-center gap-3">
                <a href="edit_profil.php" class="w-10 h-10 rounded-2xl overflow-hidden border-2 border-white shadow-lg tap-scale block">
                    <?php if (!empty($mhs_foto) && file_exists("../uploads_profile/" . $mhs_foto)): ?>
                        <img src="../uploads_profile/<?= $mhs_foto ?>?t=<?= time() ?>" class="w-full h-full object-cover">
                    <?php else: ?>
                        <div class="w-full h-full bg-blue-600 flex items-center justify-center text-white font-black text-xs"><?= strtoupper(substr($mhs_nama, 0, 1)) ?></div>
                    <?php endif; ?>
                </a>
            </div>
        </div>
    </nav>

    <main class="lg:ml-72 p-5 lg:p-10 max-w-7xl mx-auto space-y-8">
        <section class="bg-ikmi-gradient rounded-[2.5rem] p-8 text-white relative overflow-hidden shadow-2xl shadow-blue-200">
            <div class="relative z-10 lg:w-2/3">
                <div class="flex flex-wrap items-center gap-2 mb-6">
                    <span class="bg-amber-400 text-blue-900 text-[9px] font-black uppercase px-3 py-1 rounded-full tracking-widest shadow-sm flex items-center gap-1"><i class="fas fa-star text-[7px]"></i> Kampus Merdeka</span>
                    <span class="bg-white/20 text-white text-[9px] font-extrabold px-3 py-1 rounded-full uppercase border border-white/20 backdrop-blur-md tracking-wider">
                        <i class="fas fa-graduation-cap mr-1"></i> <?= htmlspecialchars($mhs_jurusan) ?> <span class="mx-1 text-blue-200 opacity-50">|</span> KELAS: <?= htmlspecialchars($mhs_kelas) ?>
                    </span>
                </div>
                <div class="text-white">
                    <p class="text-xs font-medium opacity-80 uppercase tracking-[0.2em] mb-1">Selamat Datang,</p>
                    <h2 class="text-3xl font-black tracking-tight uppercase italic mb-2"><?= htmlspecialchars($mhs_nama) ?>!👋</h2>
                    <p class="text-blue-100/80 text-sm font-medium">Jangan lupa istirahat yang cukup untuk perkuliahan besok.</p>
                </div>
            </div>
            <i class="fas fa-university absolute -right-8 -bottom-8 text-[14rem] opacity-10 rotate-12"></i>
        </section>

        <?php if($jumlah_jadwal_besok > 0): ?>
        <section class="bg-amber-50 border border-amber-100 p-6 rounded-[2.5rem] flex flex-col md:flex-row items-start md:items-center gap-5 shadow-sm">
            <div class="w-14 h-14 bg-amber-500 text-white rounded-2xl flex items-center justify-center text-xl shadow-lg shadow-amber-200 animate-pulse shrink-0"><i class="fas fa-bell"></i></div>
            <div class="flex-1 min-w-0">
                <p class="text-[10px] font-black text-amber-600 uppercase tracking-widest leading-none mb-1">Pengingat Besok</p>
                <h4 class="text-sm font-bold text-slate-800 leading-tight">Kamu punya <?= $jumlah_jadwal_besok ?> mata kuliah untuk hari <?= $hari_besok_indo ?>:</h4>
                <div class="flex flex-wrap gap-2 mt-3">
                    <?php mysqli_data_seek($query_besok_mhs, 0); while($bm = mysqli_fetch_assoc($query_besok_mhs)): ?>
                        <span class="bg-white border border-amber-200 text-slate-700 px-3 py-1.5 rounded-xl text-[10px] font-bold shadow-sm flex items-center gap-2">
                            <span class="w-1.5 h-1.5 bg-amber-400 rounded-full"></span><?= htmlspecialchars($bm['mata_kuliah']) ?>
                        </span>
                    <?php endwhile; ?>
                </div>
            </div>
        </section>
        <?php endif; ?>

        <div class="grid grid-cols-1 lg:grid-cols-12 gap-8">
            <div class="lg:col-span-8 space-y-8">
                <section class="bg-white rounded-[2.5rem] shadow-sm border border-slate-200 overflow-hidden">
                    <div class="px-6 py-5 border-b border-slate-100 bg-slate-50/50 flex justify-between items-center">
                        <h3 class="font-black text-slate-800 text-xs uppercase tracking-widest flex items-center gap-3"><i class="fas fa-calendar-day text-blue-600"></i> Jadwal Hari Ini (<?= $hari_ini_indo ?>)</h3>
                        <span class="text-[10px] font-bold text-slate-400"><?= date('d F Y') ?></span>
                    </div>
                    <div class="divide-y divide-slate-50">
                        <?php if (mysqli_num_rows($query_jadwal) > 0): ?>
                            <?php while($j = mysqli_fetch_assoc($query_jadwal)): ?>
                            <div class="p-6 flex items-center gap-6 hover:bg-blue-50/30 transition-all group <?= ($j['status_ajar'] == 'Selesai') ? 'opacity-50' : '' ?>">
                                <div class="text-center shrink-0 border-r border-slate-100 pr-6 min-w-[85px]">
                                    <p class="text-lg font-black text-blue-900 leading-none"><?= date('H:i', strtotime($j['waktu_mulai'])) ?></p>
                                    <p class="text-[9px] font-bold text-slate-400 mt-2 uppercase italic leading-none">WIB</p>
                                </div>
                                <div class="flex-1 min-w-0">
                                    <h4 class="font-extrabold text-slate-800 text-sm lg:text-base leading-tight truncate uppercase group-hover:text-blue-700"><?= htmlspecialchars($j['mata_kuliah']) ?></h4>
                                    <p class="text-[11px] text-slate-500 font-medium mt-2"><i class="fas fa-chalkboard-user text-blue-400 mr-1"></i> <?= htmlspecialchars($j['nama_dosen']) ?></p>
                                </div>
                            </div>
                            <?php endwhile; ?>
                        <?php else: ?>
                            <div class="p-12 text-center text-slate-400 italic">Tidak ada perkuliahan hari ini.</div>
                        <?php endif; ?>
                    </div>
                </section>
            </div>

            <div class="lg:col-span-4 space-y-8">
                <section class="bg-white rounded-[2.5rem] shadow-sm border border-slate-200 p-6">
                    <h3 class="font-black text-slate-800 text-[10px] uppercase tracking-[0.2em] mb-6">Menu</h3>
                    <div class="grid grid-cols-2 gap-4"> 
                        <a href="daftar_mahasiswa.php" class="flex items-center gap-4 p-5 bg-blue-50 rounded-[2rem] border border-blue-100 tap-scale col-span-2 group">
                            <div class="w-12 h-12 bg-white text-blue-600 rounded-2xl flex items-center justify-center shadow-sm"><i class="fas fa-users-viewfinder text-xl"></i></div>
                            <span class="text-[11px] font-black text-blue-900 uppercase">Daftar Mahasiswa</span>
                        </a>
                        <a href="absensi.php" class="flex flex-col items-center gap-2 p-4 bg-emerald-50 rounded-3xl border border-emerald-100 tap-scale">
                            <span class="w-10 h-10 bg-emerald-600 text-white rounded-xl flex items-center justify-center shadow-md"><i class="fas fa-fingerprint text-lg"></i></span>
                            <span class="text-[9px] font-black text-emerald-800 uppercase">Absensi</span>
                        </a>
                        <a href="upload_tugas.php" class="relative flex flex-col items-center gap-2 p-4 bg-rose-50 rounded-3xl border border-rose-100 tap-scale group">
                            <?php if($jumlah_tugas_baru > 0): ?><span class="absolute -top-1 -right-1 w-5 h-5 bg-rose-600 text-white text-[9px] font-black rounded-full flex items-center justify-center shadow-lg border-2 border-white"><?= $jumlah_tugas_baru ?></span><?php endif; ?>
                            <span class="w-10 h-10 bg-rose-600 text-white rounded-xl flex items-center justify-center shadow-md"><i class="fas fa-tasks text-lg"></i></span>
                            <span class="text-[9px] font-black text-rose-800 uppercase">Tugas</span>
                        </a>
                        <a href="nilai.php" class="flex flex-col items-center gap-2 p-4 bg-amber-50 rounded-3xl border border-amber-100 tap-scale">
                            <span class="w-10 h-10 bg-amber-500 text-white rounded-xl flex items-center justify-center shadow-md"><i class="fas fa-award text-lg"></i></span>
                            <span class="text-[9px] font-black text-amber-800 uppercase">Nilai</span>
                        </a>
                        <a href="diskusi.php" class="flex flex-col items-center gap-2 p-4 bg-purple-50 rounded-3xl border border-purple-100 tap-scale">
                            <span class="w-10 h-10 bg-purple-600 text-white rounded-xl flex items-center justify-center shadow-md"><i class="fas fa-comments text-lg"></i></span>
                            <span class="text-[9px] font-black text-purple-800 uppercase">Diskusi</span>
                        </a>
                    </div>
                </section>

                <section class="bg-white rounded-[2.5rem] shadow-sm border border-slate-200 overflow-hidden">
                    <div class="px-6 py-4 bg-slate-900 text-white flex justify-between items-center"><h3 class="font-black text-[10px] uppercase tracking-widest">Tugas Menunggu</h3><i class="fas fa-clock text-amber-400 animate-pulse"></i></div>
                    <div class="p-6 space-y-4">
                        <?php
                        $q_list = mysqli_query($koneksi, "SELECT t.* FROM tugas t LEFT JOIN tugas_kumpul tk ON t.id_tugas = tk.id_tugas AND tk.nim = '$mhs_nim' WHERE t.deadline >= NOW() AND tk.status IS NULL ORDER BY t.deadline ASC LIMIT 3");
                        if(mysqli_num_rows($q_list) > 0): while($t = mysqli_fetch_assoc($q_list)): ?>
                            <div class="p-4 bg-slate-50 rounded-2xl border border-slate-100 group transition-all hover:border-blue-400">
                                <p class="text-[8px] font-black text-indigo-600 uppercase"><?= $t['mata_kuliah'] ?></p>
                                <h4 class="text-xs font-bold text-slate-800 mt-1"><?= $t['judul'] ?></h4>
                                <div class="mt-3 flex items-center justify-between">
                                    <span class="text-[8px] text-rose-500 font-bold"><i class="far fa-hourglass mr-1"></i><?= date('d M', strtotime($t['deadline'])) ?></span>
                                    <a href="upload_tugas.php" class="text-[9px] font-black bg-white text-blue-600 px-3 py-1 rounded shadow-sm border uppercase">Kirim</a>
                                </div>
                            </div>
                        <?php endwhile; else: ?><p class="text-[10px] text-slate-400 text-center italic py-4">Tidak ada tugas baru </p><?php endif; ?>
                    </div>
                </section>
            </div>
        </div>
    </main>

    <nav class="lg:hidden fixed bottom-6 left-6 right-6 h-20 bg-white/80 backdrop-blur-xl border border-white/20 rounded-[2.5rem] shadow-2xl z-50 px-8 flex justify-around items-center">
        <a href="dashboard_mhs.php" class="flex flex-col items-center gap-1 text-blue-600 tap-scale"><i class="fas fa-house-user text-xl"></i><span class="text-[8px] font-black uppercase mt-1">Home</span></a>
        <a href="absensi.php" class="flex flex-col items-center gap-1 text-slate-400 tap-scale"><i class="fas fa-calendar-check text-xl"></i><span class="text-[8px] font-black uppercase mt-1">Absen</span></a>
        <a href="upload_tugas.php" class="flex flex-col items-center gap-1 text-slate-400 tap-scale relative"><?php if($jumlah_tugas_baru > 0): ?><span class="absolute -top-1 -right-1 w-2 h-2 bg-rose-500 rounded-full border border-white"></span><?php endif; ?><i class="fas fa-tasks text-xl"></i><span class="text-[8px] font-black uppercase mt-1">Tugas</span></a>
        <a href="javascript:void(0)" onclick="openLogoutModal()" class="flex flex-col items-center gap-1 text-rose-500 tap-scale">
            <i class="fas fa-power-off text-xl"></i>
            <span class="text-[8px] font-black uppercase mt-1">Exit</span>
        </a>
    </nav>

    <div id="logoutModal" class="fixed inset-0 z-[100] flex items-center justify-center hidden">
        <div class="absolute inset-0 bg-slate-900/40 backdrop-blur-sm animate__animated animate__fadeIn"></div>
        <div id="modalContent" class="relative bg-white w-[85%] max-w-sm rounded-[2.5rem] p-8 shadow-2xl border border-white text-center">
            <div class="w-20 h-20 bg-rose-50 text-rose-500 rounded-3xl flex items-center justify-center text-3xl mx-auto mb-6 shadow-inner"><i class="fas fa-power-off"></i></div>
            <h3 class="text-xl font-extrabold text-slate-800 mb-2">Konfirmasi Keluar</h3>
            <p class="text-slate-500 text-sm mb-8 leading-relaxed">Apakah Anda yakin ingin mengakhiri sesi akademik ini sekarang?</p>
            <div class="grid grid-cols-2 gap-3">
                <button onclick="closeLogoutModal()" class="py-4 bg-slate-100 text-slate-600 rounded-2xl font-bold text-xs uppercase tracking-widest hover:bg-slate-200 transition active:scale-95">Batal</button>
                <a href="../process_auth_mhs.php?logout_mhs=1" class="py-4 bg-rose-500 text-white rounded-2xl font-bold text-xs uppercase tracking-widest shadow-lg shadow-rose-200 hover:bg-rose-600 transition active:scale-95 flex items-center justify-center text-center">Keluar</a>
            </div>
        </div>
    </div>

    <script>
        function openLogoutModal() {
            const modal = document.getElementById('logoutModal');
            const content = document.getElementById('modalContent');
            modal.classList.remove('hidden');
            content.classList.add('animate__zoomIn');
            document.body.style.overflow = 'hidden';
        }

        function closeLogoutModal() {
            const modal = document.getElementById('logoutModal');
            const content = document.getElementById('modalContent');
            content.classList.replace('animate__zoomIn', 'animate__zoomOut');
            
            setTimeout(() => {
                modal.classList.add('hidden');
                content.classList.replace('animate__zoomOut', 'animate__zoomIn');
                document.body.style.overflow = 'auto';
            }, 200);
        }
    </script>
</body>
</html>