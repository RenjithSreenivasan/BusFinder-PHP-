<?php include("../Assets/Connection/Connection.php");
session_start();
if(isset($_POST["btn_login"]))
{
    $selAdmin="select * from tbl_admin where admin_email='".$_POST["txt_email"]."' and admin_password='".$_POST["txt_password"]."'";
    $result_1=$conn->query($selAdmin);
    
    $selowner="select * from tbl_busowner where busowner_email='".$_POST["txt_email"]."' and busowner_password='".$_POST["txt_password"]."'";
    $result_2=$conn->query($selowner);
    
    if($dataAdmin=$result_1->fetch_assoc())
    {
        $_SESSION["aid"]=$dataAdmin["admin_id"];
        $_SESSION["aname"]=$dataAdmin["admin_name"];
        header("Location:../Admin/Homepage.php");
    }
    else if($dataSeller=$result_2->fetch_assoc())
    {   
        $_SESSION["bid"]=$dataSeller["busowner_id"];
        $_SESSION["bname"]=$dataSeller["busowner_name"];
        $status=$dataSeller["busowner_status"];
        if($status == 1)
        {
        header("Location:../Bus_owner/Homepage.php");
        }
        else
        {
            ?>
        <script>
        alert("Please wait for the Admin to Verify Your Accound");
        </script>
        <?php
        }
    }
    else
    {
        ?>
        <script>
        alert("Inavlid Details");
        </script>
        <?php
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8" />
    <title>Login</title>
    <style>
        body {
            margin: 0;
            min-height: 100vh;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: url('../Assets/Templates/main/images/BG.png') no-repeat center center fixed;
            background-size: cover;
            display: flex;
            align-items: center;
            justify-content: center;
            position: relative;
        }
        
        /* Overlay for better readability */
        body::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(255, 255, 255, 0.2);
            backdrop-filter: blur(5px);
        }
        
        .login-card {
            background: rgba(255, 255, 255, 0.85);
            border-radius: 16px;
            box-shadow: 0 8px 32px rgba(31, 97, 71, 0.3);
            border: 1px solid rgba(255, 255, 255, 0.5);
            padding: 40px 32px 32px 32px;
            width: 380px;
            text-align: center;
            position: relative;
            z-index: 1;
            backdrop-filter: blur(10px);
        }
        
        .login-logo {
            width: 80px;
            height: 80px;
            margin: 0 auto 20px auto;
            border-radius: 50%;
            background: linear-gradient(135deg, #2ecc71, #27ae60);
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 2.5em;
            color: white;
            box-shadow: 0 4px 15px rgba(46, 204, 113, 0.4);
        }
        
        .login-card h1 {
            color: #27ae60;
            margin-bottom: 24px;
            font-size: 2.2em;
            letter-spacing: 0.5px;
            font-weight: 600;
            text-shadow: 0 1px 2px rgba(0,0,0,0.1);
        }
        
        .login-card label {
            display: block;
            text-align: left;
            color: #2c3e50;
            margin-bottom: 8px;
            font-size: 1em;
            font-weight: 500;
        }
        
        .login-card input[type="email"],
        .login-card input[type="password"] {
            width: 100%;
            padding: 14px;
            margin-bottom: 20px;
            border: 1px solid #ddd;
            border-radius: 8px;
            background: rgba(255, 255, 255, 0.9);
            color: #2c3e50;
            font-size: 1em;
            box-sizing: border-box;
            transition: all 0.3s ease;
        }
        
        .login-card input[type="email"]:focus,
        .login-card input[type="password"]:focus {
            outline: none;
            border-color: #2ecc71;
            box-shadow: 0 0 0 3px rgba(46, 204, 113, 0.2);
        }
        
        .input-group {
            position: relative;
        }
        
        .toggle-password {
            position: absolute;
            right: 15px;
            top: 50%;
            transform: translateY(-50%);
            background: none;
            border: none;
            color: #7f8c8d;
            font-size: 1.2em;
            cursor: pointer;
            outline: none;
            transition: color 0.3s;
        }
        
        .toggle-password:hover {
            color: #2ecc71;
        }
        
        .login-card input[type="submit"] {
            width: 100%;
            padding: 14px;
            background: linear-gradient(135deg, #2ecc71, #27ae60);
            color: white;
            font-weight: 600;
            border: none;
            border-radius: 8px;
            font-size: 1.1em;
            cursor: pointer;
            transition: all 0.3s ease;
            box-shadow: 0 4px 15px rgba(46, 204, 113, 0.4);
            margin-top: 10px;
        }
        
        .login-card input[type="submit"]:hover {
            background: linear-gradient(135deg, #27ae60, #219653);
            transform: translateY(-2px);
            box-shadow: 0 6px 20px rgba(46, 204, 113, 0.5);
        }
        
        .login-card input[type="submit"]:active {
            transform: translateY(0);
        }
        
        .login-card .register-links {
            margin-top: 24px;
            font-size: 0.95em;
            color: #7f8c8d;
        }
        
        .login-card .register-links a {
            color: #27ae60;
            text-decoration: none;
            margin: 0 10px;
            font-weight: 600;
            transition: all 0.3s ease;
            position: relative;
        }
        
        .login-card .register-links a:hover {
            color: #2c3e50;
        }
        
        .login-card .register-links a::after {
            content: '';
            position: absolute;
            width: 100%;
            height: 2px;
            bottom: -4px;
            left: 0;
            background: #27ae60;
            transform: scaleX(0);
            transition: transform 0.3s ease;
        }
        
        .login-card .register-links a:hover::after {
            transform: scaleX(1);
        }
        
        /* Subtle float effect */
        .login-card {
            animation: floatCard 3s ease-in-out infinite alternate;
        }
        
        @keyframes floatCard {
            0% { transform: translateY(0px); }
            100% { transform: translateY(-10px); }
        }
        
        /* Responsive adjustments */
        @media (max-width: 480px) {
            .login-card {
                width: 90%;
                padding: 30px 20px;
            }
        }
    </style>
</head>
<body>
    <!-- Back Button -->
    <div style="position: absolute; top: 20px; left: 20px; z-index: 2;">
        <a href="../index.php" style="
            padding: 10px 20px; 
            background: #27ae60; 
            color: white; 
            border-radius: 8px; 
            text-decoration: none;
            font-weight: 600;
            box-shadow: 0 4px 10px rgba(0,0,0,0.2);
            transition: 0.3s;
        " onmouseover="this.style.background='#2ecc71'" onmouseout="this.style.background='#27ae60'">
            ← Back
        </a>
    </div>

    <form class="login-card" method="post" action="">
        <div class="login-logo">
            <span>🔑</span>
        </div>
        <h1>Login</h1>
        <label for="txt_email">Email</label>
        <input type="email" name="txt_email" id="txt_email" placeholder="Enter Email" required />
        <label for="txt_password">Password</label>
        <div class="input-group">
            <input type="password" name="txt_password" id="txt_password" placeholder="Enter Password" required />
            <button type="button" class="toggle-password" onclick="togglePassword()">👁️</button>
        </div>
        <input type="submit" name="btn_login" id="btn_login" value="Login" />
        <div class="register-links">
            <a href="BusOwnerReg.php">New Bus Owner</a>
        </div>
    </form>
