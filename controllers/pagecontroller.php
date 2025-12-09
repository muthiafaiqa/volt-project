<?php
// Panggil Model Review
include_once 'models/review.php'; 
include_once 'models/place.php';

class PageController {
    
    public function home($conn) {
    
        $sql = "SELECT * FROM places";
        $conditions = [];

        if (isset($_GET['filter'])) {
            if ($_GET['filter'] == 'wifi') {
                $conditions[] = "(wifi_rating LIKE '%Mbps%' OR wifi_rating = '5')";
            } 
            elseif ($_GET['filter'] == 'colokan') {
                $conditions[] = "power_rating = 'Banyak'";
            }
        }
        if (!empty($conditions)) {
            $sql .= " WHERE " . implode(" AND ", $conditions);
        }
        if (isset($_GET['sort']) && $_GET['sort'] == 'trending') {
            $sql .= " ORDER BY id DESC"; 
        }
        $places = mysqli_query($conn, $sql);

        $reviews = Review::getAll($conn);

        include 'view/home.php';
    }

    public function about() {
        include 'view/about.php';
    }

    public function deletePlace($conn) {
        // 1. Cek Login & Role Admin
        if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
            echo "<script>alert('Akses Ditolak! Hanya Admin yang boleh hapus.'); window.location.href='index.php';</script>";
            return;
        }

        if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['place_id'])) {
            $id = $_POST['place_id'];

            // 3. Panggil Model untuk Hapus
            if (Place::delete($conn, $id)) {
                echo "<script>alert('Tempat berhasil dihapus! 🗑️'); window.location.href='index.php';</script>";
            } else {
                echo "<script>alert('Gagal menghapus tempat.'); window.location.href='index.php';</script>";
            }
        }
    }
    
    public function storePlace($conn) {
        // 1. Cek Login
        if (!isset($_SESSION['user_id'])) {
            echo "<script>alert('Anda harus login untuk menambah spot.'); window.location.href='index.php';</script>";
            return;
        }
        
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            
            // Ambil Data dari Form 
            $nama = $_POST['nama_tempat'];
            $alamat = $_POST['alamat'];
            $wifi = $_POST['wifi'];
            $colokan = $_POST['colokan'];
            $deskripsi = $_POST['deskripsi'] ?? '';
            $user_id = $_SESSION['user_id'];
            
            $fileName = 'default_cafe.jpg'; 
            if (!empty($_FILES['foto']['name'])) {
                $targetDir = "assets/gambar/"; 
                
                if (!file_exists($targetDir)) {
                    mkdir($targetDir, 0777, true);
                }
                
                $fileExtension = pathinfo($_FILES["foto"]["name"], PATHINFO_EXTENSION);
                $fileName = time() . '_' . uniqid() . '.' . $fileExtension;
                $targetFilePath = $targetDir . $fileName;

                if (!move_uploaded_file($_FILES["foto"]["tmp_name"], $targetFilePath)) {
                    echo "<script>alert('Gagal mengupload foto.'); window.location.href='index.php';</script>";
                    return;
                }
            }

            // 3. Panggil Model untuk Menyimpan Data
            if (Place::create($conn, $nama, $alamat, $fileName, $wifi, $colokan, $deskripsi, $user_id)) {
                echo "<script>alert('Spot berhasil ditambahkan! ✨'); window.location.href='index.php';</script>";
            } else {
                echo "<script>alert('Gagal menyimpan spot. Cek koneksi database atau nama kolom.'); window.location.href='index.php';</script>";
            }
        }
    }
}
?>