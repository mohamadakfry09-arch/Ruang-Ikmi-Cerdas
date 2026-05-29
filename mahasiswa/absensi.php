<?php
    session_start();
    include '../config/db_koneksi.php';
    
    date_default_timezone_set('Asia/Jakarta');

    if (!isset($_SESSION['mhs_id'])) {
        header('Location: mahasiswa_login.php'); 
        exit();
    }

    $mhs_id   = $_SESSION['mhs_id'];
    $mhs_nama = $_SESSION['mhs_nama'];

    // --- 1. AMBIL SESI AKTIF ---
    $stmt_akses = $koneksi->prepare("SELECT * FROM jadwal_buka_absen WHERE status = 'buka' ORDER BY id DESC LIMIT 1");
    $stmt_akses->execute();
    $akses_aktif = $stmt_akses->get_result()->fetch_assoc();
    
    $matkul_aktif     = $akses_aktif ? $akses_aktif['matkul'] : null;
    $dosen_aktif      = $akses_aktif ? $akses_aktif['nama_dosen'] : null;
    $pert_default     = $akses_aktif ? $akses_aktif['pertemuan'] : 1;

    // --- 2. VERIFIKASI ABSEN ---
    $sudah_absen = false;
    $data_absen_sekarang = null;
    $tgl_hari_ini = date('Y-m-d');

    if ($matkul_aktif) {
        $stmt_cek = $koneksi->prepare("SELECT * FROM absensi WHERE mhs_id = ? AND matkul = ? AND pertemuan = ? AND tanggal = ? LIMIT 1");
        $stmt_cek->bind_param("ssis", $mhs_id, $matkul_aktif, $pert_default, $tgl_hari_ini);
        $stmt_cek->execute();
        $res_cek = $stmt_cek->get_result();
        if ($res_cek->num_rows > 0) {
            $sudah_absen = true;
            $data_absen_sekarang = $res_cek->fetch_assoc();
        }
    }

    // --- 3. PROSES SIMPAN ABSEN (Tanpa Lokasi) ---
    if (isset($_POST['submit_absen']) && !$sudah_absen && $matkul_aktif) {
        $pert_pilihan = $_POST['pertemuan_pilihan']; 
        $ket          = $_POST['keterangan'];
        $jam          = date('H:i:s');
        $file_bukti   = "";

        if (($ket == "Sakit" || $ket == "Izin") && !empty($_FILES['surat_bukti']['name'])) {
            $target_dir = "../uploads_bukti/";
            if (!is_dir($target_dir)) mkdir($target_dir, 0777, true);
            $file_ext   = strtolower(pathinfo($_FILES["surat_bukti"]["name"], PATHINFO_EXTENSION));
            $file_bukti = "BUKTI_" . $mhs_id . "_" . time() . "." . $file_ext;
            move_uploaded_file($_FILES["surat_bukti"]["tmp_name"], $target_dir . $file_bukti);
        }

        try {
            // Kolom lokasi_lat dan lokasi_lng diisi string kosong atau NULL
            $stmt_ins = $koneksi->prepare("INSERT INTO absensi (mhs_id, nama, pertemuan, nama_dosen, matkul, tanggal, waktu, keterangan, bukti) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)");
            $stmt_ins->bind_param("ssissssss", $mhs_id, $mhs_nama, $pert_pilihan, $dosen_aktif, $matkul_aktif, $tgl_hari_ini, $jam, $ket, $file_bukti);
            
            if ($stmt_ins->execute()) {
                header("Location: absensi.php?status=success");
                exit();
            }
        } catch (mysqli_sql_exception $e) {
            if ($e->getCode() == 1062) {
                header("Location: absensi.php?status=already");
                exit();
            } else {
                throw $e;
            }
        }
    }
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, viewport-fit=cover">
    <title>SIAKAD IKMI - Presensi</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;600;700;800&display=swap');
        body { font-family: 'Plus Jakarta Sans', sans-serif; background: #f8fafc; }
        .bg-ikmi-dark { background-color: #1e3a8a; }
        .campus-card { background: white; border-radius: 1.5rem; box-shadow: 0 4px 15px rgba(0,0,0,0.05); }
        .status-pill:checked + .status-box { background: #1e3a8a; color: white; border-color: #1e3a8a; }
        .tap-scale:active { transform: scale(0.98); transition: 0.1s; }
    </style>
</head>
<body class="pb-20">

    <nav class="bg-white sticky top-0 z-50 px-6 py-4 border-b border-slate-200">
        <div class="max-w-md mx-auto flex items-center justify-between">
            <div class="flex items-center gap-3">
                <a href="dashboard_mhs.php" class="w-10 h-10 flex items-center justify-center bg-slate-100 rounded-xl text-slate-500 tap-scale">
                    <i class="fas fa-arrow-left"></i>
                </a>
                <h1 class="text-sm font-bold text-slate-900 leading-none">PRESENSI</h1>
            </div>
            <img src="https://siakad.ikmi.ac.id/images/logo-avatar.png" class="w-9 h-9 object-contain">
        </div>
    </nav>

    <main class="max-w-md mx-auto p-6">
        
        <?php if (isset($_GET['status'])): ?>
            <?php if ($_GET['status'] == 'success'): ?>
                <div class="mb-6 p-4 bg-emerald-500 text-white rounded-2xl text-xs font-bold text-center animate-bounce shadow-lg">
                    <i class="fas fa-check-circle mr-2"></i> Presensi Berhasil Dikirim!
                </div>
            <?php elseif ($_GET['status'] == 'already'): ?>
                <div class="mb-6 p-4 bg-amber-500 text-white rounded-2xl text-xs font-bold text-center shadow-lg">
                    <i class="fas fa-exclamation-triangle mr-2"></i> Anda Sudah Melakukan Presensi Sesi Ini!
                </div>
            <?php endif; ?>
        <?php endif; ?>

        <?php if ($matkul_aktif): ?>
            <div class="bg-ikmi-dark rounded-3xl p-6 text-white mb-6 relative overflow-hidden shadow-xl">
                <div class="relative z-10">
                    <span class="bg-green-500 text-[10px] px-2 py-1 rounded-md font-bold uppercase mb-2 inline-block">Sesi Dibuka</span>
                    <h2 class="text-xl font-extrabold uppercase leading-tight mb-1"><?= htmlspecialchars($matkul_aktif) ?></h2>
                    <p class="text-xs opacity-80 mb-4"><?= htmlspecialchars($dosen_aktif) ?></p>
                    <div class="flex items-center gap-2 bg-white/10 w-fit px-3 py-1.5 rounded-lg border border-white/10">
                        <i class="fas fa-calendar-day text-[10px]"></i>
                        <span class="text-[10px] font-bold uppercase">Sesi Pertemuan Ke-<?= $pert_default ?></span>
                    </div>
                </div>
                <i class="fas fa-fingerprint absolute -right-4 -bottom-4 text-8xl opacity-10"></i>
            </div>

            <?php if ($sudah_absen): ?>
                <div class="campus-card p-10 text-center border-t-4 border-green-500">
                    <div class="w-20 h-20 bg-emerald-50 text-emerald-500 rounded-full flex items-center justify-center text-3xl mx-auto mb-4">
                        <i class="fas fa-user-check"></i>
                    </div>
                    <h3 class="font-bold text-slate-800">Presensi Sudah Tercatat</h3>
                    <p class="text-[11px] text-slate-500 mt-1 uppercase">Status: <?= $data_absen_sekarang['keterangan'] ?></p>
                    <p class="text-[10px] text-slate-400 mt-4 italic">Pukul: <?= date('H:i', strtotime($data_absen_sekarang['waktu'])) ?> WIB</p>
                </div>
            <?php else: ?>
                <div class="campus-card overflow-hidden">
                    <form action="" method="POST" enctype="multipart/form-data" class="p-6 space-y-6">
                        
                        <div class="space-y-2">
                            <label class="text-[10px] font-black text-slate-500 uppercase ml-1">Konfirmasi Pertemuan</label>
                            <select name="pertemuan_pilihan" required class="w-full px-4 py-4 bg-slate-50 border border-slate-200 rounded-2xl font-bold text-sm outline-none focus:border-ikmi-dark">
                                <?php for($i=1; $i<=16; $i++): 
                                    $label = "Pertemuan $i";
                                    if($i == 8) $label = "Pertemuan 8 (UTS)";
                                    if($i == 16) $label = "Pertemuan 16 (UAS)";
                                    $selected = ($i == $pert_default) ? 'selected' : '';
                                ?>
                                    <option value="<?= $i ?>" <?= $selected ?>><?= $label ?></option>
                                <?php endfor; ?>
                            </select>
                        </div>

                        <div class="space-y-3">
                            <label class="text-[10px] font-black text-slate-500 uppercase ml-1">Keterangan</label>
                            <div class="grid grid-cols-3 gap-3">
                                <?php 
                                $options = [['v'=>'Hadir', 'i'=>'fa-check'], ['v'=>'Izin', 'i'=>'fa-envelope'], ['v'=>'Sakit', 'i'=>'fa-medkit']];
                                foreach($options as $opt): ?>
                                <label class="cursor-pointer tap-scale">
                                    <input type="radio" name="keterangan" value="<?= $opt['v'] ?>" class="sr-only status-pill" <?= $opt['v']=='Hadir'?'checked':'' ?> onchange="toggleUpload(this.value)">
                                    <div class="status-box flex flex-col items-center justify-center gap-2 p-4 bg-slate-50 border-2 border-slate-100 rounded-2xl text-slate-400 transition-all">
                                        <i class="fas <?= $opt['i'] ?> text-sm"></i>
                                        <span class="text-[9px] font-black uppercase"><?= $opt['v'] ?></span>
                                    </div>
                                </label>
                                <?php endforeach; ?>
                            </div>
                        </div>

                        <div id="upload-container" class="hidden">
                            <div class="bg-blue-50/50 p-5 rounded-2xl border-2 border-dashed border-blue-200 text-center">
                                <p class="text-[10px] font-bold text-blue-900 uppercase mb-3 text-center">Unggah Bukti (JPG/PDF)</p>
                                <input type="file" name="surat_bukti" id="input_file" accept=".jpg,.jpeg,.png,.pdf" class="text-[10px] w-full">
                            </div>
                        </div>

                        <button type="submit" name="submit_absen" class="w-full bg-ikmi-dark text-white font-bold py-5 rounded-2xl tap-scale uppercase tracking-widest text-[11px] shadow-lg shadow-blue-900/20 active:bg-blue-800 transition-all">
                            Simpan Kehadiran
                        </button>
                    </form>
                </div>
            <?php endif; ?>

        <?php else: ?>
            <div class="campus-card p-12 text-center border-dashed border-2 border-slate-200 bg-transparent shadow-none">
                <i class="fas fa-lock text-slate-300 text-4xl mb-4"></i>
                <h2 class="text-slate-800 font-bold uppercase tracking-tight">Presensi Belum Tersedia</h2>
                <p class="text-slate-400 text-[11px] mt-2 px-4 leading-relaxed">Silakan tunggu dosen pengampu mengaktifkan sesi presensi di dalam kelas.</p>
                <button onclick="location.reload()" class="mt-6 text-blue-600 font-bold text-[10px] uppercase tracking-widest"><i class="fas fa-sync mr-1"></i> Muat Ulang</button>
            </div>
        <?php endif; ?>

    </main>

    <script>
        function toggleUpload(val) {
            const container = document.getElementById('upload-container');
            const inputFile = document.getElementById('input_file');
            if (val === 'Sakit' || val === 'Izin') {
                container.classList.remove('hidden');
                inputFile.required = true;
            } else {
                container.classList.add('hidden');
                inputFile.required = false;
                inputFile.value = ""; 
            }
        }
    </script>
</body>
</html>