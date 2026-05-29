<?php
session_start();
include '../config/db_koneksi.php';

if (!isset($_SESSION['mhs_id'])) {
    header('Location: mahasiswa_login.php');
    exit();
}

$mhs_id = $_SESSION['mhs_id'];

// 1. AMBIL DATA MAHASISWA
$q_mhs = mysqli_query($koneksi, "SELECT nim, nama, jurusan FROM mahasiswa WHERE id = '$mhs_id'");
$d_mhs = mysqli_fetch_assoc($q_mhs);
$nim = $d_mhs['nim'];
$nama_mhs = $d_mhs['nama'];

// 2. QUERY NILAI - Mengambil detail SKS dan Nama Dosen
$query_nilai = mysqli_query($koneksi, "
    SELECT 
        t.mata_kuliah as matkul, 
        tk.nilai as nilai_tugas,
        n.uts, n.uas, n.akhir, n.grade, n.status_privasi,
        u.username as nama_dosen
    FROM tugas_kumpul tk
    JOIN tugas t ON tk.id_tugas = t.id_tugas
    JOIN users u ON t.dosen_id = u.id_user 
    LEFT JOIN nilai n ON (n.mhs_id = '$mhs_id' AND n.matkul = t.mata_kuliah)
    WHERE tk.nim = '$nim' AND tk.status = 'Diterima'
");

$data_tabel = [];
$total_akhir = 0;
$count = 0;
$all_akhir = [];
$nama_dosen_ttd = "DOSEN PENGAMPU"; 

while($row = mysqli_fetch_assoc($query_nilai)) {
    $data_tabel[] = $row;
    if(!empty($row['nama_dosen'])) { $nama_dosen_ttd = $row['nama_dosen']; }
    
    if (!$row['status_privasi'] || $row['status_privasi'] != 'Terkunci') {
        if(isset($row['akhir'])) {
            $total_akhir += $row['akhir'];
            $all_akhir[] = $row['akhir'];
            $count++;
        }
    }
}

$rata_rata = ($count > 0) ? round($total_akhir / $count, 2) : 0;
$min_nilai = ($count > 0) ? min($all_akhir) : 45;
$max_nilai = ($count > 0) ? max($all_akhir) : 100;

// 3. GENERATE QR CODE VERIFIKASI (Dinamis)
$doc_id = "SIAK-" . strtoupper(uniqid());
$qr_content = "KHS VERIFIED: NIM $nim - $nama_mhs - AVG $rata_rata - ID $doc_id";
$qr_url = "https://chart.googleapis.com/chart?chs=150x150&cht=qr&chl=" . urlencode($qr_content) . "&choe=UTF-8";
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>KHS Digital - <?= $nama_mhs ?></title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/html2pdf.js/0.10.1/html2pdf.bundle.min.js"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        body { background-color: #f1f5f9; font-family: 'Arial', sans-serif; }
        #print-area { background-color: #ffffff; color: #000; box-shadow: 0 0 10px rgba(0,0,0,0.1); }
        table { border-collapse: collapse; width: 100%; border: 1px solid #000; }
        th, td { border: 1px solid #000; padding: 5px 8px; font-size: 11px; }
        .header-info td { border: none !important; padding: 2px 0; font-size: 12px; }
        
        @media print {
            .no-print { display: none !important; }
            body { background: #fff; padding: 0; }
            #print-area { box-shadow: none !important; width: 100% !important; margin: 0; }
        }
    </style>
</head>
<body class="p-4 md:p-10">

    <div class="no-print max-w-4xl mx-auto mb-6 flex justify-between items-center bg-white p-4 rounded-xl shadow-sm border border-slate-200">
        <a href="dashboard_mhs.php" class="text-sm font-bold text-indigo-600 hover:underline"><i class="fas fa-arrow-left"></i> Kembali</a>
        <div class="flex gap-2">
            <button onclick="window.print()" class="bg-gray-800 text-white px-4 py-2 rounded-lg text-xs font-bold transition hover:bg-black">
                <i class="fas fa-print"></i> CETAK
            </button>
            <button onclick="downloadPDF()" class="bg-emerald-600 text-white px-4 py-2 rounded-lg text-xs font-bold transition hover:bg-emerald-700">
                <i class="fas fa-file-pdf"></i> PDF
            </button>
        </div>
    </div>

    <div id="print-area" class="max-w-4xl mx-auto p-12">
        
        <div class="text-center mb-6">
            <h1 class="text-lg font-bold uppercase tracking-widest">KARTU HASIL STUDI (KHS) MAHASISWA</h1>
            <div class="w-full border-b-2 border-black mt-1"></div>
        </div>

        <div class="flex justify-between mb-6">
            <table class="header-info w-auto">
                <tr><td class="font-bold w-32">Kampus</td><td>: STMIK IKMI CIREBON</td></tr>
                <tr><td class="font-bold">Nama Lengkap</td><td>: <?= strtoupper($nama_mhs) ?></td></tr>
                <tr><td class="font-bold">NIM</td><td>: <?= $nim ?></td></tr>
            </table>
            <table class="header-info w-auto">
                <tr><td class="font-bold w-32">Tahun Ajaran</td><td>: <?= date('Y') ?>/<?= date('Y')+1 ?></td></tr>
                <tr><td class="font-bold">Mata Pelajaran</td><td>: Semua Mata Kuliah</td></tr>
                <tr><td class="font-bold">Semester</td><td>: Ganjil</td></tr>
            </table>
        </div>

        <table class="mb-2">
            <thead>
                <tr class="bg-slate-100 text-center">
                    <th rowspan="2" class="w-10">No</th>
                    <th rowspan="2">Mata Kuliah</th>
                    <th colspan="3">Nilai Tugas</th>
                    <th rowspan="2" class="w-14">MID</th>
                    <th rowspan="2" class="w-14">UAS</th>
                    <th rowspan="2" class="w-20">Nilai Akhir</th>
                    <th rowspan="2" class="w-24">Ket</th>
                </tr>
                <tr class="bg-slate-100 text-[9px]">
                    <th class="w-10">1</th><th class="w-10">2</th><th class="w-10">3</th>
                </tr>
            </thead>
            <tbody>
                <?php 
                $no = 1;
                foreach($data_tabel as $val): 
                    $locked = ($val['status_privasi'] == 'Terkunci');
                ?>
                <tr class="text-center">
                    <td><?= $no++ ?></td>
                    <td class="text-left px-2 font-semibold uppercase italic"><?= $val['matkul'] ?></td>
                    <td><?= $val['nilai_tugas'] ?></td>
                    <td class="text-slate-300">-</td>
                    <td class="text-slate-300">-</td>
                    <td><?= $locked ? '??' : ($val['uts'] ?? '0') ?></td>
                    <td><?= $locked ? '??' : ($val['uas'] ?? '0') ?></td>
                    <td class="font-bold bg-slate-50"><?= $locked ? '??' : ($val['akhir'] ?? '0') ?></td>
                    <td class="text-[10px] font-bold">
                        <?php 
                        if($locked) echo "<span class='text-amber-500'>PROSES</span>";
                        else echo ($val['akhir'] >= 65) ? "TUNTAS" : "TIDAK TUNTAS"; 
                        ?>
                    </td>
                </tr>
                <?php endforeach; ?>

                <tr class="font-bold bg-slate-100">
                    <td colspan="7" class="text-left px-4">Rata-rata Kelas</td>
                    <td class="text-center"><?= $rata_rata ?></td>
                    <td></td>
                </tr>
                <tr class="font-bold italic">
                    <td colspan="7" class="text-left px-4">Nilai MIN</td>
                    <td class="text-center"><?= $min_nilai ?></td>
                    <td></td>
                </tr>
                <tr class="font-bold italic">
                    <td colspan="7" class="text-left px-4">Nilai MAX</td>
                    <td class="text-center"><?= $max_nilai ?></td>
                    <td></td>
                </tr>
            </tbody>
        </table>

        <div class="mt-12 flex justify-between items-center">
            <div class="text-center">
                
            </div>
            
            <div class="text-center font-bold" style="width: 250px;">
                <p class="text-sm">Cirebon, <?= date('d F Y') ?></p>
                <p class="mb-24 text-sm">Kaprodi</p>
                
                <p class="underline uppercase tracking-tight"><?= $nama_dosen_ttd ?></p>
                <p class="text-[9px] font-normal text-slate-500">Document ID: <?= $doc_id ?></p>
            </div>
        </div>

    </div>

    <script>
        function downloadPDF() {
            const element = document.getElementById('print-area');
            const opt = {
                margin:       [10, 5, 10, 5],
                filename:     'KHS_<?= $nim ?>.pdf',
                image:        { type: 'jpeg', quality: 1 },
                html2canvas:  { scale: 2.5, useCORS: true },
                jsPDF:        { unit: 'mm', format: 'a4', orientation: 'portrait' }
            };
            html2pdf().set(opt).from(element).save();
        }
    </script>
</body>
</html>