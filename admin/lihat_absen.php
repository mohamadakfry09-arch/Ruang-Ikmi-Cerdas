<?php
// admin/lihat_absen.php
session_start();
include '../config/db_koneksi.php';

// 1. Proteksi halaman
if (!isset($_SESSION['user_id']) || !in_array($_SESSION['role'], ['admin', 'dosen'])) {
    header('Location: ../index.php');
    exit();
}

// 2. Logika Filter Waktu Berdasarkan URL Parameter
$filter = isset($_GET['filter']) ? $_GET['filter'] : 'semua';
$where_clause = "";

switch ($filter) {
    case 'hari_ini':
        $where_clause = " WHERE a.tanggal = CURDATE()";
        break;
    case 'pekan_ini':
        $where_clause = " WHERE YEARWEEK(a.tanggal, 1) = YEARWEEK(CURDATE(), 1)";
        break;
    case 'pekan_lalu':
        $where_clause = " WHERE YEARWEEK(a.tanggal, 1) = YEARWEEK(CURDATE() - INTERVAL 1 WEEK, 1)";
        break;
}

// 3. Query Ambil Data
$query = "SELECT a.*, m.nama AS nama_mhs, m.nim AS nim_mhs 
          FROM absensi a 
          JOIN mahasiswa m ON a.mhs_id = m.id 
          $where_clause
          ORDER BY a.tanggal DESC, a.waktu DESC";

$result = mysqli_query($koneksi, $query);

