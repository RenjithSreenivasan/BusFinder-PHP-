<?php include("../Assets/Connection/Connection.php");
session_start();
if(isset($_POST["btn_change"]))
{
     $old=$_POST["txt_oldpassword"];
	 $new=$_POST["txt_newpassword"];
	 $repass=$_POST["txt_repassword"];
	 
	 $selquery="select busowner_password from tbl_busowner where busowner_id ='".$_SESSION["bid"]."'";
	 $res=$conn->query($selquery);
	 $data=$res->fetch_assoc();
	 if($old == $data["busowner_password"])
	 {
		 if($new == $repass)
		 {	
		$updateQuery = "update tbl_busowner set busowner_password ='".$new."' where busowner_id = '".$_SESSION["bid"]."'";
		if($conn -> query($updateQuery))
		{
			?>
        <script>
		alert("Password Changed");
		window.location="MyProfile.php";
		</script>
        <?php
			
		}
	 }
	 else
		{
			?>
        <script>
		alert("Invalid New Password");
		window.location="MyProfile.php";
		</script>
        <?php
			
	    }
	 }
else
	 {
			?>
        <script>
		alert("incorrect");
		window.location="MyProfile.php";
		</script>
        <?php
			 
	}
}
?>
<!DOCTYPE html>
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
<title>Change Password</title>
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
<style>
    * {
        margin: 0;
        padding: 0;
        box-sizing: border-box;
        font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
    }
    
    body {
        background-color: #f9fbf9;
        color: #333;
        line-height: 1.6;
        padding: 20px;
        display: flex;
        justify-content: center;
        align-items: center;
        min-height: 100vh;
    }
    
    .container {
        width: 100%;
        max-width: 500px;
    }
    
    .page-title {
        text-align: center;
        margin-bottom: 30px;
        color: #2e7d32;
        font-size: 2.2rem;
        position: relative;
        padding-bottom: 15px;
    }
    
    .page-title:after {
        content: '';
        position: absolute;
        bottom: 0;
        left: 50%;
        transform: translateX(-50%);
        width: 80px;
        height: 4px;
        background: #4caf50;
        border-radius: 2px;
    }
    
    .form-container {
        background-color: white;
        border-radius: 12px;
        box-shadow: 0 5px 20px rgba(0, 0, 0, 0.08);
        padding: 30px;
        margin-bottom: 40px;
    }
    
    .password-rules {
        background-color: #e8f5e9;
        border-radius: 8px;
        padding: 15px;
        margin-bottom: 25px;
    }
    
    .password-rules h3 {
        color: #2e7d32;
        margin-bottom: 10px;
        font-size: 1.1rem;
        display: flex;
        align-items: center;
    }
    
    .password-rules h3 i {
        margin-right: 10px;
    }
    
    .rules-list {
        list-style: none;
    }
    
    .rules-list li {
        margin-bottom: 8px;
        font-size: 0.9rem;
        color: #555;
        display: flex;
        align-items: flex-start;
    }
    
    .rules-list li i {
        color: #4caf50;
        margin-right: 8px;
        margin-top: 4px;
    }
    
    .form-group {
        margin-bottom: 25px;
    }
    
    .input-group {
        margin-bottom: 20px;
        position: relative;
    }
    
    .input-label {
        font-weight: 600;
        color: #2e7d32;
        display: block;
        margin-bottom: 8px;
        display: flex;
        align-items: center;
    }
    
    .input-label i {
        margin-right: 10px;
        width: 20px;
    }
    
    .input-field {
        width: 100%;
        padding: 12px 15px;
        border: 1px solid #c8e6c9;
        border-radius: 6px;
        font-size: 16px;
        transition: all 0.3s;
        padding-right: 40px;
    }
    
    .input-field:focus {
        outline: none;
        border-color: #4caf50;
        box-shadow: 0 0 0 3px rgba(76, 175, 80, 0.2);
    }
    
    .toggle-password {
        position: absolute;
        right: 12px;
        top: 38px;
        transform: translateY(-50%);
        cursor: pointer;
        color: #777;
    }
    
    .btn-group {
        display: flex;
        gap: 15px;
        margin-top: 30px;
    }
    
    .btn {
        flex: 1;
        padding: 12px 20px;
        border: none;
        border-radius: 6px;
        font-size: 16px;
        font-weight: 600;
        cursor: pointer;
        transition: all 0.3s;
        display: flex;
        align-items: center;
        justify-content: center;
    }
    
    .btn-primary {
        background-color: #4caf50;
        color: white;
    }
    
    .btn-primary:hover {
        background-color: #2e7d32;
        transform: translateY(-2px);
        box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
    }
    
    .btn-secondary {
        background-color: #f5f5f5;
        color: #333;
        border: 1px solid #ddd;
    }
    
    .btn-secondary:hover {
        background-color: #e0e0e0;
        transform: translateY(-2px);
        box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
    }
    
    .btn i {
        margin-right: 8px;
    }
    
    @media (max-width: 576px) {
        .btn-group {
            flex-direction: column;
        }
        
        .form-container {
            padding: 20px;
        }
    }
