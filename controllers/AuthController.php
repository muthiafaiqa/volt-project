<?php
// Panggil Model User
include_once 'models/user.php';

class AuthController {
    public function login($conn) {
        if (isset($_POST['username'])) { // Kita cek datanya langsung
            $username = $_POST['username'];
            $password = $_POST['password'];

            // Panggil Model User buat ngecek ke database
            $user = User::login($conn, $username, $password);

            if ($user) {
                //Simpan data di Session
                $_SESSION['login'] = true; 
                $_SESSION['user_id'] = $user['id'];
                $_SESSION['username'] = $user['username'];
                $_SESSION['role'] = $user['role'];
                setcookie('user_data', $user['id'] . '|' . $user['role'], time() + 3600, "/");
                echo "<script>
                    alert('Selamat Datang, " . $user['username'] . "! 🚀');
                    window.location.href = 'index.php';
                </script>";
            } else {
                
                echo "<script>
                    alert('Waduh! Username atau Password Salah.');
                    window.location.href = 'index.php';
                </script>";
            }
        }
    }

    // 2. FUNGSI REGISTER
    public function register($conn) {
        if (isset($_POST['register_btn']) || $_SERVER['REQUEST_METHOD'] === 'POST') {
            $username = $_POST['reg_username'];
            $email    = $_POST['reg_email'];
            $password = $_POST['reg_password'];
            $role     = 'user'; 

            $cek = mysqli_query($conn, "SELECT * FROM users WHERE username = '$username' OR email = '$email'");
            
            if (mysqli_num_rows($cek) > 0) {
                echo "<script>
                    alert('Username atau Email sudah terpakai! Ganti yang lain ya.');
                    window.location.href = 'index.php';
                </script>";
                return; 
            }

            $query = "INSERT INTO users (username, email, password, role) 
                      VALUES ('$username', '$email', '$password', '$role')";
            
            if (mysqli_query($conn, $query)) {
                echo "<script>
                    alert('Pendaftaran Berhasil! Silakan Login.');
                    window.location.href = 'index.php';
                </script>";
            } else {
                echo "<script>
                    alert('Gagal Daftar: " . mysqli_error($conn) . "');
                    window.location.href = 'index.php';
                </script>";
            }
        }
    }

    // 3. FUNGSI LOGOUT
    public function logout() {
        session_destroy(); 
        setcookie('user_data', '', time() - 3600, "/");
        echo "<script>
            alert('Anda telah logout. Sampai jumpa! 👋'); 
            window.location.href = 'index.php';
        </script>";
    }
}
?>