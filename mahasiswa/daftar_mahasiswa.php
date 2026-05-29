<?php
session_start();
include '../config/db_koneksi.php';

if (!isset($_SESSION['mhs_id'])) {
    header('Location: mahasiswa_login.php');
    exit();
}

// QUERY STABIL: Mengambil data dasar mahasiswa
// Pastikan tabel 'mahasiswa' memiliki kolom: nama, nim, id, kelas
$query_teman = mysqli_query($koneksi, "SELECT nama, nim, id, kelas FROM mahasiswa ORDER BY nama ASC");
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, viewport-fit=cover">
    <title>Daftar Mahasiswa - STMIK IKMI Cirebon</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap');
        
        body { 
            font-family: 'Plus Jakarta Sans', sans-serif; 
            background: #f8fafc; 
        }

        .bg-ikmi-gradient {
            background: linear-gradient(135deg, #1e3a8a 0%, #3b82f6 100%);
        }

        .merdeka-gold {
            background: linear-gradient(90deg, #fbbf24 0%, #f59e0b 100%);
        }

        .glass-header {
            background: rgba(30, 58, 138, 0.95);
            backdrop-filter: blur(15px);
            -webkit-backdrop-filter: blur(15px);
        }

        .tap-scale { transition: all 0.2s cubic-bezier(0.4, 0, 0.2, 1); }
        .tap-scale:active { transform: scale(0.96); opacity: 0.8; }

        /* Perbaikan CSS Ring */
        .search-ring:focus-within {
            outline: 2px solid #fbbf24;
        }

        .no-scrollbar::-webkit-scrollbar { display: none; }
    </style>
</head>
<body class="pb-28">

    <header class="glass-header sticky top-0 z-50 rounded-b-[2.5rem] shadow-2xl pt-[env(safe-area-inset-top)]">
        <div class="p-6">
            <div class="flex items-center justify-between mb-6">
                <div class="flex items-center gap-4">
                    <a href="dashboard_mhs.php" class="w-10 h-10 bg-white/10 rounded-2xl flex items-center justify-center text-white tap-scale border border-white/20">
                        <i class="fas fa-arrow-left"></i>
                    </a>
                    <div>
                        <h1 class="text-xl font-extrabold text-white tracking-tight leading-none">Mahasiswa</h1>
                        <span class="merdeka-gold text-[8px] font-black uppercase px-2 py-0.5 rounded-full text-blue-900 mt-2 inline-block italic">STMIK IKMI CIREBON</span>
                    </div>
                </div>
                <div class="text-right">
                    <p class="text-[10px] text-blue-200 font-bold uppercase leading-none mb-1">Jumlah</p>
                    <p class="text-lg font-black text-white leading-none"><?= mysqli_num_rows($query_teman) ?></p>
                </div>
            </div>

            <div class="relative search-ring bg-white/10 border border-white/20 rounded-2xl transition-all">
                <i class="fas fa-search absolute left-4 top-1/2 -translate-y-1/2 text-blue-200 text-sm"></i>
                <input type="text" id="searchInput" placeholder="Cari nama atau NIM teman..." 
                       class="w-full bg-transparent py-3.5 pl-11 pr-4 text-white placeholder:text-blue-200/60 outline-none font-bold text-sm">
            </div>
        </div>
    </header>

    <div class="max-w-md mx-auto p-5 space-y-4" id="studentList">
        <?php while($t = mysqli_fetch_assoc($query_teman)): ?>
        <div class="student-card bg-white p-4 rounded-[2rem] shadow-sm border border-slate-200 flex items-center gap-4 tap-scale group transition-all hover:border-blue-400" 
             data-nama="<?= strtolower($t['nama']) ?>" 
             data-nim="<?= $t['nim'] ?>">
            
            <div class="w-14 h-14 rounded-2xl shrink-0 overflow-hidden shadow-inner border border-slate-100 relative">
                <?php 
                // Cek fisik file foto di folder (menggunakan NIM sebagai nama file)
                $foto_path = "../uploads_profile/" . $t['nim'] . ".jpg";
                if(file_exists($foto_path)): 
                ?>
                    <img src="<?= $foto_path ?>" class="w-full h-full object-cover">
                <?php else: ?>
                    <div class="w-full h-full bg-indigo-50 flex items-center justify-center text-indigo-600 font-black text-xl uppercase italic">
                        <?= substr($t['nama'] ?? 'M', 0, 1) ?>
                    </div>
                <?php endif; ?>
                
                <div class="absolute -bottom-1 -right-1 bg-amber-500 text-white text-[7px] font-black px-1.5 py-0.5 rounded-tl-lg border border-white uppercase">
                    <?= htmlspecialchars($t['kelas'] ?? 'MHS') ?>
                </div>
            </div>

            <div class="flex-1 min-w-0">
                <h3 class="font-extrabold text-slate-800 text-sm truncate group-hover:text-blue-700 transition-colors">
                    <?= htmlspecialchars($t['nama']) ?>
                </h3>
                <div class="flex items-center gap-2 mt-1">
                    <span class="text-[10px] font-mono font-bold text-slate-400"><?= htmlspecialchars($t['nim']) ?></span>
                    <span class="w-1 h-1 bg-slate-300 rounded-full"></span>
                    <span class="flex items-center gap-1 text-[9px] font-black text-emerald-600 uppercase tracking-tighter bg-emerald-50 px-2 py-0.5 rounded-md border border-emerald-100">
                        <span class="w-1.5 h-1.5 bg-emerald-500 rounded-full animate-pulse"></span> Aktif
                    </span>
                </div>
            </div>

            <div class="w-8 h-8 bg-slate-50 rounded-full flex items-center justify-center text-slate-300 group-hover:bg-blue-600 group-hover:text-white transition-all shadow-sm">
                <i class="fas fa-chevron-right text-[10px]"></i>
            </div>
        </div>
        <?php endwhile; ?>

        <div id="noData" class="hidden py-12 text-center animate-bounce">
            <i class="fas fa-user-slash text-4xl text-slate-200 mb-4"></i>
            <p class="text-slate-400 font-bold text-sm">Yah, teman tidak ditemukan...</p>
        </div>
    </div>

    <nav class="md:hidden fixed bottom-6 left-6 right-6 h-20 bg-white/90 backdrop-blur-xl border border-slate-200 rounded-[2.5rem] shadow-2xl z-50 px-8 flex justify-around items-center">
        <a href="dashboard_mhs.php" class="flex flex-col items-center gap-1 text-slate-400 tap-scale">
            <i class="fas fa-house-user text-xl"></i>
            <span class="text-[8px] font-black uppercase">Home</span>
        </a>
        <a href="absensi.php" class="flex flex-col items-center gap-1 text-slate-400 tap-scale">
            <i class="fas fa-calendar-check text-xl"></i>
            <span class="text-[8px] font-black uppercase">Absen</span>
        </a>
        <a href="daftar_mahasiswa.php" class="flex flex-col items-center gap-1 text-blue-700 tap-scale">
            <div class="relative">
                <i class="fas fa-users text-xl"></i>
                <div class="absolute -top-1 -right-1 w-2.5 h-2.5 bg-amber-500 rounded-full border-2 border-white shadow-sm"></div>
            </div>
            <span class="text-[8px] font-black uppercase">Teman</span>
        </a>
        <a href="../process_auth_mhs.php?logout_mhs=1" onclick="return confirm('Apakah anda yakin ingin keluar?')" class="flex flex-col items-center gap-1 text-rose-500 tap-scale">
            <i class="fas fa-power-off text-xl"></i>
            <span class="text-[8px] font-black uppercase">Keluar</span>
        </a>
    </nav>

    <script>
        document.getElementById('searchInput').addEventListener('input', function(e) {
            const keyword = e.target.value.toLowerCase();
            const cards = document.querySelectorAll('.student-card');
            let found = false;

            cards.forEach(card => {
                const nama = card.getAttribute('data-nama');
                const nim = card.getAttribute('data-nim');
                
                if(nama.includes(keyword) || nim.includes(keyword)) {
                    card.style.display = 'flex';
                    found = true;
                } else {
                    card.style.display = 'none';
                }
            });

            document.getElementById('noData').style.display = found ? 'none' : 'block';
        });
    </script>

</body>
</html>