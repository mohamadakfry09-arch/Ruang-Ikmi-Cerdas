<?php
// admin/daftar_mahasiswa.php
session_start();
include '../config/db_koneksi.php';

// 1. Proteksi Halaman (Admin & Dosen)
if (!isset($_SESSION['user_id']) || !in_array($_SESSION['role'], ['admin', 'dosen'])) {
    header('Location: ../index.php');
    exit();
}

// 2. Logika Hapus Mahasiswa (Hanya Admin)
if (isset($_GET['hapus']) && $_SESSION['role'] === 'admin') {
    $id = (int)$_GET['hapus'];
    $delete = mysqli_query($koneksi, "DELETE FROM mahasiswa WHERE id = $id");
    if ($delete) {
        $_SESSION['success'] = "Akses dicabut. Data mahasiswa telah dihapus.";
    } else {
        $_SESSION['error'] = "Gagal memproses permintaan: " . mysqli_error($koneksi);
    }
    header('Location: daftar_mahasiswa.php');
    exit();
}

// 3. Ambil Data Mahasiswa (Sesuaikan kolom 'prodi' jika sudah ditambahkan di database)
$mahasiswa = mysqli_query($koneksi, "SELECT * FROM mahasiswa ORDER BY nama ASC");

$success_msg = $_SESSION['success'] ?? null;
$error_msg = $_SESSION['error'] ?? null;
unset($_SESSION['success'], $_SESSION['error']);
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, viewport-fit=cover">
    <title>Basis Data Mahasiswa - IKMI Smart Campus</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap');
        
        body { 
            font-family: 'Plus Jakarta Sans', sans-serif; 
            background: #f1f5f9; 
            -webkit-tap-highlight-color: transparent; 
        }

        .glass-nav { 
            background: rgba(255, 255, 255, 0.85); 
            backdrop-filter: blur(15px); 
            -webkit-backdrop-filter: blur(15px); 
            border-bottom: 1px solid rgba(226, 232, 240, 0.8);
        }

        .bg-ikmi-gradient {
            background: linear-gradient(135deg, #1e3a8a 0%, #3b82f6 100%);
        }

        .tap-scale { transition: all 0.2s ease; }
        .tap-scale:active { transform: scale(0.95); }

        .prodi-badge {
            background: linear-gradient(90deg, #eff6ff 0%, #dbeafe 100%);
            color: #1e40af;
        }

        /* Animasi masuk */
        .fade-in-card {
            animation: fadeIn 0.5s ease forwards;
        }
        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(10px); }
            to { opacity: 1; transform: translateY(0); }
        }
    </style>
