<?php
session_start();

if (!isset($_SESSION['user_id']) && isset($_COOKIE['user_data'])) {
     $data = explode('|', $_COOKIE['user_data']); 
     $_SESSION['user_id'] = $data[0];
     $_SESSION['role'] = $data[1];
     $_SESSION['login'] = true;
}

require_once 'config/database.php';
require_once 'controllers/pagecontroller.php';
require_once 'controllers/AuthController.php'; 
require_once 'controllers/reaviewcontroller.php';
require_once 'controllers/ProfileController.php';

$page = isset($_GET['page']) ? $_GET['page'] : 'home';
$pageController = new PageController($db);
switch ($page) {
     case 'home':
         $controller = new pagecontroller();
         $controller->home($conn); 
         break;

     case 'auth_login':
         $auth = new AuthController();
         $auth->login($conn);
         break;

     case 'auth_register':
         $auth = new AuthController();
         $auth->register($conn); // Panggil fungsi register
         break;
    
     case 'auth_logout':
         $auth = new AuthController();
         $auth->logout($conn);
         break;
    
     case 'review_delete':
         $review = new reaviewcontroller($conn);
         $review->delete();
         break;
    
     case 'review_store':
         // Panggil Controller
         $review = new reaviewcontroller($conn);
         $review->store();
         break;

    //MENYIMPAN DATA SPOT BARU
    case 'place_store': 
        $controller = new PageController();
        $controller->storePlace($conn);
        break;

     case 'place_delete':
         $pageController->deletePlace($conn);
         break;
    
     case 'profile':
     $profile = new ProfileController($conn);
     $profile->index();
     break;

     case 'profile_update':
         // Memproses form update dari halaman profil
         $profile = new ProfileController($conn);
         $profile->update();
         break;

     default:
         echo "<center><h1>404 - Halaman Tidak Ditemukan</h1></center>";
         break;
     }
?>