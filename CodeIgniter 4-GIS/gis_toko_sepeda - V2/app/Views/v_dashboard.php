<style>
    @import url('https://fonts.googleapis.com/css2?family=Outfit:wght@400;500;600;700;800&display=swap');
    .dashboard-font {
        font-family: 'Outfit', sans-serif;
    }
    .modern-card {
        border-radius: 20px;
        border: none;
        overflow: hidden;
        transition: transform 0.3s cubic-bezier(0.175, 0.885, 0.32, 1.275), box-shadow 0.3s;
    }
    .modern-card:hover {
        transform: translateY(-8px);
        box-shadow: 0 15px 30px rgba(0,0,0,0.15) !important;
    }
    .bg-glass {
        background: rgba(255, 255, 255, 0.85);
        backdrop-filter: blur(12px);
        -webkit-backdrop-filter: blur(12px);
        border: 1px solid rgba(255, 255, 255, 0.6);
        border-radius: 20px;
    }
    .table-modern {
        border-collapse: separate;
        border-spacing: 0 10px;
    }
    .table-modern tr {
        background-color: #fff;
        box-shadow: 0 2px 8px rgba(0,0,0,0.03);
        border-radius: 10px;
        transition: all 0.2s;
    }
    .table-modern tr:hover {
        transform: scale(1.01);
        box-shadow: 0 5px 15px rgba(25, 135, 84, 0.1);
    }
    .table-modern td, .table-modern th {
        border: none;
        padding: 15px 20px;
        vertical-align: middle;
    }
    .table-modern th {
        background-color: transparent !important;
        color: #888 !important;
        font-weight: 600;
        text-transform: uppercase;
        font-size: 0.85rem;
        letter-spacing: 0.5px;
    }
    .table-modern td:first-child { border-top-left-radius: 10px; border-bottom-left-radius: 10px; }
    .table-modern td:last-child { border-top-right-radius: 10px; border-bottom-right-radius: 10px; }
</style>

<div class="row dashboard-font mb-4">
    <div class="col-12">
        <div class="p-5 bg-glass shadow-sm position-relative overflow-hidden mb-4">
            <!-- Blur Orbs -->
            <div class="position-absolute" style="top: -50px; left: -50px; width: 250px; height: 250px; background: rgba(32, 201, 151, 0.15); border-radius: 50%; filter: blur(40px);"></div>
            <div class="position-absolute" style="bottom: -50px; right: -50px; width: 300px; height: 300px; background: rgba(25, 135, 84, 0.1); border-radius: 50%; filter: blur(50px);"></div>
            
            <div style="z-index: 2; position: relative;">
                <div class="row align-items-center">
                    <div class="col-lg-8">
                        <div class="d-inline-flex align-items-center justify-content-center bg-success text-white rounded-circle mb-3 shadow-sm" style="width: 60px; height: 60px;">
                            <i class="mdi mdi-hand-wave mdi-24px"></i>
                        </div>
                        <h1 class="font-weight-bold text-dark mb-2" style="font-weight: 800; letter-spacing: -0.5px;">Selamat Datang, <?= session('nama') ?>!</h1>
                        <p class="text-secondary mb-4" style="font-size: 1.1rem; line-height: 1.6; max-width: 600px;">
                            Jelajahi, kelola, dan temukan berbagai toko sepeda di wilayah Kisaran dan Tanjungbalai melalui Sistem Informasi Geografis interaktif kami.
                        </p>
                        
                        <div class="d-flex flex-wrap gap-2">
                            <a href="<?= base_url('Lokasi/pemetaan') ?>" class="btn btn-success px-4 py-2 rounded-pill shadow-sm" style="font-weight: 600;">
                                <i class="mdi mdi-map-search me-1"></i> Eksplorasi Peta
                            </a>
                            <a href="<?= base_url('Lokasi') ?>" class="btn btn-outline-success px-4 py-2 rounded-pill" style="font-weight: 600;">
                                <i class="mdi mdi-format-list-bulleted me-1"></i> Data Lokasi
                            </a>
                        </div>
                    </div>
                    <div class="col-lg-4 d-none d-lg-flex justify-content-end">
                        <img src="<?= base_url('assets/dist/assets/images/dashboard/circle.svg') ?>" alt="Decoration" class="img-fluid opacity-25" style="max-height: 200px;">
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="row dashboard-font mb-4">
    <div class="col-md-4 stretch-card grid-margin mb-md-0 mb-4">
        <div class="card modern-card shadow-sm text-white" style="background: linear-gradient(135deg, #198754 0%, #20c997 100%);">
            <div class="card-body position-relative">
                <i class="mdi mdi-map-marker-multiple mdi-48px position-absolute" style="right: 20px; top: 30px; opacity: 0.2;"></i>
                <h4 class="font-weight-normal mb-3 text-white" style="font-weight: 600;">Total Toko Terdata</h4>
                <h2 class="mb-1 display-4 text-white" style="font-weight: 800;"><?= isset($totalLokasi) ? $totalLokasi : 0 ?></h2>
                <h6 class="card-text text-white opacity-75">Toko Sepeda Keseluruhan</h6>
            </div>
        </div>
    </div>
    <div class="col-md-4 stretch-card grid-margin mb-md-0 mb-4">
        <div class="card modern-card shadow-sm text-white" style="background: linear-gradient(135deg, #0dcaf0 0%, #0aa2c0 100%);">
            <div class="card-body position-relative">
                <i class="mdi mdi-city mdi-48px position-absolute" style="right: 20px; top: 30px; opacity: 0.2;"></i>
                <h4 class="font-weight-normal mb-3 text-white" style="font-weight: 600;">Wilayah Kisaran</h4>
                <h2 class="mb-1 display-4 text-white" style="font-weight: 800;"><?= isset($totalKisaran) ? $totalKisaran : 0 ?></h2>
                <h6 class="card-text text-white opacity-75">Toko Sepeda Aktif</h6>
            </div>
        </div>
    </div>
    <div class="col-md-4 stretch-card grid-margin">
        <div class="card modern-card shadow-sm text-white" style="background: linear-gradient(135deg, #fd7e14 0%, #e8590c 100%);">
            <div class="card-body position-relative">
                <i class="mdi mdi-home-modern mdi-48px position-absolute" style="right: 20px; top: 30px; opacity: 0.2;"></i>
                <h4 class="font-weight-normal mb-3 text-white" style="font-weight: 600;">Tanjungbalai</h4>
                <h2 class="mb-1 display-4 text-white" style="font-weight: 800;"><?= isset($totalTanjungbalai) ? $totalTanjungbalai : 0 ?></h2>
                <h6 class="card-text text-white opacity-75">Toko Sepeda Aktif</h6>
            </div>
        </div>
    </div>
