<?php include("../Assets/Connection/Connection.php");
session_start();
if(isset($_POST["btn_update"]))
{
     $photo = $_POST["old_photo"];
	
	if(isset($_FILES["img_photo"]["name"]) && $_FILES["img_photo"]["name"] != "")
	{
	$photo=$_FILES["img_photo"]["name"];
	$temp=$_FILES["img_photo"]["tmp_name"];
	move_uploaded_file($temp,'../Assets/File/User/'.$photo);
	}
	
		$updateQuery = "update tbl_busowner set 
		busowner_name = '".$_POST["txt_name"]."',
		busowner_email = '".$_POST["txt_email"]."',
		busowner_contact = '".$_POST["txt_contact"]."',
		busowner_address = '".$_POST["txt_address"]."',
		busowner_photo = '".$photo."' 
		where busowner_id = '".$_SESSION["bid"]."'";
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
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
<title>Edit Profile</title>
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
    }
    
    .container {
        max-width: 800px;
        margin: 0 auto;
    }
    
    .page-title {
        text-align: center;
        margin: 25px 0;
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
    
    .profile-image-section {
        text-align: center;
        margin-bottom: 30px;
        padding-bottom: 20px;
        border-bottom: 1px solid #e8f5e9;
    }
    
    .current-photo {
        width: 150px;
        height: 150px;
        border-radius: 50%;
        object-fit: cover;
        border: 4px solid #c8e6c9;
        margin-bottom: 15px;
    }
    
    .file-input-container {
        position: relative;
        display: inline-block;
        margin-top: 15px;
    }
    
    .file-input-label {
        display: inline-block;
        padding: 10px 20px;
        background-color: #4caf50;
        color: white;
        border-radius: 5px;
        cursor: pointer;
        transition: all 0.3s;
    }
    
    .file-input-label:hover {
        background-color: #2e7d32;
    }
    
    .file-input {
        position: absolute;
        left: 0;
        top: 0;
        opacity: 0;
        width: 100%;
        height: 100%;
        cursor: pointer;
    }
    
    .form-group {
        margin-bottom: 25px;
    }
    
    .form-row {
        display: grid;
        grid-template-columns: 1fr 2fr;
        gap: 20px;
        align-items: center;
        margin-bottom: 20px;
    }
    
    @media (max-width: 768px) {
        .form-row {
            grid-template-columns: 1fr;
            gap: 8px;
            text-align: left;
        }
    }
    
    .form-label {
        font-weight: 600;
        color: #2e7d32;
        display: flex;
        align-items: center;
    }
    
    .form-label i {
        margin-right: 10px;
        width: 20px;
    }
    
    .form-input {
        width: 100%;
        padding: 12px 15px;
        border: 1px solid #c8e6c9;
        border-radius: 6px;
        font-size: 16px;
        transition: all 0.3s;
    }
    
    .form-input:focus {
        outline: none;
        border-color: #4caf50;
        box-shadow: 0 0 0 3px rgba(76, 175, 80, 0.2);
    }
    
    .input-hint {
        font-size: 0.85rem;
        color: #666;
        margin-top: 5px;
        display: block;
    }
    
    .btn-container {
        text-align: center;
        margin-top: 30px;
    }
    
    .btn-update {
        background-color: #4caf50;
        color: white;
        border: none;
        padding: 12px 30px;
        font-size: 16px;
        font-weight: 600;
        border-radius: 6px;
        cursor: pointer;
        transition: all 0.3s;
        display: inline-flex;
        align-items: center;
        justify-content: center;
    }
    
    .btn-update i {
        margin-right: 8px;
    }
    
    .btn-update:hover {
        background-color: #2e7d32;
        transform: translateY(-2px);
        box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
    }
    
    .form-note {
        text-align: center;
        margin-top: 20px;
        color: #666;
        font-size: 0.9rem;
    }
</style>
</head>

<body>
    <div class="container">
        <h1 class="page-title">Edit Profile</h1>
        
        <div class="form-container">
            <form id="form1" name="form1" method="post" action="" enctype="multipart/form-data">
                <?php
                    $selectquery = "select * from tbl_busowner where busowner_id ='".$_SESSION["bid"]."'";
                    $row=$conn->query($selectquery);
                    if($data=$row->fetch_assoc()):
                ?>
                
                <div class="profile-image-section">
                    <img src="../Assets/File/User/<?php echo $data["busowner_photo"]; ?>" class="current-photo" alt="Profile Photo" />
                    <input type="hidden" name="old_photo" value="<?php echo $data["busowner_photo"]; ?>" />
                    
                    <div class="file-input-container">
                        <label for="img_photo" class="file-input-label">
                            <i class="fas fa-camera"></i> Change Photo
                        </label>
                        <input type="file" name="img_photo" id="img_photo" class="file-input" />
                    </div>
                </div>
                
                <div class="form-group">
                    <div class="form-row">
                        <label class="form-label"><i class="fas fa-user"></i> Name</label>
                        <div>
                            <input type="text" name="txt_name" id="txt_name" class="form-input" 
                                   value="<?php echo $data["busowner_name"];?>" 
                                   required title="Name Allows Only Alphabets,Spaces and First Letter Must Be Capital Letter" 
                                   pattern="^[A-Z]+[a-zA-Z ]*$"/>
                            <span class="input-hint">Must start with a capital letter and contain only letters and spaces</span>
                        </div>
                    </div>
                    
                    <div class="form-row">
                        <label class="form-label"><i class="fas fa-envelope"></i> Email</label>
                        <input type="email" name="txt_email" id="txt_email" class="form-input" 
                               value="<?php echo $data["busowner_email"];?>"/>
                    </div>
                    
                    <div class="form-row">
                        <label class="form-label"><i class="fas fa-phone"></i> Contact</label>
                        <div>
                            <input type="text" name="txt_contact" id="txt_contact" class="form-input" 
                                   value="<?php echo $data["busowner_contact"];?>" 
                                   required pattern="[7-9]{1}[0-9]{9}" 
                                   title="Phone number with 7-9 and remaining 9 digits with 0-9"/>
                            <span class="input-hint">Must be a valid 10-digit phone number starting with 7, 8, or 9</span>
                        </div>
                    </div>
                    
                    <div class="form-row">
                        <label class="form-label"><i class="fas fa-home"></i> Address</label>
                        <input type="text" name="txt_address" id="txt_address" class="form-input" 
                               value="<?php echo $data["busowner_address"];?>" required/>
                    </div>
                </div>
                
                <div class="btn-container">
                    <button type="submit" name="btn_update" id="btn_update" class="btn-update">
                        <i class="fas fa-save"></i> Update Profile
                    </button>
                </div>
                
                <p class="form-note">Make sure to save your changes after editing your information.</p>
                
                <?php endif; ?>
            </form>
        </div>
    </div>
</body>
</html>