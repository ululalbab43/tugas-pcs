<?php
    include "service/database.php";
    session_start();

    $login_massage ="";

    if(isset($_SESSION["is_login"])) {
        header("location: layout/BALAI_DESA.php");
    }

    if(isset($_POST['login'])) {
        $username = trim($_POST['username']);
        $password = $_POST['password'];

        // Check if username and password are not empty
        if(empty($username) || empty($password)) {
            $login_massage = "Username dan password harus diisi";
        } else {
            // Use prepared statement to prevent SQL injection
            $stmt = $db->prepare("SELECT * FROM users WHERE username = ? AND password = ?");
            $stmt->bind_param("ss", $username, $password);
            $stmt->execute();
            $result = $stmt->get_result();

            if($result->num_rows > 0) {
                $data = $result->fetch_assoc();
                $_SESSION["username"] = $data["username"];
                $_SESSION["is_login"] = true;

                header("location: layout/BALAI_DESA.php");
                exit();
            } else {
                $login_massage = "Username atau password salah";
            }
            $stmt->close();
        }
    }
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Balai Desa - Login</title>
</head>
<body>
    <?php include "layout/header.html" ?>
    <div style="max-width: 400px; margin: 50px auto; padding: 20px; background: white; border-radius: 10px; box-shadow: 0 0 10px rgba(0,0,0,0.1);">
        <h3 style="text-align: center; color: #333; margin-bottom: 20px;">Masuk Akun</h3>
        
        <?php if(!empty($login_massage)): ?>
            <div style="background: #ffebee; color: #c62828; padding: 10px; border-radius: 5px; margin-bottom: 20px; text-align: center;">
                <?= $login_massage ?>
            </div>
        <?php endif; ?>
        
        <form action="login.php" method="POST">
            <div style="margin-bottom: 15px;">
                <input type="text" placeholder="Username" name="username" required 
                       style="width: 100%; padding: 12px; border: 1px solid #ddd; border-radius: 5px; font-size: 16px; box-sizing: border-box;"/>
            </div>
            <div style="margin-bottom: 20px;">
                <input type="password" placeholder="Password" name="password" required 
                       style="width: 100%; padding: 12px; border: 1px solid #ddd; border-radius: 5px; font-size: 16px; box-sizing: border-box;"/>
            </div>
            <button type="submit" name="login" 
                    style="width: 100%; padding: 12px; background: #4CAF50; color: white; border: none; border-radius: 5px; font-size: 16px; cursor: pointer;">
                Masuk Sekarang
            </button>
        </form>
        
        <div style="text-align: center; margin-top: 20px;">
            <a href="register.php" style="color: #2196F3; text-decoration: none;">Belum punya akun? Daftar disini</a>
        </div>
    </div>

    <?php include "layout/footer.html" ?>
</body>
</html>