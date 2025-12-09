<?php
// Cek status login
$sudahLogin = isset($_SESSION['user_id']);
?>

<link rel="stylesheet" href="css/navbar.css">

<nav class="volt-navbar navbar navbar-expand-md">
    
    <a href="index.php" class="logo navbar-brand">
        <i class="fa-solid fa-bolt text-accent"></i> VOLT.
    </a>
    
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
        <span class="navbar-toggler-icon" style="filter: invert(1);"></span>
    </button>

    <div class="collapse navbar-collapse justify-content-end" id="navbarNav">
        
        <ul class="navbar-nav">
            
            <li class="nav-item">
                <a href="<?= $sudahLogin ? 'index.php' : '#' ?>" 
                   class="nav-link link" 
                   <?= !$sudahLogin ? 'onclick="openModal(\'login\'); return false;"' : '' ?>>
                    Explore
                </a>
            </li>

            <li class="nav-item dropdown">
                <?php if ($sudahLogin): ?>
                    <a href="#" class="nav-link link dropdown-toggle" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                        Kategori
                    </a>
                    <ul class="dropdown-menu shadow border-0 mt-2">
                        <li>
                            <a class="dropdown-item" href="index.php?filter=wifi">
                                <i class="fa-solid fa-wifi text-primary me-2"></i> WiFi Kencang
                            </a>
                        </li>
                        <li>
                            <a class="dropdown-item" href="index.php?filter=colokan">
                                <i class="fa-solid fa-plug text-warning me-2"></i> Colokan Banyak
                            </a>
                        </li>
                    </ul>
                <?php else: ?>
                    <a href="#" class="nav-link link" onclick="openModal('login'); return false;">
                        Kategori
                    </a>
                <?php endif; ?>
            </li>

            <li class="nav-item">
                <a href="<?= $sudahLogin ? 'index.php?sort=trending' : '#' ?>" 
                   class="nav-link link" 
                   <?= !$sudahLogin ? 'onclick="openModal(\'login\'); return false;"' : '' ?>>
                    Baru Ditambahkan
                </a>
            </li>

            <?php if ($sudahLogin): ?>
                
                <li class="nav-item">
                    <a href="#" class="nav-link btn-add-spot" onclick="openAddSpotModal(); return false;">
                        <i class="fa-solid fa-plus-circle"></i> Tambah Spot
                    </a>
                </li>

                <li class="nav-item dropdown">
                    <a href="#" class="nav-link link dropdown-toggle" role="button" data-bs-toggle="dropdown" aria-expanded="false" style="color: var(--volt-accent) !important;">
                        <i class="fa-solid fa-user-circle"></i> Halo, <?= htmlspecialchars($_SESSION['username']); ?>
                    </a>
                    <ul class="dropdown-menu dropdown-menu-end mt-3 border-0 shadow">
                        <li>
                            <a class="dropdown-item" href="index.php?page=profile">
                                <i class="fa-solid fa-user me-2"></i> Profil Saya
                            </a>
                        </li>
                        <li><hr class="dropdown-divider"></li>
                        <li>
                            <a class="dropdown-item text-danger" href="index.php?page=auth_logout" onclick="return confirm('Yakin ingin logout?')">
                                <i class="fa-solid fa-right-from-bracket me-2"></i> Logout
                            </a>
                        </li>
                    </ul>
                </li>

            <?php else: ?>
                
                <li class="nav-item" id="nav-auth-item">
                    <a href="#" class="nav-link link" id="btn-login" onclick="openModal('login'); return false;">
                        <i class="fa-solid fa-right-to-bracket"></i> Masuk / Daftar
                    </a>
                </li>

            <?php endif; ?>
        </ul>
        
    </div> </nav>