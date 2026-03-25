<?php include("../Assets/Connection/Connection.php");
include("Header.php");
if(isset($_POST["btn_update"]))
{
     
	
	
		$updateQuery = "update tbl_admin set 
		admin_name = '".$_POST["txt_name"]."',
		admin_email = '".$_POST["txt_email"]."',
		admin_contact = '".$_POST["txt_contact"]."'
		where admin_id = '".$_SESSION["aid"]."'";
		if($conn -> query($updateQuery))
		{
			?>
        <script>
		alert("updated");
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
    <title>Edit Profile</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <style>
    /* Dark Blue & Orange Theme - Consistent with other pages */
    .edit-profile-container {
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
    
    .edit-profile-card {
        background: linear-gradient(145deg, var(--medium-blue), var(--light-blue));
        border-radius: 12px;
        padding: 30px;
        box-shadow: var(--shadow);
        border-top: 4px solid var(--orange);
        width: 100%;
        max-width: 500px;
    }
    
    .edit-profile-header {
        text-align: center;
        margin-bottom: 30px;
    }
    
    .edit-profile-header h1 {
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
    
    .form-group input[type="text"],
    .form-group input[type="email"] {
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
    
    .form-group input[type="text"]:focus,
    .form-group input[type="email"]:focus {
        border-color: var(--orange);
        outline: none;
    }
    
    .button-container {
        text-align: center;
        margin-top: 25px;
    }
    
    .btn-update {
        padding: 12px 25px;
        background-color: var(--orange);
        color: var(--dark-blue);
        border: none;
        border-radius: 30px;
        font-weight: bold;
        cursor: pointer;
        transition: all 0.3s ease;
        font-size: 16px;
    }
    
    .btn-update:hover {
        opacity: 0.9;
        transform: translateY(-2px);
    }
    
    /* Responsive Design */
    @media screen and (max-width: 600px) {
        .edit-profile-card {
            padding: 20px;
            margin: 0 15px;
        }
    }
    </style>
</head>
<body>
<div class="edit-profile-container">
    <div class="edit-profile-card">
        <div class="edit-profile-header">
            <h1>Edit Profile</h1>
        </div>
        
        <form id="form1" name="form1" method="post" action="">
            <?php
            $selectquery = "select * from tbl_admin where admin_id ='".$_SESSION["aid"]."'";
            $row=$conn->query($selectquery);
            if($data=$row->fetch_assoc())
            {
            ?>
            
            <div class="form-group">
                <label for="txt_name">Name:</label>
                <input type="text" name="txt_name" id="txt_name" 
                       value="<?php echo htmlspecialchars($data["admin_name"]); ?>" 
                       required title="Name Allows Only Alphabets, Spaces and First Letter Must Be Capital Letter" 
                       pattern="^[A-Z]+[a-zA-Z ]*$" />
            </div>
            
            <div class="form-group">
                <label for="txt_email">Email:</label>
                <input type="email" name="txt_email" id="txt_email" 
                       value="<?php echo htmlspecialchars($data["admin_email"]); ?>" />
            </div>
            
            <div class="form-group">
                <label for="txt_contact">Contact:</label>
                <input type="text" name="txt_contact" id="txt_contact" 
                       value="<?php echo htmlspecialchars($data["admin_contact"]); ?>" 
                       required pattern="[7-9]{1}[0-9]{9}" 
                       title="Phone number with 7-9 and remaining 9 digits with 0-9" />
            </div>
            
            <div class="button-container">
                <input type="submit" name="btn_update" id="btn_update" value="Update" class="btn-update" />
            </div>
            
            <?php } ?>
        </form>
    </div>
</div>
</body>
</html>