<?php
    session_start();
    
    // If user is already logged in, redirect to dashboard
    if(isset($_SESSION["is_login"])) {
        header("location: layout/BALAI_DESA.php");
        exit();
    }
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Balai Desa - Beranda</title>
</head>
<body>
    <?php include "layout/header.html" ?>
    
    <main style="text-align: center; padding: 50px 20px;">
        <h1 style="color: #333; margin-bottom: 30px;">Selamat Datang di Website Balai Desa</h1>
        <p style="font-size: 18px; color: #666; margin-bottom: 30px;">Silakan login untuk mengakses sistem</p>
        
        <div style="margin-top: 30px;">
            <a href="login.php" style="display: inline-block; padding: 15px 30px; background: #4CAF50; color: white; text-decoration: none; border-radius: 5px; font-size: 16px; margin-right: 15px;">
                Login
            </a>
            <a href="register.php" style="display: inline-block; padding: 15px 30px; background: #2196F3; color: white; text-decoration: none; border-radius: 5px; font-size: 16px;">
                Register
            </a>
        </div>
    </main>
    
    <?php include "layout/footer.html" ?>

</body>
</html>