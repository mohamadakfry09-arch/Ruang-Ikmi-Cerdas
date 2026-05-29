<?php
session_start();
include '../config/db_koneksi.php';

if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'dosen') {
    header('Location: ../index.php');
    exit();
}

$dosen_nama = $_SESSION['username'];

// 1. Ambil daftar mata kuliah UNIK dosen
$query_matkul = mysqli_query($koneksi, "SELECT DISTINCT matkul FROM absensi WHERE nama_dosen = '$dosen_nama' AND matkul != '' ORDER BY matkul ASC");

// 2. Logika Filter
$filter_matkul = $_GET['f_matkul'] ?? '';

if (empty($filter_matkul)) {
    $check_first = mysqli_query($koneksi, "SELECT matkul FROM absensi WHERE nama_dosen = '$dosen_nama' AND matkul != '' LIMIT 1");
    $first = mysqli_fetch_assoc($check_first);
    $filter_matkul = $first['matkul'] ?? '';
}

// 3. Ambil Jurusan & Kelas Otomatis Berdasarkan Matkul yang difilter
// Logika: Mencari data mahasiswa yang tercatat dalam absensi matkul tersebut
$query_info = mysqli_query($koneksi, "
    SELECT m.jurusan, m.kelas 
    FROM absensi a 
    JOIN mahasiswa m ON a.mhs_id = m.nim 
    WHERE a.matkul = '" . mysqli_real_escape_string($koneksi, $filter_matkul) . "' 
    LIMIT 1
");
$info = mysqli_fetch_assoc($query_info);
$jurusan_otomatis = $info['jurusan'] ?? 'Program Studi';
$kelas_otomatis = $info['kelas'] ?? '-';

// 4. Array konversi hari ke Bahasa Indonesia
$hari_indo = [
    'Sunday' => 'Minggu', 'Monday' => 'Senin', 'Tuesday' => 'Selasa',
    'Wednesday' => 'Rabu', 'Thursday' => 'Kamis', 'Friday' => 'Jumat', 'Saturday' => 'Sabtu'
];
$nama_hari = $hari_indo[date('l')];

// 5. Query Matrix (Pertemuan 1 - 14)
$sql_rekap = "SELECT mhs_id, nama, 
              MAX(CASE WHEN pertemuan = 1 THEN keterangan ELSE '' END) as p1,
              MAX(CASE WHEN pertemuan = 2 THEN keterangan ELSE '' END) as p2,
              MAX(CASE WHEN pertemuan = 3 THEN keterangan ELSE '' END) as p3,
              MAX(CASE WHEN pertemuan = 4 THEN keterangan ELSE '' END) as p4,
              MAX(CASE WHEN pertemuan = 5 THEN keterangan ELSE '' END) as p5,
              MAX(CASE WHEN pertemuan = 6 THEN keterangan ELSE '' END) as p6,
              MAX(CASE WHEN pertemuan = 7 THEN keterangan ELSE '' END) as p7,
              MAX(CASE WHEN pertemuan = 8 THEN keterangan ELSE '' END) as p8,
              MAX(CASE WHEN pertemuan = 9 THEN keterangan ELSE '' END) as p9,
              MAX(CASE WHEN pertemuan = 10 THEN keterangan ELSE '' END) as p10,
              MAX(CASE WHEN pertemuan = 11 THEN keterangan ELSE '' END) as p11,
              MAX(CASE WHEN pertemuan = 12 THEN keterangan ELSE '' END) as p12,
              MAX(CASE WHEN pertemuan = 13 THEN keterangan ELSE '' END) as p13,
              MAX(CASE WHEN pertemuan = 14 THEN keterangan ELSE '' END) as p14
              FROM absensi 
              WHERE nama_dosen = '$dosen_nama' AND matkul = '" . mysqli_real_escape_string($koneksi, $filter_matkul) . "'
              GROUP BY mhs_id, nama 
              ORDER BY nama ASC";

$query_rekap = mysqli_query($koneksi, $sql_rekap);
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Rekap Presensi Matrix - STMIK IKMI Cirebon</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;600;700;800&display=swap');
        body { font-family: 'Plus Jakarta Sans', sans-serif; background-color: #f8fafc; }
        
        .table-absensi th, .table-absensi td {
            border: 1px solid #000; /* Border hitam pekat agar tajam saat diprint */
            padding: 8px 4px;
            text-align: center;
        }
        .table-absensi th { background-color: #f1f5f9; }
        .name-col { text-align: left !important; padding-left: 10px !important; min-width: 200px; }
        
        @media print {
            .no-print { display: none !important; }
            body { background-color: white; padding: 0; }
            .print-container { width: 100%; border: none; box-shadow: none; }
            table { font-size: 10px; width: 100%; border-collapse: collapse; }
            .name-col { min-width: 150px; }
        }
    </style>
</head>
<body class="pb-20">

    <nav class="bg-white/80 backdrop-blur-md border-b sticky top-0 z-50 px-6 py-4 no-print">
        <div class="max-w-7xl mx-auto flex items-center justify-between">
            <div class="flex items-center gap-4">
                <a href="dashboard_dosen.php" class="w-10 h-10 flex items-center justify-center bg-slate-100 rounded-xl text-slate-600">
                    <i class="fas fa-arrow-left"></i>
                </a>
                <h1 class="text-lg font-black text-slate-900 uppercase tracking-tight">Rekap Absen</h1>
            </div>
            <button onclick="window.print()" class="bg-blue-600 text-white px-4 py-2 rounded-xl font-bold text-xs shadow-lg shadow-blue-200">
                <i class="fas fa-print mr-2"></i> CETAK LAPORAN
            </button>
        </div>
    </nav>

    <main class="max-w-7xl mx-auto px-6 mt-8 print-container">
        
        <div class="text-center mb-6 uppercase border-b-2 border-black pb-4">
            <h1 class="text-2xl font-black">STMIK IKMI CIREBON</h1>
            <h2 class="text-xl font-bold">Daftar Absensi Mahasiswa</h2>
            <h3 class="text-md font-semibold italic">Mata Kuliah: <?= htmlspecialchars($filter_matkul) ?></h3>
            
            <div class="mt-4 flex justify-between text-[11px] font-bold normal-case">
                <div class="text-left space-y-1">
                    <div class="flex">
                        <span class="w-32">Dosen Pengampu</span>
                        <span class="mr-2">:</span>
                        <span class="uppercase"><?= htmlspecialchars($dosen_nama) ?></span>
                    </div>
                    <div class="flex">
                        <span class="w-32">Program Studi</span>
                        <span class="mr-2">:</span>
                        <span class="uppercase"><?= htmlspecialchars($jurusan_otomatis) ?></span>
                    </div>
                    <div class="flex">
                        <span class="w-32">Kelas</span>
                        <span class="mr-2">:</span>
                        <span class="uppercase"><?= htmlspecialchars($kelas_otomatis) ?></span>
                    </div>
                </div>
                <div class="text-right space-y-1">
                    <p>Hari : <?= $nama_hari ?></p>
                    <p>Tanggal Cetak : <?= date('d/m/Y') ?></p>
                </div>
            </div>
        </div>

        <section class="bg-white rounded-2xl p-4 shadow-sm border mb-6 no-print">
            <form method="GET" class="flex items-center gap-4">
                <label class="text-xs font-black text-slate-400 uppercase">Pilih Mata Kuliah:</label>
                <select name="f_matkul" class="flex-1 p-2 bg-slate-50 border rounded-lg font-bold text-sm outline-none" onchange="this.form.submit()">
                    <?php 
                    mysqli_data_seek($query_matkul, 0);
                    while($mk = mysqli_fetch_assoc($query_matkul)): 
                    ?>
                        <option value="<?= $mk['matkul'] ?>" <?= $filter_matkul == $mk['matkul'] ? 'selected' : '' ?>><?= $mk['matkul'] ?></option>
                    <?php endwhile; ?>
                </select>
            </form>
        </section>

        <div class="bg-white shadow-sm overflow-hidden">
            <table class="w-full table-absensi">
                <thead>
                    <tr>
                        <th rowspan="2" class="w-10">NO</th>
                        <th rowspan="2" class="w-32">NIM</th>
                        <th rowspan="2" class="name-col">NAMA MAHASISWA</th>
                        <th colspan="14">Pertemuan Ke</th>
                    </tr>
                    <tr>
                        <?php for($i=1; $i<=14; $i++) echo "<th class='w-8'>$i</th>"; ?>
                    </tr>
                </thead>
                <tbody class="text-[11px] font-bold uppercase">
                    <?php 
                    $no = 1;
                    if(mysqli_num_rows($query_rekap) > 0):
                        while($row = mysqli_fetch_assoc($query_rekap)): 
                    ?>
                        <tr>
                            <td><?= $no++ ?></td>
                            <td class="font-mono"><?= $row['mhs_id'] ?></td>
                            <td class="name-col"><?= htmlspecialchars($row['nama']) ?></td>
                            <?php 
                            for($p=1; $p<=14; $p++): 
                                $status = $row['p'.$p];
                                $display = "";
                                if($status == 'Hadir') $display = "H";
                                if($status == 'Izin') $display = "I";
                                if($status == 'Sakit') $display = "S";
                                if($status == 'Alpa') $display = "A";

                                $color = "";
                                if($display == 'A') $color = "text-red-600";
                                if($display == 'H') $color = "text-green-700";
                            ?>
                                <td class="<?= $color ?>"><?= $display ?></td>
                            <?php endfor; ?>
                        </tr>
                    <?php 
                        endwhile; 
                    else:
                    ?>
                        <tr><td colspan="17" class="p-10 text-slate-400 italic">Belum ada data absensi.</td></tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>

        <div class="hidden print:block mt-12">
            <div class="flex justify-between text-xs font-bold">
                <div class="text-center w-64">
                    <p>Mengetahui,</p>
                    <p>Ketua Program Studi</p>
                    <div class="h-20"></div>
                    <p>( .................................... )</p>
                </div>
                <div class="text-center w-64">
                    <p>Cirebon, <?= date('d F Y') ?></p>
                    <p>Dosen Pengampu,</p>
                    <div class="h-20"></div>
                    <p><b><u><?= $dosen_nama ?></u></b></p>
                </div>
            </div>
        </div>
    </main>

</body>
</html>