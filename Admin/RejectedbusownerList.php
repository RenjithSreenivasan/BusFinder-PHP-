<?php include("../Assets/Connection/Connection.php");
include("Header.php");
?>


<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
<title>Rejected Bus Owners</title>
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<style>
    /* Dark Blue & Orange Theme */
    .rejected-container {
        --dark-blue: #0a1930;
        --medium-blue: #152642;
        --light-blue: #1e3a5f;
        --orange: #ff7b31;
        --light-orange: #ff9d5c;
        --light-text: #f5f5f5;
        --shadow: 0 4px 6px rgba(0, 0, 0, 0.3);
        --red: #f44336;
        
        background-color: var(--dark-blue);
        color: var(--light-text);
        font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        padding: 20px;
        min-height: 100vh;
    }
    
    .rejected-container h1 {
        text-align: center;
        color: var(--orange);
        margin-bottom: 30px;
        padding-top: 20px;
    }
    
    .cards-container {
        display: grid;
        grid-template-columns: repeat(auto-fill, minmax(350px, 1fr));
        gap: 25px;
        padding: 20px;
    }
    
    .owner-card {
        background: linear-gradient(145deg, var(--medium-blue), var(--light-blue));
        border-radius: 12px;
        box-shadow: var(--shadow);
        overflow: hidden;
        transition: transform 0.3s ease, box-shadow 0.3s ease;
        border-top: 4px solid var(--red);
        position: relative;
    }
    
    .owner-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 10px 20px rgba(0, 0, 0, 0.4);
    }
    
    .status-badge {
        position: absolute;
        top: 15px;
        right: 15px;
        background-color: var(--red);
        color: white;
        padding: 5px 15px;
        border-radius: 20px;
        font-size: 0.8rem;
        font-weight: bold;
    }
    
    .card-header {
        padding: 20px;
        border-bottom: 1px solid var(--light-blue);
        display: flex;
        align-items: center;
        gap: 15px;
    }
    
    .owner-photo {
        width: 80px;
        height: 80px;
        border-radius: 50%;
        object-fit: cover;
        border: 2px solid var(--orange);
    }
    
    .owner-name {
        font-size: 1.4rem;
        margin: 0;
        color: var(--orange);
        font-weight: 600;
    }
    
    .owner-id {
        color: var(--light-text);
        font-size: 0.9rem;
        margin: 5px 0 0 0;
    }
    
    .card-body {
        padding: 20px;
    }
    
    .detail-row {
        display: flex;
        margin-bottom: 12px;
        border-bottom: 1px dashed rgba(255, 255, 255, 0.1);
        padding-bottom: 12px;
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
    
    /* Back button */
    .back-link {
        display: block;
        text-align: center;
        margin: 30px auto;
        width: 200px;
        padding: 12px 25px;
        background-color: var(--medium-blue);
        color: var(--orange);
        text-decoration: none;
        border-radius: 30px;
        font-weight: bold;
        transition: all 0.3s ease;
        border: 2px solid var(--orange);
    }
    
    .back-link:hover {
        background-color: var(--orange);
        color: var(--dark-blue);
    }
    
    /* Empty state */
    .empty-state {
        text-align: center;
        padding: 40px;
        background-color: var(--medium-blue);
        border-radius: 12px;
        margin: 20px auto;
        max-width: 600px;
        color: var(--light-text);
        grid-column: 1 / -1;
    }
    
    /* Responsive Design */
    @media screen and (max-width: 768px) {
        .cards-container {
            grid-template-columns: 1fr;
        }
    }
    
    @media screen and (max-width: 480px) {
        .card-header {
            flex-direction: column;
            text-align: center;
        }
        
        .detail-row {
            flex-direction: column;
        }
        
        .detail-label {
            margin-bottom: 5px;
        }
        
        .status-badge {
            position: static;
            margin-bottom: 10px;
            display: inline-block;
        }
    }
</style>
</head>

<body>
<div class="rejected-container">
    <h1>Rejected Bus Owners</h1>

    <div class="cards-container">
        <?php
        $selectquery = "select * from tbl_busowner s inner join tbl_place p on p.place_id = s.place_id inner join tbl_district d on d.district_id = p.district_id where s.busowner_status=2";
        $result= $conn->query($selectquery);
        $i=0;
        
        if ($result->num_rows > 0) {
            while($data = $result->fetch_assoc())
            {
                $i++;
        ?> 
        
        <div class="owner-card">
            <div class="status-badge">Rejected</div>
            
            <div class="card-header">
                <img src="../Assets/File/User/<?php echo $data['busowner_photo']?>" class="owner-photo" alt="Bus Owner Photo" />
                <div>
                    <h3 class="owner-name"><?php echo $data['busowner_name']?></h3>
                    <p class="owner-id">ID: <?php echo $data['busowner_id']?></p>
                </div>
            </div>
            
            <div class="card-body">
                <div class="detail-row">
                    <span class="detail-label">Email:</span>
                    <span class="detail-value"><?php echo $data['busowner_email']?></span>
                </div>
                
                <div class="detail-row">
                    <span class="detail-label">Contact:</span>
                    <span class="detail-value"><?php echo $data['busowner_contact']?></span>
                </div>
                <div class="detail-row">
                    <span class="detail-label">Aadhaar:</span>
                    <span class="detail-value"><?php echo $data['busowner_aadhaar']?></span>
                </div>
                
                <div class="detail-row">
                    <span class="detail-label">Address:</span>
                    <span class="detail-value"><?php echo $data['busowner_address']?></span>
                </div>
                
                <div class="detail-row">
                    <span class="detail-label">Gender:</span>
                    <span class="detail-value"><?php echo $data['busowner_gender']?></span>
                </div>
                
                <div class="detail-row">
                    <span class="detail-label">DOB:</span>
                    <span class="detail-value"><?php echo $data['busowner_dob']?></span>
                </div>
                
                <div class="detail-row">
                    <span class="detail-label">District:</span>
                    <span class="detail-value"><?php echo $data["district_name"]?></span>
                </div>
                
                <div class="detail-row">
                    <span class="detail-label">Place:</span>
                    <span class="detail-value"><?php echo $data["place_name"]?></span>
                </div>
            </div>
        </div>
        
        <?php
            }
        } else {
        ?>
        <div class="empty-state">
            <h2>No Rejected Bus Owners</h2>
            <p>There are currently no rejected bus owners in the system.</p>
        </div>
        <?php
        }
        ?>
    </div>
    
    <a href="BusownerVerify.php" class="back-link">Back to Verification</a>
</div>
</body>
</html>