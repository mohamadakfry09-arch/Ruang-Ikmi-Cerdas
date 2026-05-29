<?php
session_start();
include '../config/db_koneksi.php';

// 1. PROTEKSI LOGIN (Mahasiswa atau Dosen)
if (!isset($_SESSION['mhs_id']) && !isset($_SESSION['user_id'])) {
    header('Location: ../index.php');
    exit();
}

// 2. IDENTIFIKASI USER
$is_dosen = isset($_SESSION['role']) && $_SESSION['role'] === 'dosen';
$user_id = $is_dosen ? $_SESSION['user_id'] : $_SESSION['mhs_id'];
$user_nama = $is_dosen ? $_SESSION['username'] : $_SESSION['mhs_nama'];
$user_role = $is_dosen ? 'dosen' : 'mahasiswa';

// Link Dashboard Otomatis
$dashboard_link = $is_dosen ? "dashboard_dosen.php" : "dashboard_mhs.php";

// 3. PROSES KIRIM PESAN
if (isset($_POST['send_msg'])) {
    $pesan = mysqli_real_escape_string($koneksi, trim($_POST['pesan']));
    
    if (!empty($pesan)) {
        $sql = "INSERT INTO diskusi (pengirim_id, nama_pengirim, role, pesan) 
                VALUES ('$user_id', '$user_nama', '$user_role', '$pesan')";
        mysqli_query($koneksi, $sql);
    }
    header("Location: " . $_SERVER['PHP_SELF']);
    exit();
}

