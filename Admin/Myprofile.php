
<?php include("../Assets/Connection/Connection.php");
include("Header.php");
?>

<!DOCTYPE html>
<html>
<head>
    <meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
    <title>Admin Profile</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <style>
    /* Dark Blue & Orange Theme - Consistent with other pages */
    .profile-container {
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
    
    .profile-card {
        background: linear-gradient(145deg, var(--medium-blue), var(--light-blue));
        border-radius: 12px;
        padding: 30px;
        box-shadow: var(--shadow);
        border-top: 4px solid var(--orange);
        width: 100%;
        max-width: 500px;
    }
    
    .profile-header {
        text-align: center;
        margin-bottom: 30px;
    }
    
    .profile-header h1 {
        color: var(--orange);
        margin: 0 0 10px 0;
        font-size: 28px;
    }
    
    .profile-details {
        margin-bottom: 30px;
    }
    
    .detail-row {
        display: flex;
        margin-bottom: 20px;
        padding-bottom: 15px;
        border-bottom: 1px dashed rgba(255, 255, 255, 0.1);
    }
    
    .detail-label {
        min-width: 100px;
        font-weight: bold;
        color: var(--light-orange);
    }
    
    .detail-value {
        flex: 1;
        word-break: break-word;
    }
    
    .action-links {
        display: flex;
        justify-content: center;
        gap: 20px;
        margin-top: 20px;
    }
    
    .action-link {
        padding: 10px 20px;
        border-radius: 30px;
        text-decoration: none;
        font-weight: bold;
        transition: all 0.3s ease;
        text-align: center;
        min-width: 120px;
    }
    
    .edit-link {
        background-color: var(--orange);
        color: var(--dark-blue);
    }
    
    .password-link {
        background-color: var(--medium-blue);
        color: var(--light-text);
        border: 2px solid var(--orange);
    }
    
    .action-link:hover {
        opacity: 0.9;
        transform: translateY(-2px);
    }
    
    /* Responsive Design */
    @media screen and (max-width: 600px) {
        .profile-card {
            padding: 20px;
            margin: 0 15px;
        }
        
        .detail-row {
            flex-direction: column;
            gap: 5px;
        }
        
        .action-links {
            flex-direction: column;
            gap: 15px;
        }
        
        .action-link {
            width: 100%;
        }
    }
    </style>
</head>
<body>
<div class="profile-container">
    <div class="profile-card">
        <div class="profile-header">
            <h1>Admin Profile</h1>
        </div>
        
        <div class="profile-details">
            <?php
            $selectquery = "select * from tbl_admin where admin_id ='".$_SESSION["aid"]."'";
            $row=$conn->query($selectquery);
            if($data=$row->fetch_assoc())
            {
            ?>
            
            <div class="detail-row">
                <div class="detail-label">Name:</div>
                <div class="detail-value"><?php echo htmlspecialchars($data["admin_name"]); ?></div>
            </div>
            
            <div class="detail-row">
                <div class="detail-label">Email:</div>
                <div class="detail-value"><?php echo htmlspecialchars($data["admin_email"]); ?></div>
            </div>
            
            <div class="detail-row">
                <div class="detail-label">Contact:</div>
                <div class="detail-value"><?php echo htmlspecialchars($data["admin_contact"]); ?></div>
            </div>
            
            <?php } ?>
        </div>
        
        <div class="action-links">
            <a href="Edit_profile.php" class="action-link edit-link">Edit Profile</a>
            <a href="ChangePassword.php" class="action-link password-link">Change Password</a>
        </div>
    </div>
</div>
</body>
</html>