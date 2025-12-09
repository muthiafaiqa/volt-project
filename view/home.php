<?php 
include 'view/header.php'; 
include 'view/navbar.php'; 

// 1. CEK STATUS LOGIN
// Kita butuh variabel ini buat nentuin tombolnya dikunci atau enggak
$isLoggedIn = isset($_SESSION['user_id']); 
?>

<header class="hero-section text-center d-flex align-items-center justify-content-center" 
    style="min-height: 500px; background: color: white; position: relative; overflow: hidden;">
    
    <div style="position: absolute; top: -50px; left: -50px; width: 300px; height: 300px; background: #7b2cbf; filter: blur(150px); opacity: 0.3;"></div>
    <div style="position: absolute; bottom: -50px; right: -50px; width: 300px; height: 300px; background: #ff9e00; filter: blur(150px); opacity: 0.2;"></div>

    <div class="container position-relative z-2">
        <span class="badge rounded-pill border border-light border-opacity-25 px-3 py-2 mb-3 bg-white bg-opacity-10 backdrop-blur">
            🚀 #1 Database WFC Mahasiswa
        </span>
        <h1 class="display-3 fw-bold mb-3">
            Power Up Your <span style="color: #ffb703;">Productivity</span>
        </h1>
        <p class="lead mb-5 text-white-50">Cari spot nugas dengan WiFi kencang & colokan melimpah.</p>
        
        <div class="row justify-content-center">
            <div class="col-md-8 col-lg-6">
                <div class="input-group p-2 rounded-pill shadow-lg align-items-center" 
                     style="background: rgba(255, 255, 255, 0.1); border: 1px solid rgba(255, 255, 255, 0.15); backdrop-filter: blur(10px);">
                    <input type="text" id="searchInput" class="form-control border-0 bg-transparent text-white shadow-none ps-4" 
                        placeholder="Cari nama kafe..." onkeyup="searchCafe()" style="height: 50px; color: white !important;">
                    <button class="btn btn-warning rounded-pill px-5 fw-bold" onclick="searchCafe()" style="height: 45px; background-color: #ffb703; border: none;">Cari</button>
                </div>
            </div>
        </div>
    </div>
</header>

<div class="container my-5">
    <div class="d-flex justify-content-between align-items-end mb-4">
        <div>
            <h5 class="text-primary fw-bold">Rekomendasi Editor</h5>
            <h2 class="fw-bold">Spot Pilihan Minggu Ini 🔥</h2>
        </div>
    </div>

    <div id="no-result" class="text-center py-5 d-none">
        <div class="mb-3"><i class="fa-solid fa-magnifying-glass-location text-muted display-4"></i></div>
        <h5 class="text-muted">Yah, tempat yang kamu cari gak ketemu...</h5>
        <p class="small text-secondary">Coba kata kunci lain ya!</p>
    </div>

    <div class="row g-4" id="guest-list">
        
        <?php 
        if (isset($places) && mysqli_num_rows($places) > 0) {
            while($row = mysqli_fetch_assoc($places)) { 
        ?>
            <div class="col-md-4 card-item">
                <div class="card card-volt h-100 shadow-sm border-0">
                    <div style="height: 220px; overflow: hidden; position: relative;">
                        <img src="assets/gambar/<?= $row['image']; ?>" class="card-img-top w-100 h-100" style="object-fit: cover;">
                        <div class="position-absolute top-0 start-0 m-3 px-3 py-1 bg-white rounded-pill shadow-sm small fw-bold">
                            <i class="fa-solid fa-star text-warning me-1"></i> 4.5
                        </div>
                    </div>

                    <div class="card-body p-4">
                        <h5 class="fw-bold mb-1"><?= $row['name']; ?></h5>
                        <p class="text-muted small mb-3">
                            <i class="fa-solid fa-location-dot text-danger me-1"></i> <?= $row['address']; ?>
                        </p>

                        <div class="d-flex gap-2 mb-3">
                            <span class="badge px-3 py-2 rounded-pill bg-primary bg-opacity-10 text-primary border border-primary border-opacity-10">
                                <?= $isLoggedIn ? $row['wifi_rating'] : '🔒 Login dulu' ?>
                            </span>
                            <span class="badge px-3 py-2 rounded-pill bg-warning bg-opacity-10 text-dark border border-warning border-opacity-25">
                                <?= $isLoggedIn ? $row['power_rating'] : '🔒 Login dulu' ?>
                            </span>
                        </div>
                        
                        <p class="small text-secondary fst-italic">"<?= $row['description']; ?>"</p>
                    </div>
                    
                    <div class="card-footer bg-white border-0 p-4 pt-0">
                        <div class="d-flex gap-2">
                            
                            <button 
                                class="btn btn-outline-primary w-100 rounded-pill py-2" 
                                onclick="<?= $isLoggedIn ? 'cekAkses(this)' : "alert('🔒 Ups! Login dulu yuk biar bisa liat detail lengkapnya.'); openModal('login')" ?>"
                                data-id="<?= $row['id']; ?>"
                                data-name="<?= $row['name']; ?>"
                                data-address="<?= $row['address']; ?>"
                                data-image="<?= $row['image']; ?>"
                                data-wifi="<?= $row['wifi_rating']; ?>"
                                data-power="<?= $row['power_rating']; ?>"
                                data-desc="<?= $row['description']; ?>"
                            >
                                Lihat Detail
                            </button>
                            
                            <?php if (isset($_SESSION['role']) && $_SESSION['role'] == 'admin') { ?>
                                <form action="index.php?page=place_delete" method="POST" onsubmit="return confirm('Yakin mau menghapus tempat ini?');" class="w-100">
                                    <input type="hidden" name="place_id" value="<?= $row['id']; ?>">
                                    <button type="submit" class="btn btn-danger w-100 rounded-pill py-2">
                                        <i class="fa-solid fa-trash"></i>
                                    </button>
                                </form>
                            <?php } ?>
                        </div>
                    </div>

                </div>
            </div>
        <?php 
            } 
        } else {
            echo "<div class='col-12 text-center py-5'><p class='text-muted'>Belum ada data tempat.</p></div>";
        }
        ?>

    </div>
</div>

<style>
    #searchInput::placeholder { color: rgba(255, 255, 255, 0.6); }
</style>

<?php include 'view/modals.php'; ?>
<?php include 'view/footer.php'; ?>