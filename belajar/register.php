<?php
    include "service/database.php";
    session_start();

    $register_massage ="";

    if(isset($_SESSION["is_login"])) {
        header("location: layout/BALAI_DESA.php");
    }

    if(isset($_POST["register"])){
        $username = trim($_POST["username"]);
        $password = $_POST["password"];

        // Check if username and password are not empty
        if(empty($username) || empty($password)) {
            $register_massage = "Username dan password harus diisi";
        } else {
            try {       
                // Use prepared statement to prevent SQL injection
                $stmt = $db->prepare("INSERT INTO users (username, password) VALUES (?, ?)");
                $stmt->bind_param("ss", $username, $password);
                
                if($stmt->execute()) {
                    $register_massage = "Daftar akun berhasil, silakan login";
                } else {
                    $register_massage = "Daftar akun gagal, silakan coba lagi";
                }
                $stmt->close();
            } catch (mysqli_sql_exception $e) {
                $register_massage = "Username sudah ada";
            }
        }
     }
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Balai Desa - Register</title>
</head>
<body>
    <?php include "layout/header.html" ?>
    <div style="max-width: 400px; margin: 50px auto; padding: 20px; background: white; border-radius: 10px; box-shadow: 0 0 10px rgba(0,0,0,0.1);">
        <h3 style="text-align: center; color: #333; margin-bottom: 20px;">Daftar Akun</h3>
        
        <?php if(!empty($register_massage)): ?>
            <div style="background: #e8f5e8; color: #2e7d32; padding: 10px; border-radius: 5px; margin-bottom: 20px; text-align: center;">
                <?= $register_massage ?>
            </div>
        <?php endif; ?>

        <form action="register.php" method="POST">
            <div style="margin-bottom: 15px;">
                <input type="text" placeholder="Username" name="username" required 
                       style="width: 100%; padding: 12px; border: 1px solid #ddd; border-radius: 5px; font-size: 16px; box-sizing: border-box;"/>
            </div>
            <div style="margin-bottom: 20px;">
                <input type="password" placeholder="Password" name="password" required 
                       style="width: 100%; padding: 12px; border: 1px solid #ddd; border-radius: 5px; font-size: 16px; box-sizing: border-box;"/>
            </div>
            <button type="submit" name="register" 
                    style="width: 100%; padding: 12px; background: #2196F3; color: white; border: none; border-radius: 5px; font-size: 16px; cursor: pointer;">
                Daftar Sekarang
            </button>
        </form>
        
        <div style="text-align: center; margin-top: 20px;">
            <a href="login.php" style="color: #4CAF50; text-decoration: none;">Sudah punya akun? Login disini</a>
        </div>
    </div>

    <?php include "layout/footer.html" ?>
</body>
</html>