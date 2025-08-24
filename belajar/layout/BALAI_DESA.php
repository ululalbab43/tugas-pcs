<?php
    session_start();
    
    // Check if user is logged in
    if(!isset($_SESSION["is_login"])) {
        header("location: ../login.php");
        exit();
    }
    
    if(isset($_POST["logout"])) {
        session_unset();
        session_destroy();
        header('location: ../index.php');
        exit();
    }
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Balai Desa Waru Karanganyar</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #f0f0f0;
            text-align: center;
        }
        .header {
            background-color: #ff5733;
            color: white;
            padding: 20px;
            font-size: 24px;
        }
        .welcome-section {
            background-color: #4CAF50;
            color: white;
            padding: 15px;
            margin: 10px auto;
            max-width: 800px;
            border-radius: 10px;
        }
        .logout-section {
            text-align: right;
            margin: 10px 20px;
        }
        .logout-btn {
            background-color: #f44336;
            color: white;
            padding: 10px 20px;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            font-size: 16px;
        }
        .logout-btn:hover {
            background-color: #d32f2f;
        }
        .container {
            background-color: white;
            border-radius: 10px;
            padding: 20px;
            margin: 20px auto;
            max-width: 800px;
            box-shadow: 0 5px 15px rgba(0,0,0,0.3);
        }
        .hexagon {
            background-color: #ff6666;
            color: black;
            padding: 20px;
            margin: 10px;
            border-radius: 10px;
            display: inline-block;
            text-align: center;
            transition: transform 0.3s;
        }
        .hexagon:hover {
            transform: scale(1.1);
        }
        .icon {
            font-size: 50px;
            margin-bottom: 10px;
        }
        .hexagon-link {
            text-decoration: none;
            color: inherit;
        }
    </style>
</head>
<body>

    <div class="header">
        BALAI DESA WARU KARANGANYAR
    </div>
    
    <div class="welcome-section">
        <h3>SELAMAT DATANG, <?= $_SESSION["username"] ?>!</h3>
    </div>
    
    <div class="logout-section">
        <form action="BALAI_DESA.php" method="POST">
            <button type="submit" name="logout" class="logout-btn">Logout</button>
        </form>
    </div>
    
    <div class="container">
        <div class="hexagon">
            <a href="form_bantuan.php" class="hexagon-link">
            <div class="icon">📊</div>
            <div>FORM BANTUAN</div>
            </a>
        </div>
        <div class="hexagon">
            <a href="data_bantuan.php" class="hexagon-link">
            <div class="icon">📁</div>
            <div>DATA BANTUAN</div>
            </a>
        </div>
        <div class="hexagon">
            <div class="icon">👨‍👩‍👧‍👦</div>
            <div>DATA DHUAFA</div>
        </div>
        <div class="hexagon">
            <div class="icon">📸</div>
            <div>DOKUMENTASI</div>
        </div>
    </div>
    
</body>
</html>
