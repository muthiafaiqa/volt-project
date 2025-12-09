<?php
class User {
    public static function register($conn, $data) {
        $username = $data['username'];
        $email = $data['email'];

        $password = $data['password']; 
        
        $query = "INSERT INTO users (username, email, password) VALUES (?, ?, ?)";
        $stmt = mysqli_prepare($conn, $query);
        mysqli_stmt_bind_param($stmt, "sss", $username, $email, $password);
        
        return mysqli_stmt_execute($stmt);
    }

    public static function login($conn, $username, $password) {
        
        $query = "SELECT * FROM users WHERE username = ? OR email = ?";
        $stmt = mysqli_prepare($conn, $query);
        mysqli_stmt_bind_param($stmt, "ss", $username, $username);
        mysqli_stmt_execute($stmt);
        $result = mysqli_stmt_get_result($stmt);
        
        if ($row = mysqli_fetch_assoc($result)) {
            if ($password === $row['password']) {
                return $row;
            }
        }
        return false;
    }

    public static function getById($conn, $id) {
        $query = "SELECT * FROM users WHERE id = ?";
        $stmt = mysqli_prepare($conn, $query);
        mysqli_stmt_bind_param($stmt, "i", $id);
        mysqli_stmt_execute($stmt);
        $result = mysqli_stmt_get_result($stmt);
        return mysqli_fetch_assoc($result);
    }

    public static function update($conn, $id, $username, $email, $avatar = null) {
        if ($avatar) {
            $query = "UPDATE users SET username = ?, email = ?, avatar = ? WHERE id = ?";
            $stmt = mysqli_prepare($conn, $query);
            mysqli_stmt_bind_param($stmt, "sssi", $username, $email, $avatar, $id);
        } else {
            $query = "UPDATE users SET username = ?, email = ? WHERE id = ?";
            $stmt = mysqli_prepare($conn, $query);
            mysqli_stmt_bind_param($stmt, "ssi", $username, $email, $id);
        }
        return mysqli_stmt_execute($stmt);
    }
}
?>