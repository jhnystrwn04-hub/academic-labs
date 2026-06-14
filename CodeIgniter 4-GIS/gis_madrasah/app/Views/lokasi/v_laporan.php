<style>
@media print {
    /* Sembunyikan elemen yang tidak perlu saat dicetak */
    .no-print { display: none !important; }
    
    /* Reset layout wrapper agar content-wrapper tercetak full */
    aside, header, #theme-toggle, footer, .sidebar, .navbar { display: none !important; }
    
    body { background-color: #fff !important; color: #000 !important; }
    main { padding: 0 !important; margin: 0 !important; }
    
    /* Hilangkan background card dan border agar cetakan bersih */
    .bg-white, .dark\:bg-gray-800 { background-color: #fff !important; }
    .shadow-sm, .shadow-md, .shadow-lg { box-shadow: none !important; }
    .border, .border-gray-100, .dark\:border-gray-700 { border: none !important; }
    
    /* Pastikan warna teks print hitam pekat */
    .text-gray-900, .dark\:text-white, .text-gray-600, .dark\:text-gray-300, .text-gray-500, .dark\:text-gray-400 {
        color: #000 !important;
    }
    
    /* Gaya tabel cetak */
    table { width: 100% !important; border-collapse: collapse !important; margin-top: 20px !important; }
    th, td { border: 1px solid #333 !important; padding: 8px 12px !important; font-size: 11px !important; color: #000 !important; text-align: left !important; }
    th { background-color: #f3f4f6 !important; font-weight: bold !important; -webkit-print-color-adjust: exact; print-color-adjust: exact; }
    td.text-center, th.text-center { text-align: center !important; }
}
</style>

<div class="bg-white dark:bg-gray-800 rounded-2xl shadow-sm border border-gray-100 dark:border-gray-700 overflow-hidden transition-colors duration-200">
    <div class="p-6 md:p-8">
        
        <!-- Button Actions Bar (Modern SaaS Style) -->
        <div class="flex flex-col sm:flex-row justify-between items-stretch sm:items-center gap-4 mb-8 pb-6 border-b border-gray-100 dark:border-gray-700 no-print">
            <div>
                <a href="<?= base_url('Lokasi') ?>" class="inline-flex items-center justify-center gap-2 px-4 py-2.5 bg-white dark:bg-gray-850 border border-gray-200 dark:border-gray-700 text-gray-700 dark:text-gray-200 text-sm font-semibold rounded-xl hover:bg-gray-50 dark:hover:bg-gray-750 transition-all shadow-sm">
                    <svg class="w-4 h-4 text-gray-500 dark:text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path></svg>
                    Kembali
                </a>
            </div>
            
            <div class="flex flex-col sm:flex-row items-stretch sm:items-center gap-3">
                <!-- Button Cetak -->
                <button onclick="window.print()" class="inline-flex items-center justify-center gap-2 px-4 py-2.5 bg-gradient-to-r from-blue-500 to-indigo-600 hover:from-blue-600 hover:to-indigo-700 text-white text-sm font-semibold rounded-xl transition-all shadow-md shadow-blue-500/20 hover:shadow-lg hover:shadow-blue-500/30 transform hover:-translate-y-0.5 active:translate-y-0">
                    <svg class="w-4.5 h-4.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z"></path></svg>
                    Cetak Print
                </button>
                
                <!-- Button Export PDF -->
                <a href="<?= base_url('Lokasi/exportPDF') ?>" target="_blank" class="inline-flex items-center justify-center gap-2 px-4 py-2.5 bg-gradient-to-r from-rose-500 to-red-600 hover:from-rose-600 hover:to-red-700 text-white text-sm font-semibold rounded-xl transition-all shadow-md shadow-red-500/20 hover:shadow-lg hover:shadow-red-500/30 transform hover:-translate-y-0.5 active:translate-y-0">
                    <svg class="w-4.5 h-4.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 21h10a2 2 0 002-2V9.414a1 1 0 00-.293-.707l-5.414-5.414A1 1 0 0012.586 3H7a2 2 0 00-2 2v14a2 2 0 002 2z"></path></svg>
                    Ekspor PDF
                </a>
                
                <!-- Button Export Excel -->
                <a href="<?= base_url('Lokasi/exportExcel') ?>" class="inline-flex items-center justify-center gap-2 px-4 py-2.5 bg-gradient-to-r from-emerald-500 to-green-600 hover:from-emerald-600 hover:to-green-700 text-white text-sm font-semibold rounded-xl transition-all shadow-md shadow-green-500/20 hover:shadow-lg hover:shadow-green-500/30 transform hover:-translate-y-0.5 active:translate-y-0">
                    <svg class="w-4.5 h-4.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 17v-2m3 2v-4m3 4v-6m2 10H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path></svg>
                    Ekspor Excel
                </a>
            </div>
        </div>

        <!-- Laporan Header -->
        <div class="text-center mb-8 mt-2">
            <h3 class="text-xl md:text-2xl font-black text-gray-900 dark:text-white uppercase tracking-tight mb-2">LAPORAN DATA SEKOLAH MIS / MADRASAH</h3>
            <h5 class="text-sm md:text-base font-semibold text-[#2b5797] dark:text-blue-400 mb-3">Wilayah Kisaran dan Tanjungbalai</h5>
            <div class="inline-flex items-center gap-1.5 px-3 py-1 bg-gray-50 dark:bg-gray-900/50 text-gray-500 dark:text-gray-400 text-xs font-semibold rounded-full border border-gray-100 dark:border-gray-800 no-print">
                <svg class="w-3.5 h-3.5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path></svg>
                Tanggal Cetak: <?= date('d F Y') ?>
            </div>
            <!-- Custom decorative border -->
            <div class="h-0.5 w-full bg-gradient-to-r from-transparent via-[#2b5797] to-transparent opacity-30 mt-6 mb-2"></div>
        </div>

        <!-- Laporan Table -->
        <div class="overflow-x-auto rounded-xl border border-gray-200 dark:border-gray-700">
            <table class="w-full text-left text-sm whitespace-nowrap">
                <thead class="bg-gray-50 dark:bg-gray-900/50 text-gray-500 dark:text-gray-400 font-semibold uppercase tracking-wider text-xs border-b border-gray-200 dark:border-gray-700">
                    <tr>
                        <th scope="col" class="px-6 py-4 text-center w-16">No</th>
                        <th scope="col" class="px-6 py-4">Nama Lokasi</th>
                        <th scope="col" class="px-6 py-4">Alamat Lokasi</th>
                        <th scope="col" class="px-6 py-4 text-center">Latitude</th>
                        <th scope="col" class="px-6 py-4 text-center">Longitude</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100 dark:divide-gray-800">
                    <?php if (!empty($lokasi)) : ?>
                        <?php $no = 1; foreach ($lokasi as $row) : ?>
                            <tr class="hover:bg-gray-50 dark:hover:bg-gray-850/50 transition-colors">
                                <td class="px-6 py-4 text-center text-gray-500 dark:text-gray-400 font-medium"><?= $no++ ?></td>
                                <td class="px-6 py-4 font-bold text-gray-900 dark:text-white"><?= esc($row['nama_lokasi']) ?></td>
                                <td class="px-6 py-4 text-gray-600 dark:text-gray-300 max-w-xs truncate" title="<?= esc($row['alamat_lokasi']) ?>"><?= esc($row['alamat_lokasi']) ?></td>
                                <td class="px-6 py-4 text-center font-mono text-xs text-gray-500 dark:text-gray-400"><?= $row['latitude'] ?></td>
                                <td class="px-6 py-4 text-center font-mono text-xs text-gray-500 dark:text-gray-400"><?= $row['longitude'] ?></td>
                            </tr>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="5" class="px-6 py-10 text-center text-gray-400 dark:text-gray-500">
                                Data lokasi tidak tersedia.
                            </td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>

    </div>
</div>