// 4. Statistik Singkat untuk Dashboard Header
$total_rows = mysqli_num_rows($result);
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, viewport-fit=cover">
    <title>Presensi Kuliah - STMIK IKMI CIREBON</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap');
        body { font-family: 'Plus Jakarta Sans', sans-serif; background: #f1f5f9; color: #1e293b; }
        
        .glass-nav { 
            background: rgba(255, 255, 255, 0.85); 
            backdrop-filter: blur(15px); 
            -webkit-backdrop-filter: blur(15px); 
            border-bottom: 1px solid rgba(226, 232, 240, 0.8);
        }

        .tab-active { 
            background: #1e3a8a; 
            color: white !important; 
            box-shadow: 0 10px 15px -3px rgba(30, 58, 138, 0.3);
        }

        .tap-scale { transition: transform 0.2s ease; }
        .tap-scale:active { transform: scale(0.95); }

        @media print {
            .no-print { display: none !important; }
            body { background: white; }
            .print-area { display: block !important; width: 100%; }
            .card-shadow { box-shadow: none !important; border: 1px solid #e2e8f0 !important; }
        }
    </style>
</head>
<body class="min-h-screen pb-24">

    <nav class="glass-nav sticky top-0 z-50 px-6 py-4 flex items-center justify-between safe-top no-print">
        <div class="flex items-center gap-4">
            <a href="dashboard_<?= $_SESSION['role'] ?>.php" class="w-10 h-10 bg-white border border-slate-200 rounded-2xl flex items-center justify-center text-slate-500 tap-scale shadow-sm">
                <i class="fas fa-arrow-left text-sm"></i>
            </a>
            <div>
                <h1 class="text-sm font-black text-slate-900 leading-tight uppercase tracking-tight">Presensi Mahasiswa</h1>
                <p class="text-[10px] text-blue-600 font-bold uppercase tracking-widest mt-0.5">IKMI_CERDAS</p>
            </div>
        </div>
        <button onclick="window.print()" class="w-10 h-10 bg-indigo-50 text-indigo-600 rounded-2xl flex items-center justify-center tap-scale">
            <i class="fas fa-print"></i>
        </button>
    </nav>

    <main class="max-w-6xl mx-auto p-5 lg:p-10">
        
        <div class="flex gap-2 overflow-x-auto no-scrollbar mb-8 pb-1 no-print">
            <?php
            $tabs = [
                'semua' => 'Semua',
                'hari_ini' => 'Hari Ini',
                'pekan_ini' => 'Pekan Ini',
                'pekan_lalu' => 'Pekan Lalu'
            ];
            foreach ($tabs as $key => $label):
                $isActive = ($filter == $key);
                $class = $isActive ? 'tab-active' : 'bg-white text-slate-400 border border-slate-100';
            ?>
            <a href="?filter=<?= $key ?>" class="px-6 py-3 rounded-2xl text-[11px] font-black uppercase tracking-widest whitespace-nowrap tap-scale <?= $class ?>">
                <?= $label ?>
            </a>
            <?php endforeach; ?>
        </div>

        <div class="hidden print:block text-center mb-8 border-b-2 border-slate-900 pb-4">
            <h1 class="text-2xl font-black uppercase">Rekapitulasi Presensi Mahasiswa</h1>
            <p class="text-sm font-bold">STMIK IKMI CIREBON</p>
            <p class="text-xs uppercase mt-1">Periode: <?= str_replace('_', ' ', $filter) ?> | Total: <?= $total_rows ?> Data</p>
        </div>

        <div class="bg-white rounded-[2.5rem] shadow-sm border border-slate-100 overflow-hidden card-shadow">
            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse">
                    <thead>
                        <tr class="bg-slate-50/50 border-b border-slate-100 text-[10px] font-black text-slate-400 uppercase tracking-widest">
                            <th class="px-8 py-5">Mahasiswa</th>
                            <th class="px-8 py-5">Sesi / Dosen</th>
                            <th class="px-8 py-5">Waktu Record</th>
                            <th class="px-8 py-5 text-center">Status</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-50">
                        <?php if($total_rows > 0): ?>
                        <?php while($row = mysqli_fetch_assoc($result)): 
                            $status = $row['keterangan']; 
                            $status_style = match($status) {
                                'Hadir' => 'bg-emerald-100 text-emerald-700 border-emerald-200',
                                'Izin' => 'bg-amber-100 text-amber-700 border-amber-200',
                                'Sakit' => 'bg-blue-100 text-blue-700 border-blue-200',
                                'Alpa' => 'bg-rose-100 text-rose-700 border-rose-200',
                                default => 'bg-slate-100 text-slate-700 border-slate-200'
                            };
                        ?>
                        <tr class="hover:bg-slate-50/80 transition-colors">
                            <td class="px-8 py-5">
                                <div class="flex items-center gap-4">
                                    <div class="w-10 h-10 bg-slate-100 text-indigo-600 rounded-xl flex items-center justify-center font-black text-xs print:hidden">
                                        <?= strtoupper(substr($row['nama_mhs'], 0, 1)) ?>
                                    </div>
                                    <div>
                                        <p class="font-extrabold text-slate-800 text-sm uppercase tracking-tight"><?= htmlspecialchars($row['nama_mhs']) ?></p>
                                        <p class="text-[10px] font-mono font-bold text-slate-400"><?= htmlspecialchars($row['nim_mhs']) ?></p>
                                    </div>
                                </div>
                            </td>
                            <td class="px-8 py-5">
                                <p class="text-xs font-black text-indigo-600 uppercase tracking-wider">Sesi <?= $row['pertemuan'] ?></p>
                                <p class="text-[10px] text-slate-500 font-bold uppercase mt-1 italic"><?= htmlspecialchars($row['nama_dosen']) ?></p>
                            </td>
                            <td class="px-8 py-5">
                                <p class="text-xs font-extrabold text-slate-700"><?= date('d M Y', strtotime($row['tanggal'])) ?></p>
                                <p class="text-[10px] text-slate-400 font-medium mt-1 leading-none italic"><?= $row['waktu'] ?> WIB</p>
                            </td>
                            <td class="px-8 py-5 text-center">
                                <span class="px-4 py-1.5 rounded-full text-[9px] font-black uppercase tracking-tighter border <?= $status_style ?>">
                                    <?= $status ?>
                                </span>
                            </td>
                        </tr>
                        <?php endwhile; ?>
                        <?php else: ?>
                        <tr>
                            <td colspan="4" class="py-20 text-center">
                                <div class="opacity-20 mb-4"><i class="fas fa-folder-open text-5xl"></i></div>
                                <p class="text-slate-400 font-bold uppercase tracking-widest text-xs">Belum ada data terekam</p>
                            </td>
                        </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </main>

    <nav class="lg:hidden fixed bottom-6 left-6 right-6 h-20 bg-white/80 backdrop-blur-xl border border-white/20 rounded-[2.5rem] shadow-2xl safe-area-bottom z-50 px-8 no-print">
        <div class="flex justify-between items-center h-full text-slate-400">
            <a href="dashboard_<?= $_SESSION['role'] ?>.php" class="tap-scale"><i class="fas fa-house-chimney text-xl"></i></a>
            <a href="daftar_mahasiswa.php" class="tap-scale"><i class="fas fa-users text-xl"></i></a>
            <div class="relative -mt-16">
                <a href="buat_absen.php" class="w-16 h-16 bg-slate-900 rounded-3xl flex items-center justify-center text-white shadow-xl border-4 border-white tap-scale">
                    <i class="fas fa-plus text-2xl"></i>
                </a>
            </div>
            <a href="lihat_absen.php" class="text-blue-600 tap-scale"><i class="fas fa-calendar-check text-xl"></i></a>
            <a href="../auth.php?logout=true" class="text-rose-400 tap-scale"><i class="fas fa-power-off text-xl"></i></a>
        </div>
    </nav>

</body>
</html>