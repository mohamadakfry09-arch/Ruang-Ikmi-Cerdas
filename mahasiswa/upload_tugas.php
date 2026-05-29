<?php
session_start();
include '../config/db_koneksi.php';

// 1. PROTEKSI SESI
if (!isset($_SESSION['mhs_id'])) { 
    header('Location: mahasiswa_login.php'); 
    exit(); 
}

$mhs_id_session = $_SESSION['mhs_id'];
$query_mhs = mysqli_query($koneksi, "SELECT * FROM mahasiswa WHERE id = '$mhs_id_session'");
$data_mhs = mysqli_fetch_assoc($query_mhs);
$nim_mhs = $data_mhs['nim']; 

// --- 2. LOGIKA PROSES (EDIT / HAPUS) ---
if (isset($_GET['aksi']) && $_GET['aksi'] == 'hapus' && isset($_GET['id_kumpul'])) {
    $id_kumpul = mysqli_real_escape_string($koneksi, $_GET['id_kumpul']);
    $cek_file = mysqli_query($koneksi, "SELECT file_tugas FROM tugas_kumpul WHERE id_kumpul = '$id_kumpul' AND status = 'Pending' AND nim = '$nim_mhs'");
    if($df = mysqli_fetch_assoc($cek_file)) {
        if(file_exists("../assets/uploads_tugas/" . $df['file_tugas'])) {
            unlink("../assets/uploads_tugas/" . $df['file_tugas']);
        }
        mysqli_query($koneksi, "DELETE FROM tugas_kumpul WHERE id_kumpul = '$id_kumpul'");
        header("Location: upload_tugas.php?status=deleted");
        exit();
    }
}

if (isset($_POST['submit_upload'])) {
    $id_tugas = mysqli_real_escape_string($koneksi, $_POST['id_tugas']);
    $file = $_FILES['file_tugas'];
    $ext = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
    
    // MENDUKUNG PDF, ZIP, DOCX DAN FORMAT GAMBAR (JPG, JPEG, PNG)
    $allowed = ['pdf', 'zip', 'rar', 'docx', 'jpg', 'jpeg', 'png']; 
    
    if (in_array($ext, $allowed)) {
        $nama_file = time() . "_" . $nim_mhs . "_" . $id_tugas . "." . $ext;
        $dest = "../assets/uploads_tugas/" . $nama_file;

        if (move_uploaded_file($file['tmp_name'], $dest)) {
            $cek = mysqli_query($koneksi, "SELECT id_kumpul, file_tugas FROM tugas_kumpul WHERE id_tugas = '$id_tugas' AND nim = '$nim_mhs'");
            if (mysqli_num_rows($cek) > 0) {
                $old_data = mysqli_fetch_assoc($cek);
                if(file_exists("../assets/uploads_tugas/" . $old_data['file_tugas'])) {
                    unlink("../assets/uploads_tugas/" . $old_data['file_tugas']);
                }
                mysqli_query($koneksi, "UPDATE tugas_kumpul SET file_tugas = '$nama_file', tgl_kumpul = NOW(), status = 'Pending' WHERE id_tugas = '$id_tugas' AND nim = '$nim_mhs'");
            } else {
                mysqli_query($koneksi, "INSERT INTO tugas_kumpul (id_tugas, nim, file_tugas, tgl_kumpul, status) VALUES ('$id_tugas', '$nim_mhs', '$nama_file', NOW(), 'Pending')");
            }
            header("Location: upload_tugas.php?status=success");
            exit();
        }
    }
}

