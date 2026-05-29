<?php
session_start();
include '../config/db_koneksi.php';

// 1. PROTEKSI LOGIN
if (!isset($_SESSION['mhs_id']) && !isset($_SESSION['user_id'])) {
    header('Location: ../index.php');
    exit();
}

// 2. IDENTIFIKASI USER
$is_dosen = isset($_SESSION['role']) && $_SESSION['role'] === 'dosen';
$user_id = $is_dosen ? $_SESSION['user_id'] : $_SESSION['mhs_id'];
$user_nama = $is_dosen ? $_SESSION['username'] : $_SESSION['mhs_nama'];
$user_role = $is_dosen ? 'dosen' : 'mahasiswa';

// Dashboard link logic
$dashboard_link = $is_dosen ? "dashboard_mhs.php" : "dashboard_dosen.php";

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

$chat_query = mysqli_query($koneksi, "SELECT * FROM diskusi ORDER BY created_at ASC");
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, viewport-fit=cover">
    <title>Forum Akademik - STMIK IKMI</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap');
        
        body { 
            font-family: 'Plus Jakarta Sans', sans-serif; 
            background-color: #f8fafc;
        }

        .chat-container {
            background-image: url('https://www.transparenttextures.com/patterns/cubes.png');
            background-color: #f1f5f9;
        }

        /* Bubble Styles */
        .bubble {
            max-width: 80%;
            padding: 12px 16px;
            font-size: 0.875rem;
            line-height: 1.5;
            position: relative;
            box-shadow: 0 2px 4px rgba(0,0,0,0.05);
        }

        .bubble-me {
            background: linear-gradient(135deg, #1e40af 0%, #3b82f6 100%);
            color: white;
            border-radius: 18px 18px 2px 18px;
        }

        .bubble-other {
            background: white;
            color: #1e293b;
            border-radius: 18px 18px 18px 2px;
            border: 1px solid #e2e8f0;
        }

        .bubble-dosen {
            background: #fffbeb;
            color: #92400e;
            border-radius: 18px 18px 18px 2px;
            border: 1px solid #fde68a;
        }

        .no-scrollbar::-webkit-scrollbar { display: none; }
        .tap-scale { transition: all 0.2s ease; }
        .tap-scale:active { transform: scale(0.95); }

        /* Animation */
        @keyframes popIn {
            from { opacity: 0; transform: translateY(10px) scale(0.95); }
            to { opacity: 1; transform: translateY(0) scale(1); }
        }
        .animate-pop { animation: popIn 0.3s cubic-bezier(0.34, 1.56, 0.64, 1); }
    </style>
</head>
<body class="flex flex-col h-screen max-w-4xl mx-auto border-x border-slate-200 shadow-2xl overflow-hidden">
    
    <nav class="bg-white border-b border-slate-200 px-6 py-4 flex items-center justify-between z-50">
        <div class="flex items-center gap-4">
            <a href="<?= $dashboard_link ?>" class="w-10 h-10 rounded-2xl bg-slate-100 flex items-center justify-center text-slate-600 hover:bg-indigo-600 hover:text-white transition-all tap-scale">
                <i class="fas fa-chevron-left"></i>
            </a>
            <div class="flex items-center gap-3">
                <div class="w-11 h-11 bg-indigo-600 rounded-2xl flex items-center justify-center text-white shadow-lg shadow-indigo-200">
                    <i class="fas fa-graduation-cap text-lg"></i>
                </div>
                <div>
                    <h1 class="text-sm font-extrabold text-slate-900 leading-none uppercase tracking-tight">Forum Diskusi</h1>
                    <p class="text-[10px] text-indigo-600 font-bold mt-1 uppercase tracking-widest flex items-center gap-1">
                        <span class="w-1.5 h-1.5 bg-emerald-500 rounded-full animate-pulse"></span> STMIK IKMI CIREBON
                    </p>
                </div>
            </div>
        </div>

        <div class="hidden sm:flex flex-col text-right">
            <span class="text-[10px] font-black text-slate-400 uppercase tracking-tighter">Login Sebagai</span>
            <span class="text-xs font-bold text-slate-700"><?= htmlspecialchars($user_nama) ?></span>
        </div>
    </nav>

    <div class="flex-1 overflow-y-auto p-6 space-y-6 chat-container no-scrollbar" id="chatBox">
        
        <div class="flex flex-col items-center justify-center py-6">
            <div class="bg-white px-6 py-3 rounded-[2rem] border border-slate-200 shadow-sm text-center max-w-xs">
                <i class="fas fa-shield-halved text-indigo-600 mb-2 block"></i>
                <p class="text-[10px] font-bold text-slate-500 uppercase tracking-widest leading-relaxed">Sistem Diskusi Terpadu. Gunakan bahasa yang sopan & akademis.</p>
            </div>
        </div>

        <?php while($c = mysqli_fetch_assoc($chat_query)): 
            $is_me = ($c['pengirim_id'] == $user_id && $c['role'] == $user_role);
            $is_dosen_msg = ($c['role'] == 'dosen');
        ?>
            <div class="flex <?= $is_me ? 'justify-end' : 'justify-start' ?> animate-pop">
                <div class="flex flex-col <?= $is_me ? 'items-end' : 'items-start' ?> max-w-[85%]">
                    
                    <div class="flex items-center gap-2 mb-1.5 px-2">
                        <?php if(!$is_me): ?>
                            <span class="text-[10px] font-extrabold uppercase tracking-tight <?= $is_dosen_msg ? 'text-amber-600' : 'text-indigo-600' ?>">
                                <?= $is_dosen_msg ? '<i class="fas fa-user-tie mr-1"></i> Dosen:' : '<i class="fas fa-user mr-1"></i>' ?> 
                                <?= htmlspecialchars($c['nama_pengirim']) ?>
                            </span>
                        <?php endif; ?>
                    </div>

                    <div class="bubble <?= $is_me ? 'bubble-me' : ($is_dosen_msg ? 'bubble-dosen' : 'bubble-other') ?>">
                        <p class="font-medium"><?= htmlspecialchars($c['pesan']) ?></p>
                        
                        <div class="flex items-center justify-end mt-2 gap-1.5 opacity-60">
                            <span class="text-[9px] font-bold italic"><?= date('H:i', strtotime($c['created_at'])) ?></span>
                            <?php if($is_me): ?>
                                <i class="fas fa-check-double text-[9px]"></i>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
            </div>
        <?php endwhile; ?>
    </div>

    <div class="bg-white border-t border-slate-200 p-4 lg:p-6">
        <form method="POST" class="flex gap-4 items-end bg-slate-50 border border-slate-200 p-2 rounded-[1.5rem] focus-within:border-indigo-500 focus-within:bg-white transition-all shadow-inner">
            <div class="flex-1 flex items-center min-h-[48px] px-3">
                <textarea name="pesan" id="msgInput" placeholder="Tanyakan sesuatu tentang perkuliahan..." required 
                    class="w-full bg-transparent border-none outline-none text-sm font-semibold text-slate-700 resize-none max-h-32 no-scrollbar" rows="1"></textarea>
            </div>
            <button type="submit" name="send_msg" class="w-12 h-12 bg-indigo-600 text-white rounded-2xl shadow-lg shadow-indigo-200 flex items-center justify-center tap-scale hover:bg-indigo-700 transition-colors shrink-0">
                <i class="fas fa-paper-plane"></i>
            </button>
        </form>
        <p class="text-center text-[9px] font-bold text-slate-400 mt-4 uppercase tracking-[0.2em]">© <?= date('Y') ?> STMIK IKMI CIREBON Platform</p>
    </div>

    <script>
        // Auto Scroll to Bottom
        const chatBox = document.getElementById("chatBox");
        chatBox.scrollTop = chatBox.scrollHeight;

        // Auto Resize Textarea
        const msgInput = document.getElementById("msgInput");
        msgInput.addEventListener("input", function() {
            this.style.height = "auto";
            this.style.height = (this.scrollHeight) + "px";
        });

        // Prevent empty submit on Enter (Allow Shift+Enter for new line)
        msgInput.addEventListener("keydown", function(e) {
            if (e.key === "Enter" && !e.shiftKey) {
                e.preventDefault();
                if(this.value.trim() !== "") {
                    this.form.querySelector('button[type="submit"]').click();
                }
            }
        });
    </script>
</body>
</html>