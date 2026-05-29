<?php
// config/db_koneksi.php

// ==========================================
// SIMULASI DATABASE HILANG / OFFLINE TOGGLE
// ==========================================
// Set ke `true` untuk mensimulasikan database hilang/terputus.
// Set ke `false` untuk mengembalikan ke koneksi database normal.
define('SIMULASI_DATABASE_HILANG', false);

$host = "localhost";
$user = "root";
$pass = "";
$db   = "ruang ikmi_cerdas";

// Inisialisasi variabel koneksi
$koneksi = null;

if (!SIMULASI_DATABASE_HILANG) {
    // Jalankan koneksi asli jika simulasi dinonaktifkan
    try {
        $koneksi = @mysqli_connect($host, $user, $pass, $db);
    } catch (mysqli_sql_exception $e) {
        $koneksi = false;
    }
}

// Cek kegagalan koneksi (koneksi bernilai false atau simulasi aktif)
if (!$koneksi || SIMULASI_DATABASE_HILANG) {
    // 1. Cek jika request adalah AJAX atau API (menerima JSON)
    $is_ajax = (!empty($_SERVER['HTTP_X_REQUESTED_WITH']) && strtolower($_SERVER['HTTP_X_REQUESTED_WITH']) == 'xmlhttprequest') 
        || (isset($_SERVER['HTTP_ACCEPT']) && strpos(strtolower($_SERVER['HTTP_ACCEPT']), 'application/json') !== false)
        || (isset($_SERVER['CONTENT_TYPE']) && strpos(strtolower($_SERVER['CONTENT_TYPE']), 'application/json') !== false)
        || (strpos($_SERVER['REQUEST_URI'], '/process') !== false)
        || (strpos($_SERVER['REQUEST_URI'], 'process_') !== false)
        || (strpos($_SERVER['REQUEST_URI'], 'get_') !== false)
        || (strpos($_SERVER['REQUEST_URI'], 'mark_') !== false);

    if ($is_ajax) {
        header('Content-Type: application/json; charset=utf-8');
        http_response_code(500);
        echo json_encode([
            'status' => 'error',
            'message' => 'Database Terputus! Koneksi ke database "ruang ikmi_cerdas" gagal atau sedang disimulasikan hilang.'
        ]);
        exit();
    }

    // 2. Tampilkan Halaman Error Premium jika berupa halaman biasa (HTML)
    ?>
    <!DOCTYPE html>
    <html lang="id">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Koneksi Database Terputus - Portal IKMI Cerdas</title>
        <script src="https://cdn.tailwindcss.com"></script>
        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
        <style>
            @import url('https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&family=Outfit:wght@400;500;600;700;800&display=swap');
            
            body {
                font-family: 'Plus Jakarta Sans', sans-serif;
                background-color: #0b0f19;
                overflow: hidden;
            }

            .font-outfit {
                font-family: 'Outfit', sans-serif;
            }

            /* Ambient Glowing Background Orbs */
            .glowing-orb {
                position: absolute;
                border-radius: 50%;
                filter: blur(130px);
                opacity: 0.15;
                z-index: 0;
                pointer-events: none;
                animation: float-around 20s ease-in-out infinite alternate;
            }

            .orb-primary {
                width: 500px;
                height: 500px;
                background: radial-gradient(circle, #4f46e5 0%, #3b82f6 100%);
                top: -10%;
                left: -10%;
                animation-duration: 25s;
            }

            .orb-secondary {
                width: 600px;
                height: 600px;
                background: radial-gradient(circle, #ec4899 0%, #8b5cf6 100%);
                bottom: -15%;
                right: -10%;
                animation-duration: 30s;
            }

            .orb-tertiary {
                width: 400px;
                height: 400px;
                background: radial-gradient(circle, #06b6d4 0%, #3b82f6 100%);
                top: 40%;
                left: 50%;
                transform: translate(-50%, -50%);
                animation-duration: 18s;
            }

            @keyframes float-around {
                0% {
                    transform: translate(0px, 0px) scale(1);
                }
                50% {
                    transform: translate(40px, -60px) scale(1.1);
                }
                100% {
                    transform: translate(-30px, 40px) scale(0.95);
                }
            }

            /* Glassmorphism Card */
            .glass-card {
                background: rgba(15, 23, 42, 0.45);
                backdrop-filter: blur(25px);
                -webkit-backdrop-filter: blur(25px);
                border: 1px solid rgba(255, 255, 255, 0.08);
                box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.5), 
                            0 0 40px 0 rgba(79, 70, 229, 0.08);
            }

            /* Database Broken Icon Animation */
            .db-glow {
                filter: drop-shadow(0 0 15px rgba(239, 68, 68, 0.4));
                animation: pulse-glow 2.5s infinite alternate;
            }

            @keyframes pulse-glow {
                0% {
                    filter: drop-shadow(0 0 8px rgba(239, 68, 68, 0.3));
                    transform: scale(1);
                }
                100% {
                    filter: drop-shadow(0 0 25px rgba(239, 68, 68, 0.6));
                    transform: scale(1.03);
                }
            }

            .btn-interactive {
                transition: all 0.4s cubic-bezier(0.16, 1, 0.3, 1);
            }

            .btn-interactive:hover {
                transform: translateY(-2px);
                box-shadow: 0 12px 20px -8px rgba(79, 70, 229, 0.5),
                            0 0 15px rgba(79, 70, 229, 0.3);
            }

            .btn-interactive:active {
                transform: translateY(1px);
            }

            /* Accordion slide-down transition */
            .details-content {
                max-height: 0;
                overflow: hidden;
                transition: max-height 0.5s cubic-bezier(0, 1, 0, 1);
            }

            .details-content.open {
                max-height: 1000px;
                transition: max-height 0.8s cubic-bezier(1, 0, 1, 0);
            }
        </style>
    </head>
    <body class="min-h-screen w-screen flex items-center justify-center p-4 md:p-8 relative select-none">

        <!-- Ambient backgrounds -->
        <div class="glowing-orb orb-primary"></div>
        <div class="glowing-orb orb-secondary"></div>
        <div class="glowing-orb orb-tertiary"></div>

        <div class="relative z-10 w-full max-w-lg glass-card rounded-[2.5rem] p-8 md:p-12 text-center text-white">
            
            <!-- Animated disconnected database visual -->
            <div class="relative inline-flex justify-center items-center mb-8">
                <div class="absolute w-24 h-24 bg-rose-500/10 rounded-full blur-xl animate-pulse"></div>
                
                <div class="relative db-glow flex items-center justify-center w-20 h-20 bg-rose-950/40 border border-rose-500/30 rounded-3xl">
                    <i class="fa-solid fa-database text-rose-500 text-4xl"></i>
                    <div class="absolute -bottom-1 -right-1 w-7 h-7 bg-red-600 rounded-full border-4 border-[#0b0f19] flex items-center justify-center">
                        <i class="fa-solid fa-bolt-lightning text-white text-[10px] animate-bounce"></i>
                    </div>
                </div>
            </div>

            <!-- Badges / Alerts -->
            <div class="flex justify-center mb-4">
                <span class="bg-rose-500/10 border border-rose-500/20 text-rose-400 text-[10px] font-black uppercase tracking-[0.2em] px-4 py-1.5 rounded-full">
                    Database Offline / Disconnected
                </span>
            </div>

            <h1 class="font-outfit text-2xl md:text-3xl font-extrabold tracking-tight text-white mb-3">
                Database Tidak Ditemukan!
            </h1>
            <p class="text-slate-400 text-sm leading-relaxed max-w-sm mx-auto mb-8 font-medium">
                Koneksi ke database <code class="text-indigo-400 font-mono font-bold bg-slate-900/60 px-2 py-1 rounded"><?php echo htmlspecialchars($db); ?></code> terputus atau tidak merespons di server.
            </p>

            <!-- Main Interactive Button to reconnect -->
            <button id="btn-reconnect" class="btn-interactive w-full py-4.5 bg-gradient-to-r from-indigo-600 to-blue-600 hover:from-indigo-500 hover:to-blue-500 text-white font-extrabold rounded-2xl text-xs uppercase tracking-[0.25em] flex items-center justify-center gap-3">
                <i id="btn-icon" class="fa-solid fa-circle-notch text-sm hidden animate-spin"></i>
                <span id="btn-text">Coba Hubungkan Kembali</span>
            </button>

            <!-- Technical details section -->
            <div class="mt-8 border-t border-slate-800/60 pt-6 text-left">
                <button onclick="toggleDetails()" class="flex items-center justify-between w-full text-slate-500 hover:text-slate-300 transition text-[11px] font-bold uppercase tracking-widest">
                    <span>Rincian Teknis Error</span>
                    <i id="accordion-chevron" class="fa-solid fa-chevron-down transition-transform duration-300"></i>
                </button>

                <div id="details-box" class="details-content mt-4">
                    <div class="bg-slate-950/80 border border-slate-800/80 rounded-2xl p-5 font-mono text-[11px] text-rose-400 space-y-2 leading-relaxed">
                        <div><span class="text-slate-500">Status:</span> Connection Fault (Simulated)</div>
                        <div><span class="text-slate-500">Driver:</span> mysqli_connect()</div>
                        <div><span class="text-slate-500">Host:</span> <?php echo htmlspecialchars($host); ?></div>
                        <div><span class="text-slate-500">Database:</span> <?php echo htmlspecialchars($db); ?></div>
                        <div class="pt-2 border-t border-slate-900 text-slate-300">
                            <span class="text-rose-500 font-bold">SQLSTATE[HY000] [1049]:</span> Unknown database '<?php echo htmlspecialchars($db); ?>' (Error disimulasikan via SIMULASI_DATABASE_HILANG)
                        </div>
                    </div>
                </div>
            </div>

            <div class="mt-8 text-center">
                <a href="javascript:location.reload()" class="text-xs font-bold text-slate-500 hover:text-indigo-400 transition">
                    <i class="fa-solid fa-rotate-right mr-1.5"></i> Refresh Halaman
                </a>
            </div>

        </div>

        <!-- Script to simulate reconnect attempt -->
        <script>
            function toggleDetails() {
                const box = document.getElementById('details-box');
                const chevron = document.getElementById('accordion-chevron');
                box.classList.toggle('open');
                if (box.classList.contains('open')) {
                    chevron.style.transform = 'rotate(180deg)';
                } else {
                    chevron.style.transform = 'rotate(0deg)';
                }
            }

            document.getElementById('btn-reconnect').addEventListener('click', function() {
                const btn = this;
                const icon = document.getElementById('btn-icon');
                const text = document.getElementById('btn-text');

                // Disable button and start loader
                btn.disabled = true;
                btn.style.opacity = '0.75';
                icon.classList.remove('hidden');
                text.textContent = 'Mencoba Menghubungkan...';

                setTimeout(() => {
                    // Revert UI and show temporary error toast or message
                    btn.disabled = false;
                    btn.style.opacity = '1';
                    icon.classList.add('hidden');
                    text.textContent = 'Gagal Terhubung. Coba Lagi';
                    
                    // Show notification in details
                    const box = document.getElementById('details-box');
                    box.classList.add('open');
                    document.getElementById('accordion-chevron').style.transform = 'rotate(180deg)';
                }, 1500);
            });
        </script>
    </body>
    </html>
    <?php
    exit();
}
?>