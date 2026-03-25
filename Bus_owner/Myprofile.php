
<?php include("../Assets/Connection/Connection.php");
include("Header.php");
?>


<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
<title>Profile</title>
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<style>
    /* Base styles */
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
    
    h1 {
        text-align: center;
        margin: 25px 0;
        color: #2e7d32;
        font-size: 2.2rem;
        text-shadow: 1px 1px 2px rgba(0,0,0,0.1);
    }
    
    /* Profile container */
    .profile-container {
        max-width: 600px;
        margin: 0 auto 40px auto;
        padding: 30px;
        background-color: white;
        border-radius: 10px;
        box-shadow: 0 5px 15px rgba(0, 0, 0, 0.08);
        transition: transform 0.3s ease;
    }
    
    .profile-container:hover {
        transform: translateY(-5px);
    }
    
    /* Profile details */
    .profile-header {
        text-align: center;
        margin-bottom: 25px;
    }
    
    .profile-image {
        width: 150px;
        height: 150px;
        border-radius: 50%;
        object-fit: cover;
        border: 4px solid #c8e6c9;
        margin-bottom: 15px;
        transition: all 0.3s ease;
    }
    
    .profile-image:hover {
        border-color: #4caf50;
        transform: scale(1.05);
    }
    
    .profile-details {
        display: grid;
        grid-template-columns: 1fr 2fr;
        gap: 15px;
        margin-bottom: 20px;
    }
    
    .detail-row {
        display: contents;
    }
    
    .detail-label {
        font-weight: 600;
        color: #2e7d32;
        padding: 12px 15px;
        background-color: #e8f5e9;
        border-radius: 5px;
    }
    
    .detail-value {
        padding: 12px 15px;
        background-color: #f9fbf9;
        border-radius: 5px;
        border: 1px solid #e8f5e9;
    }
    
    /* Action links */
    .profile-actions {
        display: flex;
        justify-content: center;
        gap: 20px;
        margin-top: 30px;
        padding-top: 20px;
        border-top: 1px solid #e8f5e9;
    }
    
    .action-link {
        color: #4caf50;
        text-decoration: none;
        font-weight: 600;
        padding: 10px 20px;
        border: 2px solid #4caf50;
        border-radius: 5px;
        transition: all 0.3s;
    }
    
    .action-link:hover {
        background-color: #4caf50;
        color: white;
        transform: translateY(-3px);
    }
    
    /* Responsive design */
    @media (max-width: 768px) {
        .profile-container {
            margin: 0 15px 30px 15px;
            padding: 20px;
        }
        
        h1 {
            font-size: 1.8rem;
        }
        
        .profile-details {
            grid-template-columns: 1fr;
            gap: 10px;
        }
        
        .profile-actions {
            flex-direction: column;
            gap: 15px;
        }
        
        .action-link {
            text-align: center;
        }
    }
    
    @media (max-width: 480px) {
        body {
            padding: 15px;
        }
        
        .profile-container {
            padding: 15px;
        }
        
        .profile-image {
            width: 120px;
            height: 120px;
        }
    }
</style>
</head>

<body>
  <br><br>
<h1>Profile</h1>

<div class="profile-container">
    <?php
    $selectquery = "select * from tbl_busowner s inner join tbl_place p on p.place_id = s.place_id inner join tbl_district d on d.district_id = p.district_id where busowner_id ='".$_SESSION["bid"]."'";
    $row=$conn->query($selectquery);
    if($data=$row->fetch_assoc())
    {
    ?>

    <div class="profile-header">
        <img src="../Assets/File/User/<?php echo $data["busowner_photo"];?>" class="profile-image" />
    </div>

    <div class="profile-details">
        <div class="detail-row">
            <div class="detail-label">Name</div>
            <div class="detail-value"><?php echo $data["busowner_name"];?></div>
        </div>
        
        <div class="detail-row">
            <div class="detail-label">Email</div>
            <div class="detail-value"><?php echo $data["busowner_email"];?></div>
        </div>
        
        <div class="detail-row">
            <div class="detail-label">Contact</div>
            <div class="detail-value"><?php echo $data["busowner_contact"];?></div>
        </div>
        
        <div class="detail-row">
            <div class="detail-label">Address</div>
            <div class="detail-value"><?php echo $data["busowner_address"];?></div>
        </div>
        
        <div class="detail-row">
            <div class="detail-label">District</div>
            <div class="detail-value"><?php echo $data["district_name"];?></div>
        </div>
        
        <div class="detail-row">
            <div class="detail-label">Place</div>
            <div class="detail-value"><?php echo $data["place_name"];?></div>
        </div>
    </div>

    <div class="profile-actions">
        <a href="Edit_profile.php" class="action-link">Edit Profile</a>
        <a href="ChangePassword.php" class="action-link">Change Password</a>
    </div>

    <?php } ?>
</div>
<?php include("Footer.php"); ?>
</body>
</html>