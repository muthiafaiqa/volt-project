<?php
include_once 'models/review.php';

class reaviewcontroller { 

    private $conn;

    public function __construct($db) {
        $this->conn = $db;
    }

    public function index() {
        $reviews = Review::getAll($this->conn); 
        include 'views/reviews/index.php';
    }

    public function create() {
        include 'views/reviews/create.php';
    }

    public function store() {
        if (!isset($_SESSION['user_id'])) {
            echo "<script>alert('Login dulu bos!'); window.location.href='index.php';</script>";
            return;
        }

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $place_id       = $_POST['place_id'];      
            $rating_wifi    = $_POST['rating_wifi'];   
            $rating_colokan = $_POST['rating_colokan'];
            $comment        = $_POST['komentar'];      
            
            $user_id        = $_SESSION['user_id']; 

            if (Review::create($this->conn, $user_id, $place_id, $rating_wifi, $rating_colokan, $comment)) {
                echo "<script>alert('Review berhasil dikirim! 🔥'); window.location.href='index.php';</script>";
            } else {
                echo "<script>alert('Gagal menyimpan review.'); window.location.href='index.php';</script>";
            }
        }
    }

    public function delete() { 
        
        // 1. Cek Login dulu
        if (!isset($_SESSION['user_id'])) {
             echo "<script>alert('Login dulu bos!'); window.location.href='index.php';</script>";
             return;
        }

        if (isset($_POST['review_id'])) {
            $review_id = $_POST['review_id'];
            
            // Ambil data user yang sedang login
            $current_user_id = $_SESSION['user_id'];
            $current_role    = isset($_SESSION['role']) ? $_SESSION['role'] : 'user';

            $targetReview = Review::getById($this->conn, $review_id);

            if (!$targetReview) {
                echo "<script>alert('Review tidak ditemukan!'); window.location.href='index.php';</script>";
                return;
            }

            // 4. LOGIKA VALIDASI:
            if ($current_role === 'admin' || $targetReview['user_id'] == $current_user_id) {
                
                // Eksekusi Hapus
                if (Review::delete($this->conn, $review_id)) {
                    echo "<script>
                        alert('Review berhasil dihapus! 🗑️'); 
                        window.location.href='index.php';
                    </script>";
                } else {
                    echo "<script>alert('Gagal menghapus review.'); window.location.href='index.php';</script>";
                }

            } else {
                // Jika bukan admin dan bukan pemilik
                echo "<script>
                    alert('Eits! Kamu tidak berhak menghapus komentar orang lain.'); 
                    window.location.href='index.php';
                </script>";
            }
        }
    }
}