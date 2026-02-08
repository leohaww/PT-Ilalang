<?php 
session_start();
include '../includes/db_connect.php'; 

if (!isset($_SESSION['admin_logged_in'])) {
    header("Location: login.php");
    exit;
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Properti - Admin Ilalang</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.0/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;800&display=swap" rel="stylesheet">
    <style>
        :root {
            --primary-green: #2c5f2d;
            --dark-green: #1a3a1b;
            --sidebar-width: 280px;
        }
        body { background: #f4f7f4; font-family: 'Inter', sans-serif; overflow-x: hidden; }
        .card-form { border-radius: 15px; border: none; box-shadow: 0 5px 20px rgba(0,0,0,0.05); }
        .btn-primary { background: var(--primary-green); border: none; padding: 12px 30px; border-radius: 8px; font-weight: 600; transition: 0.3s; }
        .btn-primary:hover { background: #1e411f; transform: translateY(-2px); }
        .form-label { font-weight: 600; color: #444; }
        .spec-box { background: #fcfdfc; padding: 20px; border-radius: 10px; border: 1px solid #edf2ed; height: 100%; }
        
        /* Upload Section Styles */
        .upload-section { background: #fff; padding: 20px; border-radius: 12px; border: 2px dashed #dee2e6; transition: 0.3s; }
        .upload-section:hover { border-color: var(--primary-green); }
        .manual-input-wrapper { display: none; margin-top: 10px; }
        #liveNamePreview { font-weight: 800; color: var(--primary-green); text-transform: uppercase; letter-spacing: 1px; display: block; }
        .img-preview { width: 100%; max-height: 250px; object-fit: cover; border-radius: 8px; margin-bottom: 10px; display: none; border: 1px solid #ddd; }

        /* Interior Gallery Preview Styles */
        .interior-preview-card {
            background-color: #fff;
            border-radius: 12px;
            overflow: hidden;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.08);
            height: 100%;
        }
        .interior-preview-card img { width: 100%; height: 100px; object-fit: cover; }
        .interior-preview-card p { background-color: #f8f9fa; padding: 5px; margin: 0; font-size: 0.7rem; color: #555; text-align: center; font-weight: 600; }
        
        .uploaded-image-preview {
            position: relative;
            border-radius: 10px;
            overflow: hidden;
            box-shadow: 0 4px 10px rgba(0,0,0,0.1);
            height: 120px;
            border: 2px solid #fff;
        }
        .uploaded-image-preview img { width: 100%; height: 100%; object-fit: cover; }
        .remove-btn {
            position: absolute; top: 5px; right: 5px;
            background: rgba(220, 53, 69, 0.9); color: white;
            border: none; border-radius: 50%; width: 22px; height: 22px;
            font-size: 0.6rem; cursor: pointer; display: flex; align-items: center; justify-content: center;
            transition: 0.2s;
        }
        .remove-btn:hover { background: #dc3545; transform: scale(1.1); }

        /* Sidebar Responsive */
        .mobile-header { 
            display: none; background: var(--primary-green); padding: 15px 20px; 
            color: white; position: sticky; top: 0; z-index: 1000;
        }
        #sidebarWrapper { transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1); z-index: 1050; }
        @media (max-width: 768px) {
            .mobile-header { display: flex; align-items: center; justify-content: space-between; }
            #sidebarWrapper {
                position: fixed; left: calc(-1 * var(--sidebar-width)); top: 0;
                width: var(--sidebar-width); height: 100vh; background: var(--dark-green);
                box-shadow: 20px 0 50px rgba(0,0,0,0.2);
            }
            #sidebarWrapper.show { left: 0; }
            .overlay {
                display: none; position: fixed; top: 0; left: 0; width: 100%; height: 100%;
                background: rgba(0,0,0,0.4); backdrop-filter: blur(4px); z-index: 1040;
            }
            .overlay.active { display: block; }
            .main-content { padding: 20px !important; }
        }
    </style>
</head>
<body>

<div class="mobile-header shadow-sm">
    <div class="d-flex align-items-center">
        <button class="btn text-white p-0 me-3" onclick="toggleSidebar()">
            <i class="fas fa-align-left fa-lg"></i>
        </button>
        <span class="fw-bold small">ILALANG ADMIN</span>
    </div>
    <i class="fas fa-plus-circle"></i>
</div>

<div class="overlay" id="sidebarOverlay" onclick="toggleSidebar()"></div>

<div class="container-fluid p-0">
    <div class="row g-0">
        <div class="col-md-2" id="sidebarWrapper">
            <?php include 'includes/sidebar.php'; ?>
        </div>

        <div class="col-md-10 p-4 main-content">
            <div class="d-flex justify-content-between align-items-center mb-4 flex-wrap gap-3">
                <div>
                    <h2 style="font-weight: 800; color: var(--primary-green); margin-bottom: 0;">Input Properti Baru</h2>
                    <p class="text-muted mb-0">Lengkapi data properti untuk ditampilkan di website.</p>
                </div>
                <a href="kelola_properti.php" class="btn btn-outline-secondary btn-sm">
                    <i class="fas fa-arrow-left me-1"></i> Kembali
                </a>
            </div>

            <div class="card card-form">
                <div class="card-body p-4">
                    <form action="proses_tambah.php" method="POST" enctype="multipart/form-data">
                        <div class="row g-4">
                            <div class="col-md-8">
                                <div class="mb-4">
                                    <label class="form-label">Nama Properti</label>
                                    <input type="hidden" name="nama_properti" id="namaPropertiFinal">
                                    <select id="namaSelect" class="form-select form-select-lg" onchange="toggleManualName(); updateFinalName();" required>
                                        <option value="">-- Pilih Properti --</option>
                                        <option value="Ilalang Residence Type A">Ilalang Residence Type A</option>
                                        <option value="Ilalang Residence Type B">Ilalang Residence Type B</option>
                                        <option value="Ilalang Residence Type C">Ilalang Residence Type C</option>
                                        <option value="custom">-- Ketik Nama Manual --</option>
                                    </select>
                                    <div id="manualNameWrapper" class="manual-input-wrapper">
                                        <input type="text" id="namaManual" class="form-control" placeholder="Ketik nama properti baru di sini..." oninput="updateFinalName()">
                                    </div>
                                </div>

                                <div class="mb-4">
                                    <label class="form-label">Alamat Lengkap</label>
                                    <textarea name="alamat" class="form-control" rows="3" placeholder="Contoh: Jl. Melati No. 123, Bogor" required></textarea>
                                </div>

                                <div class="row">
                                    <div class="col-md-6 mb-4">
                                        <label class="form-label text-success"><i class="fas fa-home me-1"></i> Pilih Tipe Unit</label>
                                        <select name="tipe" id="tipeSelect" class="form-select" onchange="updateSpecs()" required>
                                            <option value="">-- Pilih Tipe --</option>
                                            <option value="45/75">Tipe 45/75</option>
                                            <option value="60/90">Tipe 60/90</option>
                                            <option value="70/120">Tipe 70/120</option>
                                        </select>
                                    </div>
                                    <div class="col-md-6 mb-4">
                                        <label class="form-label">Harga Jual (Rp)</label>
                                        <input type="number" name="harga" class="form-control" placeholder="Contoh: 500000000" required>
                                    </div>
                                </div>

                                <div class="mb-3">
                                    <label class="form-label">Deskripsi Properti</label>
                                    <textarea name="deskripsi" class="form-control" rows="5" placeholder="Tuliskan keunggulan properti..."></textarea>
                                </div>
                            </div>

                            <div class="col-md-4">
                                <div class="spec-box shadow-sm border-top border-4 border-success">
                                    <h5 class="mb-4" style="font-size: 1.1rem; font-weight: 700; color: var(--primary-green);">
                                        <i class="fas fa-tasks me-2"></i>Detail Spesifikasi
                                    </h5>
                                    <div class="mb-3">
                                        <label class="small fw-bold">Luas Tanah (m²)</label>
                                        <input type="number" name="luas_tanah" id="lt" class="form-control" placeholder="0" required>
                                    </div>
                                    <div class="mb-3">
                                        <label class="small fw-bold">Luas Bangunan (m²)</label>
                                        <input type="number" name="luas_bangunan" id="lb" class="form-control" placeholder="0" required>
                                    </div>
                                    
                                    <div class="row">
                                        <div class="col-6 mb-3">
                                            <label class="small fw-bold">K. Tidur</label>
                                            <input type="number" name="kamar_tidur" class="form-control" placeholder="0">
                                        </div>
                                        <div class="col-6 mb-3">
                                            <label class="small fw-bold">K. Mandi</label>
                                            <input type="number" name="kamar_mandi" class="form-control" placeholder="0">
                                        </div>
                                    </div>

                                    <div class="mb-3">
                                        <label class="small fw-bold">Status Unit</label>
                                        <select name="status" class="form-select">
                                            <option value="Tersedia">Tersedia</option>
                                            <option value="Booking">Booking</option>
                                            <option value="Terjual">Terjual</option>
                                        </select>
                                    </div>
                                    <div class="form-check form-switch mt-4">
                                        <input class="form-check-input" type="checkbox" name="featured" value="1" id="feat">
                                        <label class="form-check-label fw-bold" for="feat">Tampilkan di Unggulan</label>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <hr class="my-5">

                        <div class="row">
                            <div class="col-md-6 mb-4">
                                <div class="upload-section border-success text-center">
                                    <label class="form-label text-success d-block text-start fw-bold mb-3">
                                        <i class="fas fa-camera-retro me-2"></i>Foto Utama Properti
                                    </label>
                                    <img id="imgPreviewMain" src="#" alt="Preview" class="img-preview shadow-sm mx-auto mb-3">
                                    <input type="file" name="image_primary" id="inputMain" class="form-control" accept="image/*" required onchange="previewImage(this, 'imgPreviewMain')">
                                    <div class="mt-3 p-3 bg-light border-start border-4 border-success rounded">
                                        <span id="liveNamePreview" class="small text-muted">NAMA UNIT BELUM DIPILIH</span>
                                    </div>
                                </div>
                            </div>

                      <div class="col-md-6 mb-4">
    <div class="upload-section border-primary h-100">
        <label class="form-label text-primary fw-bold mb-3">
            <i class="fas fa-images me-2"></i>Galeri Interior Properti
        </label>
        
        <div id="interiorPreviewContainer" class="row g-3">
            <div class="col-4">
                <div class="interior-preview-card shadow-sm border" onclick="document.getElementById('inputTamu').click()" style="cursor: pointer;">
                    <img id="prevTamu" src="https://placehold.co/400x300?text=Upload+Tamu" class="img-fluid" style="height: 100px; object-fit: cover;">
                    <p class="small m-0 py-1 bg-light text-center fw-bold text-muted">R. Tamu</p>
                </div>
                <input type="file" name="interior_tamu" id="inputTamu" class="d-none" accept="image/*" onchange="previewIndividual(this, 'prevTamu')">
            </div>

            <div class="col-4">
                <div class="interior-preview-card shadow-sm border" onclick="document.getElementById('inputDapur').click()" style="cursor: pointer;">
                    <img id="prevDapur" src="https://placehold.co/400x300?text=Upload+Dapur" class="img-fluid" style="height: 100px; object-fit: cover;">
                    <p class="small m-0 py-1 bg-light text-center fw-bold text-muted">Dapur</p>
                </div>
                <input type="file" name="interior_dapur" id="inputDapur" class="d-none" accept="image/*" onchange="previewIndividual(this, 'prevDapur')">
            </div>

            <div class="col-4">
                <div class="interior-preview-card shadow-sm border" onclick="document.getElementById('inputMandi').click()" style="cursor: pointer;">
                    <img id="prevMandi" src="https://placehold.co/400x300?text=Upload+Mandi" class="img-fluid" style="height: 100px; object-fit: cover;">
                    <p class="small m-0 py-1 bg-light text-center fw-bold text-muted">K. Mandi</p>
                </div>
                <input type="file" name="interior_mandi" id="inputMandi" class="d-none" accept="image/*" onchange="previewIndividual(this, 'prevMandi')">
            </div>
        </div>
        
        <div class="form-text mt-3 small text-muted">
            <i class="fas fa-info-circle me-1"></i> Klik pada kotak gambar di atas untuk memilih foto per ruangan.
        </div>
    </div>
</div>
                        <div class="text-center mt-5 mb-4">
                            <button type="submit" name="submit" class="btn btn-primary btn-lg px-5 shadow">
                                <i class="fas fa-cloud-upload-alt me-2"></i> PUBLIKASIKAN UNIT SEKARANG
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
// Toggle Sidebar
function toggleSidebar() {
    const sidebar = document.getElementById('sidebarWrapper');
    const overlay = document.getElementById('sidebarOverlay');
    sidebar.classList.toggle('show');
    overlay.classList.toggle('active');
}

// Preview Interior Galeri Dinamis
function previewInteriorImages(event) {
    const container = document.getElementById('interiorPreviewContainer');
    const files = event.target.files;
    
    // Hapus placeholder atau preview sebelumnya
    container.innerHTML = '';

    if (files.length === 0) {
        // Jika tidak ada file, bisa tampilkan kembali placeholder (opsional)
        return;
    }

    Array.from(files).forEach((file, index) => {
        const reader = new FileReader();
        reader.onload = function(e) {
            const div = document.createElement('div');
            div.className = 'col-4 mb-2';
            div.innerHTML = `
                <div class="uploaded-image-preview">
                    <img src="${e.target.result}">
                    <button type="button" class="remove-btn" title="Hapus" onclick="this.parentElement.parentElement.remove()">
                        <i class="fas fa-times"></i>
                    </button>
                </div>
            `;
            container.appendChild(div);
        }
        reader.readAsDataURL(file);
    });
}

// Update Nama Final
function updateFinalName() {
    const select = document.getElementById('namaSelect');
    const manualInput = document.getElementById('namaManual');
    const finalInput = document.getElementById('namaPropertiFinal');
    const preview = document.getElementById('liveNamePreview');
    
    let currentName = "";
    if (select.value === "custom") {
        currentName = manualInput.value;
        preview.innerText = manualInput.value.trim() !== "" ? manualInput.value.toUpperCase() : "MENUNGGU INPUT MANUAL...";
    } else {
        currentName = select.value;
        preview.innerText = select.value !== "" ? select.value.toUpperCase() : "NAMA UNIT BELUM DIPILIH";
    }
    finalInput.value = currentName;
}

function toggleManualName() {
    const select = document.getElementById('namaSelect');
    const wrapper = document.getElementById('manualNameWrapper');
    const manualInput = document.getElementById('namaManual');
    
    if (select.value === "custom") {
        wrapper.style.display = "block";
        manualInput.setAttribute('required', 'required');
        manualInput.focus();
    } else {
        wrapper.style.display = "none";
        manualInput.removeAttribute('required');
        manualInput.value = ""; 
    }
}

// Preview Foto Utama
function previewImage(input, targetId) {
    const preview = document.getElementById(targetId);
    if (input.files && input.files[0]) {
        const reader = new FileReader();
        reader.onload = function(e) {
            preview.src = e.target.result;
            preview.style.display = 'block';
        }
        reader.readAsDataURL(input.files[0]);
    }
}

// Otomatisasi Spesifikasi berdasarkan Tipe
function updateSpecs() {
    const tipe = document.getElementById('tipeSelect').value;
    const ltField = document.getElementById('lt');
    const lbField = document.getElementById('lb');
    
    const specs = {
        "45/75": { lb: 45, lt: 75 },
        "60/90": { lb: 60, lt: 90 },
        "70/120": { lb: 70, lt: 120 }
    };

    if (specs[tipe]) {
        lbField.value = specs[tipe].lb;
        ltField.value = specs[tipe].lt;
    } else {
        lbField.value = "";
        ltField.value = "";
    }
}
function previewIndividual(input, targetId) {
    const preview = document.getElementById(targetId);
    if (input.files && input.files[0]) {
        const reader = new FileReader();
        reader.onload = function(e) {
            preview.src = e.target.result;
            // Hilangkan efek opacity jika sudah ada gambar
            preview.parentElement.classList.remove('opacity-50');
        }
        reader.readAsDataURL(input.files[0]);
    }
}
</script>

<script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.0/js/bootstrap.bundle.min.js"></script>
</body>
</html>