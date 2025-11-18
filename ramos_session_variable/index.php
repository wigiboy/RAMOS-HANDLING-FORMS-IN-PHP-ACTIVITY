<?php
session_start();

$message = "";
$show_details = false;

if (isset($_POST['logout'])) {
    session_unset();
    session_destroy();
    $_SESSION = array();
}

// 2. Handle Login
if (isset($_POST['login'])) {
    if (isset($_SESSION['username'])) {
        $message = $_SESSION['username'] . " is already logged in. Wait for him to logout to first";
    } else {
        $user = $_POST['username'];
        $pass = $_POST['password'];
        
        $hash = password_hash($pass, PASSWORD_DEFAULT);
        
        $_SESSION['username'] = $user;
        $_SESSION['password_hash'] = $hash;
        
        $show_details = true;
    }
} elseif (isset($_SESSION['username'])) {
    $show_details = true;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <style>
        body {
            font-family: "Times New Roman", Times, serif;
            font-size: 28px;
            padding: 20px;
        }
        
        .form-row {
            margin-bottom: 20px;
        }
        
        label {
            display: inline-block;
            width: 140px;
        }
        
        input {
            font-family: "Times New Roman", Times, serif;
            font-size: 24px;
            padding: 5px;
            width: 350px;
            border: 1px solid #777;
            border-radius: 5px;
        }
        
        button {
            font-family: Arial, sans-serif;
            font-size: 24px;
            padding: 2px 15px;
            background-color: #efefef;
            border: 1px solid #767676;
            cursor: pointer;
            display: block; 
            margin-top: 15px;
            margin-bottom: 15px;
            border-radius: 5px;
        }

        h3 {
            margin-top: 40px;
            margin-bottom: 10px;
            font-size: 1.17em; 
            font-weight: bold;
        }

        .hash-display {
            font-weight: bold;
            margin-top: 0;
        }

        .error-msg {
            margin-top: 40px;
        }
    </style>
</head>
<body>

    <form method="POST">
        <div class="form-row">
            <label>Username</label>
            <input type="text" name="username">
        </div>
        
        <div class="form-row">
            <label>Password</label>
            <input type="text" name="password">
        </div>

        <button type="submit" name="login">Login</button>
        <button type="submit" name="logout">Logout</button>
    </form>

    <?php
    
    if ($message != "") {
        echo "<div class='error-msg'>" . $message . "</div>";
    } 
    elseif ($show_details && isset($_SESSION['username'])) {
        echo "<h3>User logged in: " . $_SESSION['username'] . "</h3>";
        echo "<h3>Password:</h3>";
        echo "<div class='hash-display'>" . $_SESSION['password_hash'] . "</div>";
    }
    ?>

</body>
</html>