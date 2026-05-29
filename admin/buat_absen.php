<?php
// admin/buat_absen.php
session_start();
include '../config/db_koneksi.php';

date_default_timezone_set('Asia/Jakarta');

if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'dosen') { 
    header('Location: ../index.php'); 
    exit(); 
}

$user_id = $_SESSION['user_id'];
$dosen_nama = $_SESSION['username'];

$query_matkul_dosen = mysqli_query($koneksi, "SELECT DISTINCT mata_kuliah FROM jadwal_kuliah WHERE dosen_id = '$user_id'");

// --- LOGIKA PHP ---
if (isset($_POST['toggle_akses_action'])) {
    $pert = (int)$_POST['pertemuan_akses'];
    $matkul_akses = mysqli_real_escape_string($koneksi, $_POST['matkul_akses']);
    $aksi = $_POST['toggle_akses_action'];
    $tgl_skrg = date('Y-m-d');
    
    if ($aksi == 'buka') {
        mysqli_query($koneksi, "UPDATE jadwal_buka_absen SET status = 'tutup' WHERE nama_dosen = '$dosen_nama'");
        mysqli_query($koneksi, "DELETE FROM jadwal_buka_absen WHERE pertemuan = '$pert' AND matkul = '$matkul_akses' AND nama_dosen = '$dosen_nama'");
        $sql_akses = "INSERT INTO jadwal_buka_absen (pertemuan, matkul, nama_dosen, status, waktu_buka) VALUES ('$pert', '$matkul_akses', '$dosen_nama', 'buka', NOW())";
        mysqli_query($koneksi, $sql_akses);
        $msg = "Akses $matkul_akses Sesi $pert Berhasil DIBUKA.";
    } else {
        $res_mhs = mysqli_query($koneksi, "SELECT id, nama FROM mahasiswa");
        $count_alpa = 0;
        while ($m = mysqli_fetch_assoc($res_mhs)) {
            $m_id = $m['id'];
            $m_nama = mysqli_real_escape_string($koneksi, $m['nama']);
            $check = mysqli_query($koneksi, "SELECT id_absen FROM absensi WHERE mhs_id = '$m_id' AND matkul = '$matkul_akses' AND pertemuan = '$pert' AND tanggal = '$tgl_skrg'");
            if (mysqli_num_rows($check) == 0) {
                mysqli_query($koneksi, "INSERT INTO absensi (mhs_id, nama, pertemuan, nama_dosen, matkul, tanggal, waktu, keterangan) VALUES ('$m_id', '$m_nama', '$pert', '$dosen_nama', '$matkul_akses', '$tgl_skrg', NOW(), 'Alpa')");
                $count_alpa++;
            }
        }
        mysqli_query($koneksi, "UPDATE jadwal_buka_absen SET status = 'tutup' WHERE matkul = '$matkul_akses' AND nama_dosen = '$dosen_nama'");
        $msg = "Sesi DITUTUP. $count_alpa mahasiswa otomatis ALPA.";
    }
    $_SESSION['msg_success'] = $msg;
    header('Location: buat_absen.php'); exit();
}

if (isset($_POST['submit_manual'])) {
    $tgl_man = $_POST['tgl_manual'];
    $matkul_man = mysqli_real_escape_string($koneksi, $_POST['matkul_manual']);
    $pert_man = (int)$_POST['pertemuan_manual'];
    $jam_man = date('H:i:s');
    $list_mhs = mysqli_query($koneksi, "SELECT id, nama FROM mahasiswa");
    $count_input = 0;
    while ($m = mysqli_fetch_assoc($list_mhs)) {
        $id_mhs = $m['id'];
        $nama_mhs = mysqli_real_escape_string($koneksi, $m['nama']);
        $status = $_POST['status_' . $id_mhs] ?? 'Alpa';
        $cek = mysqli_query($koneksi, "SELECT id_absen FROM absensi WHERE mhs_id = '$id_mhs' AND matkul = '$matkul_man' AND pertemuan = '$pert_man' AND tanggal = '$tgl_man'");
        if (mysqli_num_rows($cek) > 0) {
            mysqli_query($koneksi, "UPDATE absensi SET keterangan = '$status', waktu = '$jam_man' WHERE mhs_id = '$id_mhs' AND matkul = '$matkul_man' AND pertemuan = '$pert_man' AND tanggal = '$tgl_man'");
        } else {
            mysqli_query($koneksi, "INSERT INTO absensi (mhs_id, nama, pertemuan, nama_dosen, matkul, tanggal, waktu, keterangan) VALUES ('$id_mhs', '$nama_mhs', '$pert_man', '$dosen_nama', '$matkul_man', '$tgl_man', '$jam_man', '$status')");
        }
        $count_input++;
    }
    $_SESSION['msg_success'] = "Presensi $count_input mahasiswa diperbarui.";
    header('Location: buat_absen.php'); exit();
}