// 4. AMBIL SEMUA PESAN
$chat_query = mysqli_query($koneksi, "SELECT * FROM diskusi ORDER BY created_at ASC");
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, viewport-fit=cover">
    <title>Forum Diskusi - STMIK IKMI</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap');
        
        body { font-family: 'Plus Jakarta Sans', sans-serif; background-color: #f1f5f9; }
        
        .chat-bg {
            background-color: #f8fafc;
            background-image: url("data:image/svg+xml,%3Csvg width='60' height='60' viewBox='0 0 60 60' xmlns='http://www.w3.org/2000/svg'%3E%3Cg fill='none' fill-rule='evenodd'%3E%3Cg fill='%23475569' fill-opacity='0.05'%3E%3Cpath d='M36 34v-4h-2v4h-4v2h4v4h2v-4h4v-2h-4zm0-30V0h-2v4h-4v2h4v4h2v-4h4v-2h-4zM6 34v-4H4v4H0v2h4v4h2v-4h4v-2H6zM6 4V0H4v4H0v2h4v4h2v-4h4v-2H6z'/%3E%3C/g%3E%3C/g%3E%3C/svg%3E");
        }

        .bubble { position: relative; max-width: 85%; padding: 12px 16px; box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.05); }
        .bubble-in { border-radius: 4px 20px 20px 20px; background: white; border: 1px solid #e2e8f0; }
        .bubble-out { border-radius: 20px 20px 4px 20px; background: #1e3a8a; color: white; }
        .bubble-dosen { border-left: 4px solid #f59e0b; background: #fffbeb; }

        .no-scrollbar::-webkit-scrollbar { display: none; }
        .tap-scale { transition: transform 0.2s ease; }
        .tap-scale:active { transform: scale(0.96); }

        @keyframes fadeIn { from { opacity: 0; transform: translateY(10px); } to { opacity: 1; transform: translateY(0); } }
        .animate-msg { animation: fadeIn 0.3s ease-out forwards; }
    </style>
</head>
<body class="flex flex-col h-screen max-w-4xl mx-auto bg-white shadow-2xl relative border-x border-slate-200">
    
    <nav class="bg-white border-b border-slate-200 p-4 sticky top-0 z-50 flex items-center justify-between shadow-sm">
        <div class="flex items-center gap-4">
            <a href="<?= $dashboard_link ?>" class="w-10 h-10 rounded-2xl bg-slate-100 flex items-center justify-center text-slate-600 hover:bg-blue-600 hover:text-white transition-all tap-scale shadow-sm">
                <i class="fas fa-chevron-left"></i>
            </a>
            <div class="flex items-center gap-3">
                <div class="w-11 h-11 bg-blue-900 rounded-2xl p-1 shadow-inner flex items-center justify-center">
                    <img src="https://siakad.ikmi.ac.id/images/logo-avatar.png" class="w-8 h-8 object-contain">
                </div>
                <div class="min-w-0">
                    <h1 class="text-sm font-black text-slate-900 uppercase tracking-tight leading-none">Forum Akademik</h1>
                    <p class="text-[10px] text-blue-600 font-bold mt-1 uppercase flex items-center gap-1">
                        <span class="w-1.5 h-1.5 bg-emerald-500 rounded-full animate-pulse"></span>
                        STMIK IKMI Cirebon
                    </p>
                </div>
            </div>
        </div>
        <div class="flex items-center gap-2">
            <div class="hidden sm:block text-right mr-2">
                <p class="text-[9px] font-black text-slate-400 uppercase leading-none">User Active</p>
                <p class="text-xs font-bold text-slate-700"><?= explode(' ', $user_nama)[0] ?></p>
            </div>
            <a href="<?= $logout_link ?>" class="w-10 h-10 bg-rose-50 text-rose-500 rounded-2xl flex items-center justify-center tap-scale border border-rose-100">
                <i class="fas fa-power-off text-sm"></i>
            </a>
        </div>
    </nav>

    <div class="flex-1 overflow-y-auto p-5 space-y-6 chat-bg no-scrollbar" id="chatBox">
        
        <div class="flex justify-center mb-10">
            <div class="bg-white/80 backdrop-blur-md border border-slate-200 px-6 py-3 rounded-[2rem] text-center shadow-sm max-w-xs">
                <i class="fas fa-shield-halved text-blue-900 mb-1 block text-lg"></i>
                <p class="text-[10px] font-bold text-slate-500 uppercase tracking-widest leading-relaxed">Gunakan bahasa yang sopan & sesuai etika akademik.</p>
            </div>
        </div>

        <?php while($c = mysqli_fetch_assoc($chat_query)): 
            $is_me = ($c['pengirim_id'] == $user_id && $c['role'] == $user_role);
            $msg_role_dosen = ($c['role'] == 'dosen');
        ?>
            <div class="flex <?= $is_me ? 'justify-end' : 'justify-start' ?> animate-msg">
                <div class="flex flex-col <?= $is_me ? 'items-end' : 'items-start' ?> max-w-[85%]">
                    
                    <?php if(!$is_me): ?>
                        <div class="flex items-center gap-2 mb-1.5 px-2">
                            <span class="text-[10px] font-extrabold uppercase tracking-tight <?= $msg_role_dosen ? 'text-amber-600' : 'text-blue-900' ?>">
                                <?= $msg_role_dosen ? '<i class="fas fa-user-tie mr-1"></i> Dosen' : '<i class="fas fa-graduation-cap mr-1"></i> Mhs' ?>: 
                                <?= htmlspecialchars($c['nama_pengirim']) ?>
                            </span>
                        </div>
                    <?php endif; ?>

                    <div class="bubble <?= $is_me ? 'bubble-out' : ($msg_role_dosen ? 'bubble-in bubble-dosen' : 'bubble-in') ?>">
                        <p class="text-sm font-medium leading-relaxed"><?= htmlspecialchars($c['pesan']) ?></p>
                        
                        <div class="flex items-center justify-end mt-2 gap-1.5 opacity-60">
                            <span class="text-[9px] font-bold italic"><?= date('H:i', strtotime($c['created_at'])) ?></span>
                            <?php if($is_me): ?>
                                <i class="fas fa-check-double text-[9px] text-blue-200"></i>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
            </div>
        <?php endwhile; ?>
    </div>

    <div class="p-4 bg-white border-t border-slate-100">
        <form method="POST" class="flex gap-3 items-end">
            <div class="flex-1 bg-slate-50 border border-slate-200 rounded-[1.5rem] p-2 flex items-center transition-all focus-within:ring-2 focus-within:ring-blue-100 focus-within:bg-white focus-within:border-blue-500">
                <textarea name="pesan" id="msgInput" placeholder="Tulis pesan diskusi di sini..." required 
                    class="w-full bg-transparent border-none outline-none text-sm font-semibold text-slate-700 px-3 py-2 resize-none max-h-32 no-scrollbar" rows="1"></textarea>
            </div>
            <button type="submit" name="send_msg" class="w-12 h-12 bg-blue-900 text-white rounded-2xl shadow-xl shadow-blue-200 flex items-center justify-center tap-scale hover:bg-blue-800 shrink-0">
                <i class="fas fa-paper-plane text-lg"></i>
            </button>
        </form>
        <p class="text-center text-[8px] font-bold text-slate-300 mt-4 uppercase tracking-[0.4em]">STMIK IKMI Cirebon Platform © <?= date('Y') ?></p>
    </div>

    <script>
        // Auto Scroll ke bawah
        const chatBox = document.getElementById("chatBox");
        chatBox.scrollTop = chatBox.scrollHeight;

        // Auto resize textarea
        const msgInput = document.getElementById("msgInput");
        msgInput.addEventListener("input", function() {
            this.style.height = "auto";
            this.style.height = (this.scrollHeight) + "px";
        });

        // Dukungan "Enter" untuk kirim, "Shift+Enter" untuk baris baru
        msgInput.addEventListener("keydown", function(e) {
            if (e.key === "Enter" && !e.shiftKey) {
                e.preventDefault();
                this.form.submit();
            }
        });
    </script>
</body>
</html>