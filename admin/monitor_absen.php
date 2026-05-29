<?php
session_start();
include '../config/db_koneksi.php';

if (!isset($_SESSION['user_id']) || ($_SESSION['role'] !== 'dosen' && $_SESSION['role'] !== 'admin')) { 
    header('Location: ../index.php'); 
    exit(); 
}

$dosen_nama = $_SESSION['username'];
$pert_filter = isset($_GET['pertemuan']) ? (int)$_GET['pertemuan'] : 1;
$tgl_filter = isset($_GET['tanggal']) ? $_GET['tanggal'] : date('Y-m-d');

// --- 1. AMBIL DAFTAR MATKUL UNTUK DROPDOWN ---
$query_list_matkul = mysqli_query($koneksi, "SELECT DISTINCT matkul FROM absensi WHERE nama_dosen = '$dosen_nama' ORDER BY matkul ASC");
$filter_matkul = $_GET['matkul'] ?? '';

// PERBAIKAN DI SINI: Mengganti ORDER BY id menjadi ORDER BY tanggal, waktu
if (empty($filter_matkul)) {
    $cek_matkul = mysqli_query($koneksi, "SELECT matkul FROM absensi WHERE nama_dosen = '$dosen_nama' ORDER BY tanggal DESC, waktu DESC LIMIT 1");
    $res_cek = mysqli_fetch_assoc($cek_matkul);
    $filter_matkul = $res_cek['matkul'] ?? 'Mata Kuliah Belum Terdata';
}

// --- 2. QUERY REKAP KEHADIRAN (SINKRON DENGAN MATKUL) ---
$sql_rekap_matkul = "SELECT 
                        m.nim, 
                        m.nama, 
                        COUNT(CASE WHEN a.keterangan = 'Hadir' THEN 1 END) as total_h,
                        COUNT(CASE WHEN a.keterangan = 'Izin' THEN 1 END) as total_i,
                        COUNT(CASE WHEN a.keterangan = 'Sakit' THEN 1 END) as total_s,
                        (14 - COUNT(CASE WHEN a.keterangan IN ('Hadir', 'Izin', 'Sakit') THEN 1 END)) as total_a
                    FROM mahasiswa m
                    LEFT JOIN absensi a ON m.nim = a.mhs_id AND a.matkul = '" . mysqli_real_escape_string($koneksi, $filter_matkul) . "'
                    GROUP BY m.nim, m.nama
                    ORDER BY m.nama ASC";
$res_rekap_matkul = mysqli_query($koneksi, $sql_rekap_matkul);
$total_mhs_terdaftar = mysqli_num_rows($res_rekap_matkul);

// --- 3. DATA UNTUK GRAFIK (STATISTIK SESI HARIAN) ---
$query_detail = mysqli_query($koneksi, "SELECT keterangan FROM absensi WHERE pertemuan = '$pert_filter' AND tanggal = '$tgl_filter' AND matkul = '" . mysqli_real_escape_string($koneksi, $filter_matkul) . "'");
$total_h = 0; $total_i = 0; $total_s = 0; $total_a = 0;
while($row = mysqli_fetch_assoc($query_detail)) {
    if($row['keterangan'] == 'Hadir') $total_h++;
    elseif($row['keterangan'] == 'Izin') $total_i++;
    elseif($row['keterangan'] == 'Sakit') $total_s++;
    else $total_a++;
}