$list_mahasiswa = mysqli_query($koneksi, "SELECT * FROM mahasiswa ORDER BY nama ASC");
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SIAKAD - Control Presensi</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap');
        :root { --primary: #1e3a8a; }
        body { font-family: 'Plus Jakarta Sans', sans-serif; background: #f8fafc; background-image: radial-gradient(#e2e8f0 1px, transparent 1px); background-size: 20px 20px; }
        .glass-card { background: rgba(255, 255, 255, 0.8); backdrop-filter: blur(12px); border: 1px solid rgba(255, 255, 255, 0.4); border-radius: 24px; }
        .tab-btn.active { background: var(--primary); color: white; box-shadow: 0 10px 15px -3px rgba(30, 58, 138, 0.3); }
        .status-radio:checked + .status-label-H { background: #10b981; color: white; border-color: #10b981; }
        .status-radio:checked + .status-label-I { background: #f59e0b; color: white; border-color: #f59e0b; }
        .status-radio:checked + .status-label-S { background: #3b82f6; color: white; border-color: #3b82f6; }
        .status-radio:checked + .status-label-A { background: #ef4444; color: white; border-color: #ef4444; }
    </style>
</head>
<body class="pb-10">

    <?php if(isset($_SESSION['msg_success'])): ?>
    <script>Swal.fire({ icon: 'success', title: 'Berhasil', text: '<?= $_SESSION['msg_success'] ?>', showConfirmButton: false, timer: 2000 });</script>
    <?php unset($_SESSION['msg_success']); endif; ?>

    <nav class="sticky top-0 z-[1000] px-6 py-4 bg-white/70 backdrop-blur-lg border-b border-slate-200">
        <div class="max-w-5xl mx-auto flex items-center justify-between">
            <div class="flex items-center gap-3">
                <div class="w-10 h-10 bg-blue-900 rounded-xl flex items-center justify-center text-white shadow-lg"><i class="fas fa-graduation-cap"></i></div>
                <div>
                    <h1 class="text-lg font-extrabold text-slate-900 leading-none">IKIMI Presensi</h1>
                    <p class="text-[10px] font-semibold text-blue-600 uppercase mt-1 tracking-wider">Control Panel Dosen</p>
                </div>
            </div>
            <a href="dashboard_dosen.php" class="px-4 py-2 bg-slate-100 rounded-xl text-slate-600 text-sm font-bold transition-all flex items-center gap-2">
                <i class="fas fa-home"></i> Dashboard
            </a>
        </div>
    </nav>

    <main class="max-w-5xl mx-auto px-6 pt-8">
        
        <div class="flex p-1.5 bg-slate-200/50 rounded-2xl mb-8 w-fit mx-auto border border-slate-200 space-x-1">
            <button onclick="switchTab('mandiri')" id="btn-mandiri" class="tab-btn active px-6 py-2.5 rounded-xl text-xs font-bold uppercase tracking-widest transition-all">
                <i class="fas fa-rss mr-2"></i> Akses Mahasiswa
            </button>
            <button onclick="switchTab('manual')" id="btn-manual" class="tab-btn px-6 py-2.5 rounded-xl text-xs font-bold uppercase tracking-widest text-slate-500 transition-all">
                <i class="fas fa-keyboard mr-2"></i> Input Manual
            </button>
        </div>

        <div id="tab-mandiri" class="animate-fade-in">
            <div class="grid md:grid-cols-5 gap-8 items-start">
                <div class="md:col-span-2 space-y-6">
                    <div class="glass-card p-8 shadow-xl relative overflow-hidden">
                        <h3 class="text-xl font-bold text-slate-800 mb-2">Buka Akses Absen</h3>
                        <form id="formAkses" method="POST" class="space-y-4">
                            <div>
                                <label class="text-[10px] font-black text-slate-400 uppercase ml-1">Pilih Mata Kuliah</label>
                                <select name="matkul_akses" id="matkulAkses" required class="w-full mt-1 px-4 py-3 bg-slate-50 border border-slate-200 rounded-xl font-bold text-sm outline-none focus:border-blue-900 transition-all">
                                    <option value="">-- List Mata Kuliah --</option>
                                    <?php mysqli_data_seek($query_matkul_dosen, 0); while($m = mysqli_fetch_assoc($query_matkul_dosen)): ?>
                                        <option value="<?= $m['mata_kuliah'] ?>"><?= $m['mata_kuliah'] ?></option>
                                    <?php endwhile; ?>
                                </select>
                            </div>
                            <div>
                                <label class="text-[10px] font-black text-slate-400 uppercase ml-1">Sesi Pertemuan</label>
                                <select name="pertemuan_akses" id="selectPert" class="w-full mt-1 px-4 py-3 bg-slate-50 border border-slate-200 rounded-xl font-bold text-sm outline-none focus:border-blue-900 transition-all">
                                    <?php for($i=1; $i<=16; $i++) echo "<option value='$i'>Pertemuan $i</option>"; ?>
                                </select>
                            </div>
                            <input type="hidden" name="toggle_akses_action" id="aksesType">
                            <div class="grid grid-cols-1 gap-3 pt-2">
                                <button type="button" onclick="confirmToggle('buka')" class="w-full bg-emerald-500 hover:bg-emerald-600 text-white py-3.5 rounded-xl font-black text-xs uppercase tracking-widest transition-all shadow-lg">
                                    <i class="fas fa-play mr-2"></i> Aktifkan Sesi
                                </button>
                                <button type="button" onclick="confirmToggle('tutup')" class="w-full bg-rose-500 hover:bg-rose-600 text-white py-3.5 rounded-xl font-black text-xs uppercase tracking-widest transition-all shadow-lg">
                                    <i class="fas fa-power-off mr-2"></i> Tutup Sesi
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
                <div class="md:col-span-3">
                    <div class="bg-blue-900 rounded-[2rem] p-8 text-white shadow-2xl relative overflow-hidden">
                        <h3 class="text-2xl font-black mb-4">Informasi Sesi</h3>
                        <p class="text-sm font-medium opacity-80 leading-relaxed">Saat sesi diaktifkan, mahasiswa dapat melakukan presensi mandiri melalui aplikasi mereka. Saat sesi ditutup, mahasiswa yang tidak melakukan absen akan otomatis ditandai sebagai <b>Alpa</b> oleh sistem.</p>
                        <i class="fas fa-shield-halved absolute -right-10 -bottom-10 text-[12rem] opacity-10"></i>
                    </div>
                </div>
            </div>
        </div>

        <div id="tab-manual" class="hidden animate-fade-in">
            <form action="" method="POST">
                <div class="glass-card p-6 shadow-xl mb-6 border-b-4 border-blue-900">
                    <div class="grid md:grid-cols-3 gap-6">
                        <div>
                            <label class="text-[10px] font-black text-slate-400 uppercase">Mata Kuliah</label>
                            <select name="matkul_manual" required class="w-full mt-1 px-4 py-3 bg-slate-100 border-none rounded-xl font-bold text-sm outline-none">
                                <?php mysqli_data_seek($query_matkul_dosen, 0); while($m = mysqli_fetch_assoc($query_matkul_dosen)): ?>
                                    <option value="<?= $m['mata_kuliah'] ?>"><?= $m['mata_kuliah'] ?></option>
                                <?php endwhile; ?>
                            </select>
                        </div>
                        <div>
                            <label class="text-[10px] font-black text-slate-400 uppercase">Sesi & Tanggal</label>
                            <div class="flex gap-2">
                                <select name="pertemuan_manual" class="w-1/2 mt-1 px-4 py-3 bg-slate-100 border-none rounded-xl font-bold text-sm outline-none">
                                    <?php for($i=1; $i<=16; $i++) echo "<option value='$i'>Sesi $i</option>"; ?>
                                </select>
                                <input type="date" name="tgl_manual" value="<?= date('Y-m-d') ?>" class="w-1/2 mt-1 px-4 py-3 bg-slate-100 border-none rounded-xl font-bold text-sm outline-none">
                            </div>
                        </div>
                        <div class="flex items-end">
                            <button type="submit" name="submit_manual" class="w-full bg-slate-900 text-white py-3.5 rounded-xl font-black text-xs uppercase tracking-widest shadow-lg transition-all">
                                <i class="fas fa-save mr-2"></i> Simpan Presensi
                            </button>
                        </div>
                    </div>
                </div>
                <div class="grid md:grid-cols-2 lg:grid-cols-3 gap-4 overflow-y-auto max-h-[60vh] pr-2">
                    <?php mysqli_data_seek($list_mahasiswa, 0); while($mhs = mysqli_fetch_assoc($list_mahasiswa)): ?>
                    <div class="bg-white rounded-2xl p-4 border border-slate-200 flex items-center justify-between">
                        <div class="min-w-0">
                            <p class="text-xs font-bold text-slate-800 truncate uppercase"><?= htmlspecialchars($mhs['nama']) ?></p>
                            <p class="text-[10px] font-bold text-blue-600"><?= $mhs['nim'] ?></p>
                        </div>
                        <div class="flex gap-1">
                            <?php foreach(['H'=>'Hadir', 'I'=>'Izin', 'S'=>'Sakit', 'A'=>'Alpa'] as $k => $v): ?>
                            <label class="cursor-pointer">
                                <input type="radio" name="status_<?= $mhs['id'] ?>" value="<?= $v ?>" class="sr-only status-radio" <?= $k=='H'?'checked':'' ?>>
                                <div class="status-label-<?= $k ?> w-7 h-7 rounded-lg border border-slate-200 bg-slate-50 flex items-center justify-center text-[9px] font-black text-slate-400 transition-all uppercase"><?= $k ?></div>
                            </label>
                            <?php endforeach; ?>
                        </div>
                    </div>
                    <?php endwhile; ?>
                </div>
            </form>
        </div>
    </main>

    <script>
        function switchTab(type) {
            const tabs = ['mandiri', 'manual'];
            tabs.forEach(t => {
                document.getElementById('tab-' + t).classList.add('hidden');
                document.getElementById('btn-' + t).classList.remove('active', 'bg-blue-900', 'text-white');
                document.getElementById('btn-' + t).classList.add('text-slate-500');
            });

            document.getElementById('tab-' + type).classList.remove('hidden');
            const activeBtn = document.getElementById('btn-' + type);
            activeBtn.classList.add('active', 'bg-blue-900', 'text-white');
            activeBtn.classList.remove('text-slate-500');
        }

        function confirmToggle(type) {
            const matkul = document.getElementById('matkulAkses').value;
            if(!matkul) { 
                Swal.fire('Peringatan', 'Pilih mata kuliah terlebih dahulu.', 'warning'); 
                return; 
            }

            Swal.fire({
                title: 'Konfirmasi',
                text: type === 'buka' ? `Buka akses absen mandiri ${matkul}?` : 'Tutup sesi sekarang?',
                icon: type === 'buka' ? 'question' : 'warning',
                showCancelButton: true,
                confirmButtonColor: type === 'buka' ? '#10b981' : '#ef4444',
                confirmButtonText: 'Ya, Lanjutkan'
            }).then((result) => {
                if (result.isConfirmed) {
                    document.getElementById('aksesType').value = type;
                    document.getElementById('formAkses').submit();
                }
            });
        }
    </script>
</body>
</html>