</div>

<div class="row dashboard-font">
    <!-- Tabel Data Terbaru -->
    <div class="col-lg-8 grid-margin stretch-card">
        <div class="card modern-card shadow-sm w-100">
            <div class="card-body p-4">
                <div class="d-flex justify-content-between align-items-center mb-4">
                    <h4 class="card-title text-dark mb-0" style="font-weight: 700;">Data Toko Terbaru</h4>
                    <a href="<?= base_url('Lokasi') ?>" class="btn btn-sm btn-light text-success" style="font-weight: 600;">Lihat Semua</a>
                </div>
                
                <div class="table-responsive">
                    <table class="table table-modern">
                        <thead>
                            <tr>
                                <th>Nama Toko</th>
                                <th>Wilayah/Alamat</th>
                                <th>Koordinat</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php 
                            if(isset($lokasi) && is_array($lokasi)): 
                                // Mengambil 5 data terakhir (asumsi data terbaru ada di akhir atau bisa di reverse)
                                $recentLokasi = array_reverse($lokasi);
                                $recentLokasi = array_slice($recentLokasi, 0, 5);
                                foreach($recentLokasi as $row):
                            ?>
                            <tr>
                                <td>
                                    <div class="d-flex align-items-center">
                                        <div class="bg-success text-white rounded-circle d-flex justify-content-center align-items-center me-3" style="width: 40px; height: 40px; min-width: 40px;">
                                            <i class="mdi mdi-store"></i>
                                        </div>
                                        <div>
                                            <h6 class="mb-0 text-dark" style="font-weight: 600;"><?= esc($row['nama_lokasi']) ?></h6>
                                        </div>
                                    </div>
                                </td>
                                <td>
                                    <p class="mb-0 text-secondary text-truncate" style="max-width: 200px; font-size: 0.9rem;"><?= esc($row['alamat_lokasi']) ?></p>
                                </td>
                                <td>
                                    <span class="badge bg-light text-dark border"><i class="mdi mdi-crosshairs-gps me-1 text-success"></i><?= esc($row['latitude']) ?>, <?= esc($row['longitude']) ?></span>
                                </td>
                            </tr>
                            <?php endforeach; else: ?>
                            <tr>
                                <td colspan="3" class="text-center text-secondary py-4">Belum ada data toko.</td>
                            </tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
    
    <!-- Mini Map / Chart Section -->
    <div class="col-lg-4 grid-margin stretch-card">
        <div class="card modern-card shadow-sm w-100">
            <div class="card-body p-4 d-flex flex-column">
                <h4 class="card-title text-dark mb-4" style="font-weight: 700;">Sebaran Wilayah</h4>
                <div class="flex-grow-1 d-flex flex-column justify-content-center align-items-center">
                    <div style="width: 100%; max-width: 220px;">
                        <canvas id="regionChart"></canvas>
                    </div>
                </div>
                <div class="mt-4 border-top pt-3">
                    <div class="d-flex justify-content-between align-items-center mb-2">
                        <span class="text-secondary"><i class="mdi mdi-circle text-info me-2"></i>Kisaran</span>
                        <span class="font-weight-bold text-dark"><?= isset($totalKisaran) ? $totalKisaran : 0 ?> Toko</span>
                    </div>
                    <div class="d-flex justify-content-between align-items-center mb-2">
                        <span class="text-secondary"><i class="mdi mdi-circle text-warning me-2"></i>Tanjungbalai</span>
                        <span class="font-weight-bold text-dark"><?= isset($totalTanjungbalai) ? $totalTanjungbalai : 0 ?> Toko</span>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Full Map Section -->
