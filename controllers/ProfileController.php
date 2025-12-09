<?php
include_once 'models/user.php';

class ProfileController {
    private $conn;

    public function __construct($conn) {
        $this->conn = $conn;
    }

    public function index() {
        if (!isset($_SESSION['user_id'])) {
            header("Location: index.php"); 
            exit;
        }

        
        $user = User::getById($this->conn, $_SESSION['user_id']);
        
    
        include 'view/profile.php';
    }

    public function update() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $id = $_SESSION['user_id'];
            $username = $_POST['username'];
            $email = $_POST['email'];
            $avatar = null;

            if (!empty($_FILES['foto']['name'])) {
                $targetDir = "assets/gambar/profiles/";
                
                if (!file_exists($targetDir)) {
                    mkdir($targetDir, 0777, true);
                }

                $fileName = time() . '_' . basename($_FILES["foto"]["name"]);
                $targetFilePath = $targetDir . $fileName;
                
                if (move_uploaded_file($_FILES["foto"]["tmp_name"], $targetFilePath)) {
                    $avatar = $fileName; 
                }
            }

            if (User::update($this->conn, $id, $username, $email, $avatar)) {
                $_SESSION['username'] = $username;
                
                echo "<script>
                    alert('Profil berhasil diupdate! ✨'); 
                    window.location.href='index.php?page=profile';
                </script>";
            } else {
                echo "<script>
                    alert('Gagal update profil.'); 
                    window.location.href='index.php?page=profile';
                </script>";
            }
        }
    }
}
?>