</style>
<script>
    function togglePasswordVisibility(fieldId, iconId) {
        const passwordField = document.getElementById(fieldId);
        const toggleIcon = document.getElementById(iconId);
        
        if (passwordField.type === 'password') {
            passwordField.type = 'text';
            toggleIcon.classList.remove('fa-eye');
            toggleIcon.classList.add('fa-eye-slash');
        } else {
            passwordField.type = 'password';
            toggleIcon.classList.remove('fa-eye-slash');
            toggleIcon.classList.add('fa-eye');
        }
    }
</script>
</head>

<body>
    <div class="container">
        <h1 class="page-title">Change Password</h1>
        
        <div class="form-container">
            <form id="form1" name="form1" method="post" action="">
                <div class="password-rules">
                    <h3><i class="fas fa-info-circle"></i> Password Requirements</h3>
                    <ul class="rules-list">
                        <li><i class="fas fa-check-circle"></i> At least 8 characters long</li>
                        <li><i class="fas fa-check-circle"></i> Contains at least one uppercase letter</li>
                        <li><i class="fas fa-check-circle"></i> Contains at least one lowercase letter</li>
                        <li><i class="fas fa-check-circle"></i> Contains at least one number</li>
                    </ul>
                </div>
                
                <div class="form-group">
                    <div class="input-group">
                        <label class="input-label"><i class="fas fa-lock"></i> Old Password</label>
                        <input type="password" name="txt_oldpassword" id="txt_oldpassword" class="input-field" 
                               placeholder="Enter your current password" required 
                               pattern="(?=.*\d)(?=.*[a-z])(?=.*[A-Z]).{8,}" 
                               title="Must contain at least one number and one uppercase and lowercase letter, and at least 8 or more characters"/>
                        <span class="toggle-password" onclick="togglePasswordVisibility('txt_oldpassword', 'toggleOld')">
                            <i id="toggleOld" class="fas fa-eye"></i>
                        </span>
                    </div>
                    
                    <div class="input-group">
                        <label class="input-label"><i class="fas fa-key"></i> New Password</label>
                        <input type="password" name="txt_newpassword" id="txt_newpassword" class="input-field" 
                               placeholder="Enter your new password" required 
                               pattern="(?=.*\d)(?=.*[a-z])(?=.*[A-Z]).{8,}" 
                               title="Must contain at least one number and one uppercase and lowercase letter, and at least 8 or more characters"/>
                        <span class="toggle-password" onclick="togglePasswordVisibility('txt_newpassword', 'toggleNew')">
                            <i id="toggleNew" class="fas fa-eye"></i>
                        </span>
                    </div>
                    
                    <div class="input-group">
                        <label class="input-label"><i class="fas fa-key"></i> Re-Type Password</label>
                        <input type="password" name="txt_repassword" id="txt_repassword" class="input-field" 
                               placeholder="Re-enter your new password" required 
                               pattern="(?=.*\d)(?=.*[a-z])(?=.*[A-Z]).{8,}" 
                               title="Must contain at least one number and one uppercase and lowercase letter, and at least 8 or more characters"/>
                        <span class="toggle-password" onclick="togglePasswordVisibility('txt_repassword', 'toggleRe')">
                            <i id="toggleRe" class="fas fa-eye"></i>
                        </span>
                    </div>
                </div>
                
                <div class="btn-group">
                    <button type="submit" name="btn_change" id="btn_change" class="btn btn-primary">
                        <i class="fas fa-sync-alt"></i> Change Password
                    </button>
                    <button type="button" name="btn_cancel" id="btn_cancel" class="btn btn-secondary" onclick="window.location.href='MyProfile.php'">
                        <i class="fas fa-times"></i> Cancel
                    </button>
                </div>
            </form>
        </div>
    </div>
</body>
</html>