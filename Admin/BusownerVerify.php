<?php include("../Assets/Connection/Connection.php");
include("Header.php");
?>
<?php
if(isset($_GET["aid"]))
{
$updateQuery = "update tbl_busowner set busowner_status = 1 where busowner_id  = '".$_GET["aid"]."'";
		if($conn -> query($updateQuery))
		{
			?>
        <script>
		alert("Accepted");
		window.location="BusownerVerify.php";
		</script>
        <?php
			
		}
}
?>
<?php
if(isset($_GET["rid"]))
{
$updateQuery = "update tbl_busowner set busowner_status = 2 where busowner_id  = '".$_GET["rid"]."'";
		if($conn -> query($updateQuery))
		{
			?>
        <script>
		alert("Rejected");
		window.location="BusownerVerify.php";
		</script>
        <?php
			
		}
}
?>


<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
<title>Bus Owner Verification</title>
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<style>
    /* Dark Blue & Orange Theme */
    .verification-container {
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
    }
    
    .verification-container h1 {
        text-align: center;
        color: var(--orange);
        margin-bottom: 30px;
        padding-top: 20px;
    }
    
    .nav-tabs {
        display: flex;
        justify-content: center;
        margin-bottom: 30px;
        flex-wrap: wrap;
        gap: 15px;
    }
    
    .nav-tabs a {
        display: inline-block;
        background-color: var(--medium-blue);
        color: var(--orange);
        padding: 12px 25px;
        text-decoration: none;
        border-radius: 30px;
        font-weight: bold;
        transition: all 0.3s ease;
        border: 2px solid var(--orange);
    }
    
    .nav-tabs a:hover {
        background-color: var(--orange);
        color: var(--dark-blue);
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
        border-top: 4px solid var(--orange);
    }
    
    .owner-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 10px 20px rgba(0, 0, 0, 0.4);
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
    
    .card-footer {
        padding: 15px 20px;
        background-color: rgba(0, 0, 0, 0.2);
        display: flex;
        justify-content: center;
        gap: 15px;
    }
    
    .action-btn {
        padding: 8px 20px;
        border-radius: 30px;
        border: none;
        font-weight: bold;
        cursor: pointer;
        transition: all 0.3s ease;
        text-decoration: none;
        display: inline-block;
        text-align: center;
    }
    
    .accept-btn {
        background-color: #4CAF50;
        color: white;
    }
    
    .reject-btn {
        background-color: #f44336;
        color: white;
    }
    
    .action-btn:hover {
        opacity: 0.9;
        transform: scale(1.05);
    }
    
    /* Responsive Design */
    @media screen and (max-width: 768px) {
        .cards-container {
            grid-template-columns: 1fr;
        }
        
        .nav-tabs a {
            width: 100%;
            text-align: center;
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
    }
</style>
</head>

<body>
<div class="verification-container">
    <h1>Bus Owner Verification</h1>

    <form id="form1" name="form1" method="post">
        <div class="nav-tabs">
            <a href="AcceptedbusownerList.php">Accepted Bus Owners</a>
            <a href="RejectedbusownerList.php">Rejected Bus Owners</a>
        </div>

        <div class="cards-container">
            <?php
            $selectquery = "select * from tbl_busowner s inner join tbl_place p on p.place_id = s.place_id inner join tbl_district d on d.district_id = p.district_id";
            $result= $conn->query($selectquery);
            $i=0;
            while($data = $result->fetch_assoc())
            {
                $i++;
            ?> 
            
            <div class="owner-card">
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
                
                <div class="card-footer">
                    <a href="BusownerVerify.php?aid=<?php echo $data["busowner_id"]?>" class="action-btn accept-btn">Accept</a>
                    <a href="BusownerVerify.php?rid=<?php echo $data["busowner_id"]?>" class="action-btn reject-btn">Reject</a>
                </div>
            </div>
            
            <?php
            }
            ?>
        </div>
    </form>
</div>
</body>
</html>