
<?php include("../Assets/Connection/Connection.php");
include("Header.php");
if(isset($_POST["btn_change"]))
{
     $old=$_POST["txt_oldpassword"];
	 $new=$_POST["txt_newpassword"];
	 $repass=$_POST["txt_repassword"];
	 
	 $selquery="select admin_password from tbl_admin where admin_id ='".$_SESSION["aid"]."'";
	 $res=$conn->query($selquery);
	 $data=$res->fetch_assoc();
	 if($old == $data["admin_password"])
	 {
		 if($new == $repass)
		 {	
		$updateQuery = "update tbl_admin set admin_password ='".$new."' where admin_id = '".$_SESSION["aid"]."'";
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
<html>
<head>
    <meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
    <title>Change Password</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <style>
    /* Dark Blue & Orange Theme - Consistent with other pages */
    .change-password-container {
        --dark-blue: #0a1930;
        --medium-blue: #152642;
        --light-blue: #1e3a5f;
        --orange: #ff7b31;
        --light-orange: #ff9d5c;
        --light-text: #f5f5f5;
        --shadow: 0 4px 6px rgba(0, 0, 0, 0.3);
        
        background-color: var(--dark-blue);
        color: var(--light-text);
        font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        padding: 20px;
        min-height: 100vh;
        display: flex;
        flex-direction: column;
        align-items: center;
        justify-content: center;
    }
    
    .change-password-card {
        background: linear-gradient(145deg, var(--medium-blue), var(--light-blue));
        border-radius: 12px;
        padding: 30px;
        box-shadow: var(--shadow);
        border-top: 4px solid var(--orange);
        width: 100%;
        max-width: 500px;
    }
    
    .change-password-header {
        text-align: center;
        margin-bottom: 30px;
    }
    
    .change-password-header h1 {
        color: var(--orange);
        margin: 0 0 10px 0;
        font-size: 28px;
    }
    
    .form-group {
        margin-bottom: 20px;
    }
    
    .form-group label {
        display: block;
        margin-bottom: 8px;
        font-weight: bold;
        color: var(--light-orange);
    }
    
    .form-group input[type="password"] {
        width: 100%;
        padding: 12px 15px;
        border: 2px solid var(--light-blue);
        border-radius: 8px;
        background-color: var(--dark-blue);
        color: var(--light-text);
        font-size: 16px;
        transition: border-color 0.3s ease;
        box-sizing: border-box;
    }
    
    .form-group input[type="password"]:focus {
        border-color: var(--orange);
        outline: none;
    }
    
    .password-requirements {
        background-color: rgba(255, 157, 92, 0.1);
        border-radius: 8px;
        padding: 15px;
        margin-bottom: 20px;
        font-size: 14px;
        color: var(--light-orange);
    }
    
    .password-requirements ul {
        margin: 0;
        padding-left: 20px;
    }
    
    .button-container {
        display: flex;
        justify-content: center;
        gap: 15px;
        margin-top: 25px;
    }
    
    .btn {
        padding: 12px 25px;
        border: none;
        border-radius: 30px;
        font-weight: bold;
        cursor: pointer;
        transition: all 0.3s ease;
        font-size: 16px;
        min-width: 140px;
    }
    
    .btn-change {
        background-color: var(--orange);
        color: var(--dark-blue);
    }
    
    .btn-cancel {
        background-color: var(--medium-blue);
        color: var(--light-text);
        border: 2px solid var(--orange);
    }
    
    .btn:hover {
        opacity: 0.9;
        transform: translateY(-2px);
    }
    
    /* Responsive Design */
    @media screen and (max-width: 600px) {
        .change-password-card {
            padding: 20px;
            margin: 0 15px;
        }
        
        .button-container {
            flex-direction: column;
            gap: 10px;
        }
        
        .btn {
            width: 100%;
        }
    }
    </style>
</head>
<body>
<div class="change-password-container">
    <div class="change-password-card">
        <div class="change-password-header">
            <h1>Change Password</h1>
        </div>
        
        <div class="password-requirements">
            <strong>Password Requirements:</strong>
            <ul>
                <li>At least 8 characters long</li>
                <li>Contains at least one uppercase letter</li>
                <li>Contains at least one lowercase letter</li>
                <li>Contains at least one number</li>
            </ul>
        </div>
        
        <form id="form1" name="form1" method="post" action="">
            <div class="form-group">
                <label for="txt_oldpassword">Old Password:</label>
                <input type="password" name="txt_oldpassword" id="txt_oldpassword" 
                       placeholder="Enter your current password" 
                       required pattern="(?=.*\d)(?=.*[a-z])(?=.*[A-Z]).{8,}" 
                       title="Must contain at least one number and one uppercase and lowercase letter, and at least 8 or more characters" />
            </div>
            
            <div class="form-group">
                <label for="txt_newpassword">New Password:</label>
                <input type="password" name="txt_newpassword" id="txt_newpassword" 
                       placeholder="Enter your new password" 
                       required pattern="(?=.*\d)(?=.*[a-z](?=.*[A-Z])).{8,}" 
                       title="Must contain at least one number and one uppercase and lowercase letter, and at least 8 or more characters" />
            </div>
            
            <div class="form-group">
                <label for="txt_repassword">Re-Type Password:</label>
                <input type="password" name="txt_repassword" id="txt_repassword"  
                       placeholder="Re-enter your new password"
                       required pattern="(?=.*\d)(?=.*[a-z])(?=.*[A-Z]).{8,}" 
                       title="Must contain at least one number and one uppercase and lowercase letter, and at least 8 or more characters" />
            </div>
            
            <div class="button-container">
                <input type="submit" name="btn_change" id="btn_change" value="Change Password" class="btn btn-change" />
                <input type="button" name="btn_cancel" id="btn_cancel" value="Cancel" class="btn btn-cancel" 
                       onclick="window.location.href='MyProfile.php'" />
            </div>
        </form>
    </div>
</div>

<script>
// JavaScript to validate that new password and confirm password match
document.getElementById('form1').addEventListener('submit', function(e) {
    var newPassword = document.getElementById('txt_newpassword').value;
    var confirmPassword = document.getElementById('txt_repassword').value;
    
    if (newPassword !== confirmPassword) {
        e.preventDefault();
        alert('New password and confirm password do not match!');
        document.getElementById('txt_repassword').focus();
    }
});
</script>
</body>
</html>