<div class="row dashboard-font mt-2">
    <div class="col-12 grid-margin stretch-card">
        <div class="card modern-card shadow-sm w-100">
            <div class="card-body p-4">
                <div class="d-flex justify-content-between align-items-center mb-4">
                    <h4 class="card-title text-dark mb-0" style="font-weight: 700;">Peta Interaktif Toko Sepeda</h4>
                    <span class="badge bg-success-light text-success px-3 py-2 rounded-pill" style="background: rgba(25, 135, 84, 0.1);"><i class="mdi mdi-check-circle me-1"></i> Live Map</span>
                </div>
                <div id="dashboardMap" style="height: 450px; width: 100%; border-radius: 15px; z-index: 1; border: 1px solid #eaeaea;"></div>
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
    document.addEventListener("DOMContentLoaded", function() {
        // Initialize Leaflet Map
        var map = L.map('dashboardMap').setView([2.97, 99.78], 11);
        
        L.tileLayer('https://{s}.basemaps.cartocdn.com/rastertiles/voyager/{z}/{x}/{y}{r}.png', {
            maxZoom: 19,
            attribution: '&copy; <a href="https://www.openstreetmap.org/copyright">OpenStreetMap</a> contributors &copy; <a href="https://carto.com/attributions">CARTO</a>'
        }).addTo(map);

        // Custom green icon
        var greenIcon = L.icon({
            iconUrl: 'https://raw.githubusercontent.com/pointhi/leaflet-color-markers/master/img/marker-icon-2x-green.png',
            shadowUrl: 'https://cdnjs.cloudflare.com/ajax/libs/leaflet/0.7.7/images/marker-shadow.png',
            iconSize: [25, 41],
            iconAnchor: [12, 41],
            popupAnchor: [1, -34],
            shadowSize: [41, 41]
        });

        <?php if(isset($lokasi)): foreach($lokasi as $row): ?>
            var marker = L.marker([<?= $row['latitude'] ?>, <?= $row['longitude'] ?>], {icon: greenIcon}).addTo(map);
            marker.bindPopup("<div style='font-family: Outfit, sans-serif;'><h6 style='margin:0 0 5px 0; color:#198754; font-weight:700;'><?= addslashes($row['nama_lokasi']) ?></h6><p style='margin:0; font-size:12px; color:#555;'><?= addslashes($row['alamat_lokasi']) ?></p></div>");
        <?php endforeach; endif; ?>

        // Initialize Chart.js Doughnut
        var ctx = document.getElementById('regionChart').getContext('2d');
        var regionChart = new Chart(ctx, {
            type: 'doughnut',
            data: {
                labels: ['Kisaran', 'Tanjungbalai', 'Lainnya'],
                datasets: [{
                    data: [
                        <?= isset($totalKisaran) ? $totalKisaran : 0 ?>, 
                        <?= isset($totalTanjungbalai) ? $totalTanjungbalai : 0 ?>,
                        <?= isset($totalLokasi) ? $totalLokasi - ($totalKisaran + $totalTanjungbalai) : 0 ?>
                    ],
                    backgroundColor: [
                        '#0dcaf0', // Teal for Kisaran
                        '#fd7e14', // Orange for Tanjungbalai
                        '#198754'  // Green for Lainnya
                    ],
                    borderWidth: 0,
                    hoverOffset: 6
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                cutout: '75%',
                plugins: {
                    legend: {
                        display: false // Hide legend to save space, we made a custom one
                    },
                    tooltip: {
                        backgroundColor: 'rgba(255, 255, 255, 0.9)',
                        titleColor: '#333',
                        bodyColor: '#555',
                        borderColor: '#ddd',
                        borderWidth: 1,
                        padding: 10,
                        boxPadding: 4,
                        usePointStyle: true
                    }
                }
            }
        });
    });
</script>
