<?php
class Place {
    
    //untuk menambah tempat
    public static function create($conn, $nama, $alamat, $foto, $wifi, $colokan, $deskripsi, $user_id) {
        $query = "INSERT INTO places (name, address, image, wifi_rating, power_rating, description, user_id) VALUES (?, ?, ?, ?, ?, ?, ?)";
        
        $stmt = mysqli_prepare($conn, $query);
        mysqli_stmt_bind_param($stmt, "ssssssi", $nama, $alamat, $foto, $wifi, $colokan, $deskripsi, $user_id);
    
        return mysqli_stmt_execute($stmt);
    }
    
    public static function getFeatured($conn) {
        $query = "SELECT * FROM places LIMIT 3";
        $result = mysqli_query($conn, $query);
        return $result; // Kembalikan data mentah
    }

    public static function getAll($conn) {
        $query = "SELECT * FROM places";
        $result = mysqli_query($conn, $query);
        return $result;
    }

    public static function delete($conn, $id) {
        $query = "DELETE FROM places WHERE id = ?";
        $stmt = mysqli_prepare($conn, $query);
        mysqli_stmt_bind_param($stmt, "i", $id);
        
        if (mysqli_stmt_execute($stmt)) {
            return true;
        } else {
            return false;
        }
    }
}
?>