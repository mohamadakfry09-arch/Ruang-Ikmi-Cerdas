<?php while($n = mysqli_fetch_assoc($query_nilai)): ?>
<div class="bg-white rounded-[2.5rem] p-6 shadow-xl border border-slate-100 relative overflow-hidden">
    <div class="flex justify-between items-start mb-4">
        <div>
            <h3 class="font-bold text-slate-800 text-lg"><?= $n['matkul'] ?></h3>
            <p class="text-[10px] text-slate-400 uppercase font-black tracking-widest">Dosen: <?= $n['dosen_penginput'] ?></p>
        </div>
        
        <div class="w-12 h-12 <?= ($n['status_privasi'] == 'Dibuka') ? 'bg-indigo-600' : 'bg-slate-200' ?> text-white rounded-2xl flex items-center justify-center font-black text-xl shadow-lg">
            <?= ($n['status_privasi'] == 'Dibuka') ? $n['grade'] : '<i class="fas fa-lock text-slate-400 text-sm"></i>' ?>
        </div>
    </div>
    
    <?php if($n['status_privasi'] == 'Dibuka'): ?>
        <div class="grid grid-cols-3 gap-2 mt-6">
            <div class="bg-slate-50 p-3 rounded-2xl text-center">
                <p class="text-[8px] font-black text-slate-400 uppercase">Tugas</p>
                <p class="font-bold text-slate-700"><?= $n['tugas'] ?></p>
            </div>
            </div>
        <div class="mt-4 pt-4 border-t border-dashed border-slate-200 flex justify-between items-center">
            <span class="text-sm font-bold text-slate-500">Nilai Akhir</span>
            <span class="text-xl font-black text-indigo-600"><?= $n['akhir'] ?></span>
        </div>
    <?php else: ?>
        <div class="mt-6 bg-slate-50 rounded-2xl p-6 text-center border border-dashed border-slate-200">
            <i class="fas fa-user-shield text-slate-300 mb-2"></i>
            <p class="text-[10px] font-bold text-slate-400 uppercase tracking-widest">Nilai sedang diproses / Terkunci</p>
            <p class="text-[9px] text-slate-400 mt-1 italic">Hubungi dosen pengampu untuk info lebih lanjut.</p>
        </div>
    <?php endif; ?>
</div>
<?php endwhile; ?>