$total_a = max(0, $total_mhs_terdaftar - ($total_h + $total_i + $total_s));
$persen_hadir = $total_mhs_terdaftar > 0 ? round(($total_h / $total_mhs_terdaftar) * 100) : 0;
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Rekap Matakuliah - IKMI Cerdas</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;600;700;800&display=swap');
        body { font-family: 'Plus Jakarta Sans', sans-serif; background-color: #f8fafc; }
        .tab-active { background: #1e3a8a; color: white; shadow: 0 10px 15px -3px rgba(30,58,138,0.3); }
        .bento-card { background: white; border-radius: 2rem; border: 1px solid #fff; box-shadow: 0 4px 6px -1px rgb(0 0 0 / 0.05); }
        @media print { .no-print { display: none !important; } }
    </style>
</head>
<body class="pb-10">

    <nav class="bg-white/80 backdrop-blur-md sticky top-0 z-50 border-b px-6 py-4 flex items-center justify-between no-print">
        <div class="flex items-center gap-4">
            <a href="dashboard_dosen.php" class="w-10 h-10 flex items-center justify-center bg-slate-100 rounded-xl text-blue-900 active:scale-95 transition-all">
                <i class="fas fa-arrow-left"></i>
            </a>
            <h1 class="font-extrabold text-slate-900 text-lg uppercase tracking-tight">Monitoring Analytics</h1>
        </div>
        <button onclick="window.print()" class="bg-blue-600 text-white px-5 py-2.5 rounded-xl text-xs font-bold shadow-lg hover:bg-blue-700 active:scale-95">
            <i class="fas fa-print mr-2"></i> CETAK LAPORAN
        </button>
    </nav>

    <main class="max-w-7xl mx-auto p-5 space-y-6 no-print">
        
        <div class="bento-card p-6 border-blue-100 bg-blue-50/30">
            <form method="GET" id="form-matkul" class="flex flex-col md:flex-row items-center gap-4">
                <div class="flex-1 w-full text-left">
                    <label class="text-[10px] font-black text-blue-900 uppercase tracking-widest ml-2 mb-2 block">Pilih Mata Kuliah :</label>
                    <select name="matkul" onchange="this.form.submit()" class="w-full px-6 py-4 bg-white border-2 border-blue-100 rounded-2xl font-bold text-sm outline-none focus:border-blue-600 appearance-none cursor-pointer shadow-sm">
                        <?php while($mk = mysqli_fetch_assoc($query_list_matkul)): ?>
                            <option value="<?= $mk['matkul'] ?>" <?= ($filter_matkul == $mk['matkul']) ? 'selected' : '' ?>><?= $mk['matkul'] ?></option>
                        <?php endwhile; ?>
                    </select>
                </div>
                <input type="hidden" name="pertemuan" value="<?= $pert_filter ?>">
                <input type="hidden" name="tanggal" value="<?= $tgl_filter ?>">
            </form>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
            <div class="lg:col-span-2 bento-card p-8 shadow-sm">
                <h3 class="text-xs font-black text-slate-400 uppercase tracking-widest mb-4">Statistik Kehadiran Sesi</h3>
                <div class="h-64"><canvas id="barChart"></canvas></div>
            </div>
            <div class="bento-card p-8 shadow-sm flex flex-col items-center justify-center text-center relative">
                <h3 class="text-xs font-black text-slate-400 uppercase tracking-widest mb-6">Ratio Kehadiran</h3>
                <div class="w-full h-48">
                    <canvas id="doughnutChart"></canvas>
                </div>
                <div class="absolute mt-6">
                    <span class="text-3xl font-black text-slate-800"><?= $persen_hadir ?>%</span>
                </div>
            </div>
        </div>

        <div class="bg-slate-200/50 p-1.5 rounded-full flex gap-2 w-fit mx-auto border border-slate-200">
            <button onclick="switchTab('rekap')" id="btn-rekap" class="px-10 py-3 text-[10px] font-black uppercase tracking-widest rounded-full transition-all tab-active">Rekap Matakuliah</button>
            <button onclick="switchTab('filter')" id="btn-filter" class="px-10 py-3 text-[10px] font-black uppercase tracking-widest rounded-full transition-all text-slate-500">Filter Sesi</button>
        </div>

        <div id="tab-rekap" class="space-y-6">
            <div class="bento-card overflow-hidden">
                <table class="w-full text-left">
                    <thead class="bg-slate-50 text-[10px] font-black text-slate-400 uppercase tracking-widest">
                        <tr>
                            <th class="p-6">Mahasiswa</th>
                            <th class="p-6 text-center text-emerald-600">Hadir</th>
                            <th class="p-6 text-center text-amber-500">I/S</th>
                            <th class="p-6 text-center text-rose-500">Alpa</th>
                            <th class="p-6 text-right">Persentase</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-50 font-bold text-sm">
                        <?php mysqli_data_seek($res_rekap_matkul, 0); 
                              while($row = mysqli_fetch_assoc($res_rekap_matkul)): 
                              $persen = round(($row['total_h'] / 14) * 100); 
                        ?>
                        <tr class="hover:bg-slate-50 transition-colors">
                            <td class="p-6">
                                <span class="text-slate-800"><?= $row['nama'] ?></span>
                                <p class="text-[10px] font-mono text-slate-400 uppercase"><?= $row['nim'] ?></p>
                            </td>
                            <td class="p-6 text-center font-black text-emerald-600"><?= $row['total_h'] ?></td>
                            <td class="p-6 text-center text-slate-500"><?= ($row['total_i'] + $row['total_s']) ?></td>
                            <td class="p-6 text-center text-rose-500"><?= $row['total_a'] ?></td>
                            <td class="p-6 text-right">
                                <span class="px-3 py-1.5 rounded-lg text-[10px] font-black <?= ($persen < 75) ? 'bg-rose-50 text-rose-600' : 'bg-blue-50 text-blue-600' ?>">
                                    <?= $persen ?>%
                                </span>
                            </td>
                        </tr>
                        <?php endwhile; ?>
                    </tbody>
                </table>
            </div>
        </div>

        <div id="tab-filter" class="hidden space-y-6">
            <div class="bento-card p-8">
                <form method="GET" class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <input type="hidden" name="matkul" value="<?= $filter_matkul ?>">
                    <div class="space-y-2">
                        <label class="text-[10px] font-black text-slate-400 uppercase ml-2">Sesi Pertemuan</label>
                        <select name="pertemuan" onchange="this.form.submit()" class="w-full px-6 py-4 bg-slate-50 rounded-2xl font-bold text-sm outline-none">
                            <?php for($i=1; $i<=16; $i++) echo "<option value='$i' ".($pert_filter == $i ? 'selected' : '').">Sesi Ke-$i</option>"; ?>
                        </select>
                    </div>
                    <div class="space-y-2">
                        <label class="text-[10px] font-black text-slate-400 uppercase ml-2">Pilih Tanggal</label>
                        <input type="date" name="tanggal" value="<?= $tgl_filter ?>" onchange="this.form.submit()" class="w-full px-6 py-4 bg-slate-50 rounded-2xl font-bold text-sm outline-none">
                    </div>
                </form>
            </div>
        </div>
    </main>

    <script>
        // Chart Bar
        new Chart(document.getElementById('barChart'), {
            type: 'bar',
            data: {
                labels: ['HADIR', 'IZIN', 'SAKIT', 'ALPA'],
                datasets: [{
                    data: [<?= $total_h ?>, <?= $total_i ?>, <?= $total_s ?>, <?= $total_a ?>],
                    backgroundColor: ['#10b981', '#f59e0b', '#3b82f6', '#ef4444'],
                    borderRadius: 12, barThickness: 45
                }]
            },
            options: { responsive: true, maintainAspectRatio: false, plugins: { legend: { display: false } } }
        });

        // Chart Doughnut
        new Chart(document.getElementById('doughnutChart'), {
            type: 'doughnut',
            data: {
                labels: ['Hadir', 'Lainnya'],
                datasets: [{
                    data: [<?= $total_h ?>, <?= max(0, $total_mhs_terdaftar - $total_h) ?>],
                    backgroundColor: ['#1e3a8a', '#f1f5f9'],
                    borderWidth: 0, cutout: '85%'
                }]
            },
            options: { responsive: true, maintainAspectRatio: false, plugins: { legend: { display: false } } }
        });

        function switchTab(tab) {
            const rekap = document.getElementById('tab-rekap');
            const filter = document.getElementById('tab-filter');
            const btnRekap = document.getElementById('btn-rekap');
            const btnFilter = document.getElementById('btn-filter');

            if (tab === 'rekap') {
                rekap.classList.remove('hidden'); filter.classList.add('hidden');
                btnRekap.classList.add('tab-active'); btnFilter.classList.remove('tab-active');
                btnFilter.classList.add('text-slate-500');
            } else {
                filter.classList.remove('hidden'); rekap.classList.add('hidden');
                btnFilter.classList.add('tab-active'); btnRekap.classList.remove('tab-active');
                btnRekap.classList.add('text-slate-500');
            }
        }
    </script>
</body>
</html>