</head>
<body class="min-h-screen pb-20">

    <nav class="glass-nav sticky top-0 z-50 px-6 py-4 flex items-center justify-between pt-[env(safe-area-inset-top)]">
        <div class="flex items-center gap-4">
            <a href="dashboard_<?= $_SESSION['role'] ?>.php" class="w-10 h-10 bg-white border border-slate-200 rounded-2xl flex items-center justify-center text-slate-500 tap-scale shadow-sm">
                <i class="fas fa-arrow-left"></i>
            </a>
            <div>
                <h1 class="text-sm font-black text-slate-900 tracking-tight leading-none uppercase">Database</h1>
                <p class="text-[10px] text-blue-600 font-bold uppercase tracking-widest mt-1">SIAKAD IKMI</p>
            </div>
        </div>
        <img src="https://siakad.ikmi.ac.id/images/logo-avatar.png" class="w-9 h-9 rounded-xl border border-white shadow-sm">
    </nav>

    <main class="max-w-4xl mx-auto p-6 mt-2">
        
        <div class="flex flex-col gap-4 mb-8">
            <div class="relative w-full group">
                <span class="absolute inset-y-0 left-0 pl-5 flex items-center text-slate-400">
                    <i class="fas fa-search text-sm"></i>
                </span>
                <input type="text" id="mhsSearch" placeholder="Cari Mahasiswa atau NIM..." 
                    class="w-full pl-12 pr-6 py-4 bg-white border border-slate-100 rounded-[1.5rem] text-sm font-bold text-slate-700 outline-none focus:ring-4 focus:ring-blue-500/10 transition-all shadow-sm">
            </div>

            <?php if ($_SESSION['role'] === 'admin'): ?>
            <a href="tambah_mahasiswa.php" class="bg-ikmi-gradient text-white py-4 rounded-[1.5rem] font-black text-xs uppercase tracking-widest shadow-xl shadow-blue-200 flex items-center justify-center gap-3 tap-scale">
                <i class="fas fa-plus-circle text-lg"></i> Tambah Mahasiswa Baru
            </a>
            <?php endif; ?>
        </div>

        <?php if ($success_msg): ?>
            <div class="bg-emerald-500 text-white p-4 rounded-2xl mb-6 flex items-center gap-3 shadow-lg shadow-emerald-200 fade-in-card">
                <i class="fas fa-check-circle"></i>
                <span class="text-xs font-bold"><?= htmlspecialchars($success_msg) ?></span>
            </div>
        <?php endif; ?>

        <div class="space-y-4" id="mhsContainer">
            <?php if(mysqli_num_rows($mahasiswa) > 0): ?>
                <?php while($m = mysqli_fetch_assoc($mahasiswa)): ?>
                <div class="mhs-row bg-white p-5 rounded-[2.2rem] border border-slate-100 shadow-sm flex flex-col sm:flex-row sm:items-center justify-between gap-5 fade-in-card">
                    <div class="flex items-center gap-4 min-w-0">
                        <div class="w-14 h-14 bg-slate-50 border border-slate-100 text-blue-600 rounded-[1.2rem] flex items-center justify-center font-black text-xl shrink-0 shadow-inner uppercase">
                            <?= substr($m['nama'], 0, 1) ?>
                        </div>
                        
                        <div class="min-w-0">
                            <h3 class="font-extrabold text-slate-800 text-sm leading-tight m-nama truncate uppercase tracking-tight"><?= htmlspecialchars($m['nama']) ?></h3>
                            <div class="flex items-center gap-2 mt-1">
                                <p class="text-[10px] font-mono font-bold text-slate-400 m-nim"><?= htmlspecialchars($m['nim']) ?></p>
                                <span class="w-1 h-1 bg-slate-300 rounded-full"></span>
                                <span class="text-[9px] font-black text-blue-500 uppercase"><?= $m['kelas'] ?? 'Reguler' ?></span>
                            </div>
                            <div class="mt-2.5 inline-flex items-center px-3 py-1 rounded-full prodi-badge border border-blue-50">
                                <i class="fas fa-graduation-cap text-[8px] mr-2"></i>
                                <span class="text-[8px] font-black uppercase tracking-tighter"><?= $m['prodi'] ?? 'Teknik Informatika' ?></span>
                            </div>
                        </div>
                    </div>

                    <div class="flex items-center gap-2 pt-4 sm:pt-0 border-t sm:border-t-0 border-slate-50 justify-end">
                        <a href="edit_mahasiswa.php?id=<?= $m['id'] ?>" class="flex-1 sm:flex-none h-11 px-5 bg-blue-50 text-blue-600 rounded-2xl flex items-center justify-center gap-2 tap-scale font-bold text-[10px] uppercase tracking-wider">
                            <i class="fas fa-edit"></i> Edit
                        </a>
                        
                        <?php if ($_SESSION['role'] === 'admin'): ?>
                        <button onclick="confirmDelete(<?= $m['id'] ?>)" class="w-11 h-11 bg-rose-50 text-rose-500 rounded-2xl flex items-center justify-center tap-scale border border-rose-100/50">
                            <i class="fas fa-trash-alt"></i>
                        </button>
                        <?php endif; ?>
                    </div>
                </div>
                <?php endwhile; ?>
            <?php else: ?>
                <div class="text-center py-20">
                    <div class="w-20 h-20 bg-slate-200 rounded-full flex items-center justify-center mx-auto mb-4">
                        <i class="fas fa-users-slash text-2xl text-slate-400"></i>
                    </div>
                    <p class="text-slate-400 font-bold text-sm uppercase tracking-widest">Belum ada data mahasiswa</p>
                </div>
            <?php endif; ?>
        </div>

        <div class="mt-12 text-center opacity-40">
            <p class="text-[9px] font-black text-slate-400 uppercase tracking-[0.4em]">IKMI Smart Campus • secure system</p>
        </div>
    </main>

    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script>
        // Real-time Search Logic
        const searchInput = document.getElementById('mhsSearch');
        const rows = document.querySelectorAll('.mhs-row');

        searchInput.addEventListener('input', (e) => {
            const term = e.target.value.toLowerCase();
            rows.forEach(row => {
                const name = row.querySelector('.m-nama').textContent.toLowerCase();
                const nim = row.querySelector('.m-nim').textContent.toLowerCase();
                
                if (name.includes(term) || nim.includes(term)) {
                    row.style.display = 'flex';
                    row.classList.add('fade-in-card');
                } else {
                    row.style.display = 'none';
                }
            });
        });

        // iOS Style Confirmation
        function confirmDelete(id) {
            Swal.fire({
                title: 'Hapus Data?',
                text: "Akses login mahasiswa akan dicabut permanen.",
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#ef4444',
                cancelButtonColor: '#94a3b8',
                confirmButtonText: 'Ya, Hapus!',
                cancelButtonText: 'Batal',
                borderRadius: '2rem',
                customClass: {
                    title: 'font-black text-lg',
                    popup: 'rounded-[2.5rem] p-6'
                }
            }).then((result) => {
                if (result.isConfirmed) {
                    window.location.href = `?hapus=${id}`;
                }
            })
        }
    </script>
</body>
</html>