// 3. QUERY TUGAS
$query_tugas = mysqli_query($koneksi, "
    SELECT t.*, u.username as nama_dosen, tk.status as status_kumpul, tk.file_tugas, tk.id_kumpul 
    FROM tugas t 
    JOIN users u ON t.dosen_id = u.id_user 
    LEFT JOIN tugas_kumpul tk ON t.id_tugas = tk.id_tugas AND tk.nim = '$nim_mhs'
    WHERE t.deadline >= NOW() OR tk.status = 'Diterima'
    ORDER BY t.created_at DESC
");
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no, viewport-fit=cover">
    <title>IKMI Assignment Center</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap');
        
        :root {
            --ikmi-navy: #003366;
            --ikmi-gold: #FFCC00;
            --ios-bg: #F8F9FB;
        }

        body { 
            font-family: 'Plus Jakarta Sans', sans-serif; 
            background-color: var(--ios-bg);
            color: #1c1c1e;
        }

        .bg-ikmi { background-color: var(--ikmi-navy); }
        .text-ikmi { color: var(--ikmi-navy); }

        .glass-header {
            background: rgba(255, 255, 255, 0.85);
            backdrop-filter: blur(20px);
            -webkit-backdrop-filter: blur(20px);
            border-bottom: 1px solid rgba(0, 51, 102, 0.08);
        }

        .premium-card {
            background: #ffffff;
            border-radius: 30px;
            box-shadow: 0 10px 30px -5px rgba(0, 51, 102, 0.06);
            border: 1px solid #ffffff;
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        }

        .status-verified { background: #ECFDF5; color: #059669; }
        .status-waiting { background: #FFF9E6; color: #D97706; }
        .status-none { background: #F3F4F6; color: #6B7280; }

        .btn-ikmi {
            background: linear-gradient(135deg, var(--ikmi-navy) 0%, #004d99 100%);
            box-shadow: 0 10px 20px -5px rgba(0, 51, 102, 0.3);
        }

        .tap-scale { transition: transform 0.2s ease; }
        .tap-scale:active { transform: scale(0.96); }

        @keyframes slideUp { from { transform: translateY(100%); } to { transform: translateY(0); } }
        .animate-sheet { animation: slideUp 0.4s cubic-bezier(0.175, 0.885, 0.32, 1.275); }
        
        .floating-nav {
            background: rgba(255, 255, 255, 0.9);
            backdrop-filter: blur(15px);
            border: 1px solid rgba(255, 255, 255, 0.3);
        }

        .ikmi-glow {
            box-shadow: 0 0 20px rgba(255, 204, 0, 0.3);
        }
    </style>
</head>
<body class="pb-36">

    <nav class="glass-header sticky top-0 z-50 px-6 py-4 flex justify-between items-center pt-[env(safe-area-inset-top)]">
        <div class="flex items-center gap-3">
            <a href="dashboard_mhs.php" class="w-10 h-10 bg-white rounded-2xl flex items-center justify-center text-ikmi shadow-sm tap-scale border border-slate-100">
                <i class="fas fa-chevron-left"></i>
            </a>
            <div>
                <h1 class="font-extrabold text-slate-900 text-lg leading-none tracking-tight">IKMI TUGAS</h1>
                <p class="text-[9px] font-black text-blue-600 uppercase tracking-widest mt-1">STMIK IKMI CIREBON</p>
            </div>
        </div>
        <div class="flex items-center gap-2">
             <div class="w-9 h-9 rounded-2xl bg-blue-50 border border-blue-100 flex items-center justify-center">
                 <img src="https://siakad.ikmi.ac.id/images/logo-avatar.png" class="w-6 h-6 object-contain">
             </div>
        </div>
    </nav>

    <main class="max-w-xl mx-auto p-5 space-y-8">
        <div class="px-2">
            <h2 class="text-3xl font-extrabold text-slate-900 leading-tight tracking-tight">Kirim Materi &<br><span class="text-blue-700">Tugas Kuliah</span></h2>
            <p class="text-slate-400 text-xs font-medium mt-2">Pastikan berkas sudah sesuai instruksi dosen pengampu.</p>
        </div>

        <?php if(isset($_GET['status'])): ?>
            <div class="bg-emerald-500 text-white p-4 rounded-3xl text-xs font-bold flex items-center gap-3 shadow-lg animate-bounce">
                <i class="fas fa-check-circle text-lg"></i> Permintaan Anda berhasil diproses.
            </div>
        <?php endif; ?>

        <div class="space-y-6">
            <?php while($t = mysqli_fetch_assoc($query_tugas)): ?>
            <div class="premium-card p-6 relative overflow-hidden group text-left">
                <div class="absolute -right-4 top-10 opacity-[0.03] rotate-90 text-4xl font-black pointer-events-none uppercase">IKMI SMART</div>
                
                <div class="flex justify-between items-start mb-5">
                    <div class="flex-1 space-y-1">
                        <div class="flex items-center gap-2">
                            <span class="px-2 py-0.5 rounded-lg bg-blue-50 text-blue-700 text-[9px] font-black uppercase tracking-wider italic"><?= $t['mata_kuliah'] ?></span>
                            <span class="px-2 py-0.5 rounded-lg text-[9px] font-bold <?= $t['status_kumpul'] == 'Diterima' ? 'status-verified' : ($t['status_kumpul'] == 'Pending' ? 'status-waiting' : 'status-none') ?>">
                                <?= $t['status_kumpul'] ?? 'Belum Kirim' ?>
                            </span>
                        </div>
                        <h3 class="text-lg font-extrabold text-slate-800 leading-tight"><?= $t['judul'] ?></h3>
                        <p class="text-[10px] text-slate-400 font-bold uppercase tracking-tight flex items-center gap-1">
                            <i class="fas fa-user-tie text-[8px]"></i> <?= $t['nama_dosen'] ?>
                        </p>
                    </div>
                </div>

                <div class="flex flex-wrap items-center justify-between gap-3 pt-5 border-t border-slate-50 text-left">
                    <div class="flex items-center gap-2">
                        <div class="w-8 h-8 rounded-xl bg-rose-50 text-rose-500 flex items-center justify-center text-xs shadow-sm">
                            <i class="far fa-clock"></i>
                        </div>
                        <div>
                            <p class="text-[8px] font-bold text-slate-400 uppercase leading-none mb-1">Deadline</p>
                            <p class="text-[10px] font-black text-slate-700 leading-none"><?= date('d M, H:i', strtotime($t['deadline'])) ?></p>
                        </div>
                    </div>

                    <?php if($t['file_tugas']): ?>
                    <a href="../assets/uploads_tugas/<?= $t['file_tugas'] ?>" target="_blank" class="px-4 py-2 bg-slate-100 text-slate-600 rounded-xl text-[9px] font-black uppercase flex items-center gap-2 tap-scale border border-slate-200">
                        <i class="fas fa-eye text-xs"></i> Lihat Berkas
                    </a>
                    <?php endif; ?>
                </div>

                <div class="mt-6">
                    <?php if($t['status_kumpul'] == 'Diterima'): ?>
                        <div class="w-full py-3.5 bg-emerald-50 text-emerald-600 rounded-[20px] text-[10px] font-black uppercase text-center border border-emerald-100 flex items-center justify-center gap-2">
                           <i class="fas fa-shield-check"></i> Tugas Terverifikasi
                        </div>
                    <?php else: ?>
                        <div class="flex gap-2">
                            <button onclick="openModal('<?= $t['id_tugas'] ?>', '<?= $t['judul'] ?>')" 
                                    class="flex-1 py-4 btn-ikmi text-white rounded-[22px] text-[10px] font-black uppercase tracking-[0.1em] tap-scale flex items-center justify-center gap-2">
                                <i class="fas <?= $t['status_kumpul'] ? 'fa-sync' : 'fa-paper-plane' ?>"></i> 
                                <?= $t['status_kumpul'] ? 'Update Tugas' : 'Kirim Berkas' ?>
                            </button>

                            <?php if($t['status_kumpul'] == 'Pending'): ?>
                                <a href="?aksi=hapus&id_kumpul=<?= $t['id_kumpul'] ?>" 
                                   onclick="return confirm('Hapus pengiriman ini?')"
                                   class="w-14 h-13 bg-rose-50 text-rose-500 rounded-[22px] flex items-center justify-center border border-rose-100 tap-scale">
                                    <i class="fas fa-trash-can"></i>
                                </a>
                            <?php endif; ?>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
            <?php endwhile; ?>
        </div>
    </main>

    <div id="modalUpload" class="fixed inset-0 z-[100] bg-slate-900/60 backdrop-blur-sm hidden items-end justify-center px-4">
        <div class="bg-white w-full max-w-lg rounded-t-[3.5rem] p-8 pb-14 animate-sheet relative border-t-4 border-ikmi">
            <div class="w-12 h-1.5 bg-slate-200 rounded-full mx-auto mb-10 cursor-pointer" onclick="closeModal()"></div>
            
            <div class="mb-10 text-center">
                <div class="w-18 h-18 bg-blue-50 text-ikmi rounded-3xl flex items-center justify-center mx-auto mb-4 shadow-inner">
                    <i class="fas fa-camera-retro text-3xl"></i> 
                </div>
                <h2 class="text-2xl font-black text-slate-900 leading-tight uppercase">Upload Center</h2>
                <p id="mTitle" class="text-xs text-blue-600 font-bold mt-2 uppercase italic truncate px-6"></p>
            </div>

            <form action="" method="POST" enctype="multipart/form-data" class="space-y-8">
                <input type="hidden" name="id_tugas" id="mIdTugas">
                
                <div class="relative group">
                    <div class="border-3 border-dashed border-slate-100 rounded-[2.5rem] p-12 text-center bg-slate-50 group-hover:border-ikmi transition-all cursor-pointer">
                        <i class="fas fa-images text-5xl text-slate-200 mb-4 group-hover:scale-110 group-hover:text-ikmi transition-all"></i>
                        <p class="text-[11px] font-black text-slate-400 uppercase tracking-widest leading-relaxed" id="fileNameDisp">
                            Ambil Foto atau<br><span class="text-blue-500">Pilih dari Galeri</span>
                        </p>
                        <p class="text-[9px] text-slate-300 mt-2 font-bold italic">PDF/JPG/PNG/ZIP (Maks 10MB)</p>
                        <input type="file" name="file_tugas" accept="image/*, .pdf, .zip, .rar, .docx" class="absolute inset-0 opacity-0 cursor-pointer" required onchange="handleFile(this)">
                    </div>
                </div>

                <div class="grid grid-cols-2 gap-3 pt-4 text-center">
                    <button type="button" onclick="closeModal()" class="py-4 bg-slate-100 text-slate-500 rounded-2xl font-black uppercase text-[10px] tracking-widest tap-scale">Batal</button>
                    <button type="submit" name="submit_upload" class="py-4 btn-ikmi text-white rounded-2xl font-black uppercase text-[10px] tracking-widest shadow-lg tap-scale">Konfirmasi</button>
                </div>
            </form>
        </div>
    </div>

    <div class="fixed bottom-0 left-0 right-0 p-6 z-40 md:hidden">
        <div class="floating-nav h-22 rounded-[45px] shadow-[0_-15px_50px_-15px_rgba(0,51,102,0.15)] flex justify-around items-center px-8 border border-white">
            <a href="dashboard_mhs.php" class="text-slate-300 tap-scale flex flex-col items-center">
                <i class="fas fa-house-chimney text-xl"></i>
                <span class="text-[8px] font-black mt-1 uppercase">Home</span>
            </a>
            <div class="relative">
                <div class="w-18 h-18 bg-ikmi rounded-full flex items-center justify-center text-white shadow-2xl ikmi-glow border-[6px] border-[#F8F9FB] scale-110 -mt-4">
                    <i class="fas fa-file-upload text-xl text-ikmi-gold"></i>
                </div>
            </div>
            <a href="nilai.php" class="text-slate-300 tap-scale flex flex-col items-center">
                <i class="fas fa-chart-simple text-xl"></i>
                <span class="text-[8px] font-black mt-1 uppercase">Score</span>
            </a>
        </div>
    </div>

    <script>
        const modal = document.getElementById('modalUpload');
        function openModal(id, title, status) {
            if(status === 'Diterima') {
                alert("✓ Penugasan anda sudah terverifikasi dan telah dikunci.");
                return;
            }
            document.getElementById('mIdTugas').value = id;
            document.getElementById('mTitle').innerText = title;
            modal.style.display = 'flex';
        }
        function closeModal() { modal.style.display = 'none'; }
        function handleFile(input) {
            if (input.files && input.files[0]) {
                const fileName = input.files[0].name;
                document.getElementById('fileNameDisp').innerText = fileName;
                document.getElementById('fileNameDisp').style.color = "#003366";
            }
        }
        window.onclick = function(e) { if (e.target == modal) closeModal(); }
    </script>

</body>
</html>