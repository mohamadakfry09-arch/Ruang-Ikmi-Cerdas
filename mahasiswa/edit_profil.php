<?php
session_start();
include '../config/db_koneksi.php';

if (!isset($_SESSION['mhs_id'])) {
    header('Location: mahasiswa_login.php');
    exit();
}

$mhs_id = $_SESSION['mhs_id'];
$query = mysqli_query($koneksi, "SELECT * FROM mahasiswa WHERE id = '$mhs_id'");
$data = mysqli_fetch_assoc($query);

// --- FITUR HAPUS FOTO ---
if (isset($_GET['action']) && $_GET['action'] == 'delete_photo') {
    $target_dir = "../uploads_profile/";
    if (!empty($data['foto']) && file_exists($target_dir . $data['foto'])) {
        unlink($target_dir . $data['foto']); // Hapus file fisik
    }
    // Update database jadi kosong
    mysqli_query($koneksi, "UPDATE mahasiswa SET foto='' WHERE id='$mhs_id'");
    header("Location: edit_profil.php?status=photo_deleted");
    exit();
}

// --- FITUR EDIT/UPDATE PROFIL ---
if (isset($_POST['update_profil'])) {
    $nama = mysqli_real_escape_string($koneksi, $_POST['nama']);
    $jurusan = mysqli_real_escape_string($koneksi, $_POST['jurusan']);
    $kelas = mysqli_real_escape_string($koneksi, $_POST['kelas']);
    
    $foto_name = $data['foto']; 
    if ($_FILES['foto']['name'] != "") {
        $target_dir = "../uploads_profile/";
        $file_ext = pathinfo($_FILES["foto"]["name"], PATHINFO_EXTENSION);
        $foto_name = "IMG_" . $mhs_id . "_" . time() . "." . $file_ext;
        $target_file = $target_dir . $foto_name;

        // Hapus foto lama jika ada
        if(!empty($data['foto']) && file_exists($target_dir . $data['foto'])) {
            unlink($target_dir . $data['foto']);
        }
        move_uploaded_file($_FILES["foto"]["tmp_name"], $target_file);
    }

    $update = mysqli_query($koneksi, "UPDATE mahasiswa SET nama='$nama', jurusan='$jurusan', kelas='$kelas', foto='$foto_name' WHERE id='$mhs_id'");

    if ($update) {
        $_SESSION['mhs_nama'] = $nama;
        header("Location: dashboard_mhs.php?status=updated");
        exit();
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no, viewport-fit=cover">
    <title>Profil Mahasiswa - STMIK IKMI Cirebon</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap');
        
        :root {
            --ikmi-navy: #003366;
            --ikmi-gold: #FFCC00;
        }

        body { 
            font-family: 'Plus Jakarta Sans', sans-serif; 
            background-color: #f8fafc;
        }

        .bg-navy { background-color: var(--ikmi-navy); }
        .text-navy { color: var(--ikmi-navy); }
        .border-navy { border-color: var(--ikmi-navy); }
        .bg-gold { background-color: var(--ikmi-gold); }

        .academic-card {
            background: #ffffff;
            border-radius: 20px;
            box-shadow: 0 4px 20px rgba(0, 51, 102, 0.08);
            border: 1px solid rgba(0, 51, 102, 0.05);
        }

        .input-academic {
            background: #F8F9FA;
            border: 1.5px solid #E9ECEF;
            transition: all 0.2s ease;
        }

        .input-academic:focus {
            background: #ffffff;
            border-color: var(--ikmi-navy);
            box-shadow: 0 0 0 4px rgba(0, 51, 102, 0.1);
            outline: none;
        }

        .tap-scale:active { transform: scale(0.97); }

        .glass-header {
            background: rgba(0, 51, 102, 0.95);
            backdrop-filter: blur(10px);
            -webkit-backdrop-filter: blur(10px);
        }

        .loader {
            display: none;
            border: 2px solid #f3f3f3;
            border-top: 2px solid var(--ikmi-gold);
            border-radius: 50%;
            width: 16px;
            height: 16px;
            animation: spin 1s linear infinite;
        }
        @keyframes spin { 0% { transform: rotate(0deg); } 100% { transform: rotate(360deg); } }
    </style>
</head>
<body class="antialiased pb-32">

    <nav class="glass-header sticky top-0 z-50 px-6 py-4 flex items-center justify-between safe-top border-b border-white/10 shadow-lg">
        <a href="dashboard_mhs.php" class="text-white p-2 tap-scale"><i class="fas fa-arrow-left"></i></a>
        <h1 class="font-bold text-white tracking-wide text-base uppercase">Informasi Akademik</h1>
        <img src="https://siakad.ikmi.ac.id/images/logo-avatar.png" class="w-8 h-8 object-contain">
    </nav>

    <main class="max-w-md mx-auto p-6">
        <form action="" method="POST" enctype="multipart/form-data" class="space-y-6" id="profileForm">
            
            <div class="flex flex-col items-center py-4">
                <div class="relative">
                    <div class="w-32 h-32 rounded-3xl overflow-hidden border-4 border-white shadow-xl bg-slate-200">
                        <img id="preview" 
                             src="<?= !empty($data['foto']) ? '../uploads_profile/'.$data['foto'] : 'https://ui-avatars.com/api/?name='.$data['nama'].'&background=003366&color=fff&size=128' ?>" 
                             class="w-full h-full object-cover">
                    </div>
                    
                    <label for="foto-input" class="absolute -bottom-2 -right-2 bg-gold text-navy w-10 h-10 rounded-xl flex items-center justify-center border-2 border-white shadow-lg cursor-pointer tap-scale">
                        <i class="fas fa-camera text-sm"></i>
                        <input type="file" id="foto-input" name="foto" class="hidden" accept="image/*" onchange="previewImage(event)">
                    </label>

                    <?php if(!empty($data['foto'])): ?>
                    <a href="?action=delete_photo" onclick="return confirm('Hapus foto profil saat ini?')" class="absolute -top-2 -right-2 bg-rose-500 text-white w-8 h-8 rounded-lg flex items-center justify-center border-2 border-white shadow-lg tap-scale">
                        <i class="fas fa-trash-alt text-xs"></i>
                    </a>
                    <?php endif; ?>
                </div>
                <div class="mt-4 text-center">
                    <span class="px-3 py-1 bg-navy/5 text-navy text-[10px] font-black uppercase tracking-widest rounded-full">Nomor Induk Mahasiswa</span>
                    <p class="text-sm font-extrabold text-slate-700 mt-1"><?= htmlspecialchars($data['nim']) ?></p>
                </div>
            </div>

            <div class="academic-card p-6 space-y-5">
                <div class="flex items-center gap-3 mb-2">
                    <div class="w-1 h-6 bg-gold rounded-full"></div>
                    <h2 class="text-sm font-black text-navy uppercase tracking-wider">Biodata Mahasiswa</h2>
                </div>

                <div class="space-y-4">
                    <div>
                        <label class="block text-[10px] font-black text-slate-400 uppercase mb-1.5 ml-1">Nama Lengkap</label>
                        <div class="relative">
                            <i class="fas fa-id-card absolute left-4 top-1/2 -translate-y-1/2 text-slate-300 text-xs"></i>
                            <input type="text" name="nama" value="<?= htmlspecialchars($data['nama']) ?>" required 
                                   class="w-full pl-11 pr-4 py-3.5 rounded-xl font-bold text-slate-700 text-sm input-academic">
                        </div>
                    </div>

                    <div>
                        <label class="block text-[10px] font-black text-slate-400 uppercase mb-1.5 ml-1">Program Studi</label>
                        <div class="relative">
                            <i class="fas fa-graduation-cap absolute left-4 top-1/2 -translate-y-1/2 text-slate-300 text-xs"></i>
                            <input type="text" name="jurusan" value="<?= htmlspecialchars($data['jurusan']) ?>"
                                   class="w-full pl-11 pr-4 py-3.5 rounded-xl font-bold text-slate-700 text-sm input-academic">
                        </div>
                    </div>

                    <div>
                        <label class="block text-[10px] font-black text-slate-400 uppercase mb-1.5 ml-1">Kode Kelas</label>
                        <div class="relative">
                            <i class="fas fa-users-rectangle absolute left-4 top-1/2 -translate-y-1/2 text-slate-300 text-xs"></i>
                            <input type="text" name="kelas" value="<?= htmlspecialchars($data['kelas']) ?>"
                                   class="w-full pl-11 pr-4 py-3.5 rounded-xl font-bold text-slate-700 text-sm input-academic">
                        </div>
                    </div>
                </div>
            </div>

            <div class="space-y-3">
                <button type="submit" name="update_profil" onclick="showLoading()"
                        class="w-full bg-navy text-white font-black py-4 rounded-2xl shadow-lg shadow-navy/20 tap-scale flex items-center justify-center gap-3 uppercase text-[11px] tracking-widest">
                    <span id="btnText">Simpan Data Profil</span>
                    <div class="loader" id="loadingIcon"></div>
                    <i class="fas fa-save" id="arrowIcon"></i>
                </button>

                <a href="dashboard_mhs.php" class="block text-center text-[10px] font-bold text-slate-400 uppercase tracking-widest py-2 tap-scale">
                    Batalkan Perubahan
                </a>
            </div>
        </form>
    </main>

    <nav class="fixed bottom-0 left-0 right-0 bg-white border-t border-slate-100 safe-bottom z-50 shadow-[0_-5px_15px_rgba(0,0,0,0.03)]">
        <div class="flex justify-around items-center h-20 px-4">
            <a href="dashboard_mhs.php" class="flex flex-col items-center gap-1 text-slate-400 tap-scale">
                <i class="fas fa-home-alt text-xl"></i>
                <span class="text-[8px] font-black uppercase">Beranda</span>
            </a>
            <div class="relative flex flex-col items-center">
                <div class="w-1.5 h-1.5 bg-navy rounded-full absolute -top-2"></div>
                <a href="edit_profil.php" class="flex flex-col items-center gap-1 text-navy tap-scale">
                    <i class="fas fa-user text-xl"></i>
                    <span class="text-[8px] font-black uppercase">Profil</span>
                </a>
            </div>
            <a href="absensi.php" class="flex flex-col items-center gap-1 text-slate-400 tap-scale">
                <i class="fas fa-calendar-check text-xl"></i>
                <span class="text-[8px] font-black uppercase">Absensi</span>
            </a>
            <a href="../process_auth_mhs.php?logout_mhs=1" class="flex flex-col items-center gap-1 text-rose-400 tap-scale">
                <i class="fas fa-power-off text-xl"></i>
                <span class="text-[8px] font-black uppercase">Keluar</span>
            </a>
        </div>
    </nav>

    <script>
        function previewImage(event) {
            const reader = new FileReader();
            const preview = document.getElementById('preview');
            preview.style.opacity = '0.5';
            
            reader.onload = function() {
                setTimeout(() => {
                    preview.src = reader.result;
                    preview.style.opacity = '1';
                }, 300);
            }
            reader.readAsDataURL(event.target.files[0]);
        }

        function showLoading() {
            document.getElementById('btnText').innerText = "MENYIMPAN...";
            document.getElementById('loadingIcon').style.display = "block";
            document.getElementById('arrowIcon').style.display = "none";
        }
    </script>
</body>
</html>