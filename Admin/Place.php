<?php include("../Assets/Connection/Connection.php"); 
include("Header.php");
?>

<?php 

if(isset($_POST["btn_submit"]))
{
	$place = $_POST["txt_place"];
	$district = $_POST["sel_district"];
	$hid=$_POST["txt_hidden"];
	if($hid =="")
	{
	$insertQuery = "insert into tbl_place(place_name, district_id) values('".$place."', '".$district."')";
	if($conn -> query($insertQuery))
	{
		
		?>
        <script>
		alert("Inserted");
		window.location="Place.php";
		</script>
        <?php
		
		
		}
	}else
	{
		$updateQuery = "update tbl_place set place_name = '".$place."', district_id = '".$district."' where place_id  = '".$hid."'";
		if($conn -> query($updateQuery))
		{
			?>
<script>
		alert("updated");
		window.location="Place.php";
		</script>
<?php
	}
	
	}
}

?>
<?php 
if(isset($_GET["did"]))
{
	$deleteQuery = "delete from tbl_place  where place_id = '".$_GET["did"]."'";
	
	if($conn -> query($deleteQuery))
	{
		?>
		<script>
		alert("Deleted");
		window.location="Place.php";
        </script>
		<?php
		}
	
}



?>

<?php 
$eid="";
$ename="";
$edistrict_id="";
if(isset($_GET["eid"]))
{
	$selectplace = "select * from tbl_place where place_id = '".$_GET["eid"]."'";
	$placeRow = $conn -> query($selectplace);
	if($placeData = $placeRow-> fetch_assoc())
	{
		$eid = $placeData["place_id"];
		$ename= $placeData["place_name"];
		$edistrict_id = $placeData["district_id"];
	}

	
}


?>

<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
<title>Place Management</title>
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<style>
    /* Dark Blue & Orange Theme */
    .place-container {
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
    
    .place-container h1 {
        text-align: center;
        color: var(--orange);
        margin-bottom: 30px;
        padding-top: 20px;
    }
    
    .form-container {
        background: linear-gradient(145deg, var(--medium-blue), var(--light-blue));
        border-radius: 12px;
        padding: 25px;
        margin-bottom: 30px;
        box-shadow: var(--shadow);
        border-top: 4px solid var(--orange);
        max-width: 600px;
        margin-left: auto;
        margin-right: auto;
    }
    
    .form-row {
        display: flex;
        flex-wrap: wrap;
        gap: 20px;
        margin-bottom: 20px;
    }
    
    .form-group {
        flex: 1;
        min-width: 250px;
    }
    
    .form-group label {
        display: block;
        margin-bottom: 8px;
        font-weight: bold;
        color: var(--light-orange);
    }
    
    .form-group input[type="text"],
    .form-group select {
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
    .form-group select:focus {
        border-color: var(--orange);
        outline: none;
    }
    
    .form-group select option {
        background-color: var(--dark-blue);
        color: var(--light-text);
    }
    
    .button-container {
        text-align: center;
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
        margin: 0 10px;
    }
    
    .btn-submit {
        background-color: var(--orange);
        color: var(--dark-blue);
    }
    
    .btn-reset {
        background-color: var(--medium-blue);
        color: var(--light-text);
        border: 2px solid var(--orange);
    }
    
    .btn:hover {
        opacity: 0.9;
        transform: translateY(-2px);
    }
    
    .cards-container {
        display: grid;
        grid-template-columns: repeat(auto-fill, minmax(300px, 1fr));
        gap: 25px;
        padding: 20px;
    }
    
    .place-card {
        background: linear-gradient(145deg, var(--medium-blue), var(--light-blue));
        border-radius: 12px;
        box-shadow: var(--shadow);
        overflow: hidden;
        transition: transform 0.3s ease, box-shadow 0.3s ease;
        border-top: 4px solid var(--orange);
        padding: 20px;
    }
    
    .place-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 10px 20px rgba(0, 0, 0, 0.4);
    }
    
    .place-name {
        font-size: 1.4rem;
        margin: 0 0 10px 0;
        color: var(--orange);
        font-weight: 600;
        text-align: center;
    }
    
    .place-details {
        margin-bottom: 20px;
    }
    
    .detail-row {
        display: flex;
        margin-bottom: 10px;
        padding-bottom: 10px;
        border-bottom: 1px dashed rgba(255, 255, 255, 0.1);
    }
    
    .detail-label {
        min-width: 80px;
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
        gap: 15px;
    }
    
    .action-link {
        padding: 8px 15px;
        border-radius: 20px;
        text-decoration: none;
        font-weight: bold;
        transition: all 0.3s ease;
        font-size: 14px;
    }
    
    .edit-link {
        background-color: var(--orange);
        color: var(--dark-blue);
    }
    
    .delete-link {
        background-color: #f44336;
        color: white;
    }
    
    .action-link:hover {
        opacity: 0.9;
        transform: scale(1.05);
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
        
        .form-row {
            flex-direction: column;
            gap: 15px;
        }
        
        .form-group {
            min-width: 100%;
        }
    }
    
    @media screen and (max-width: 480px) {
        .form-container {
            padding: 15px;
        }
        
        .action-links {
            flex-direction: column;
            gap: 10px;
        }
        
        .action-link {
            text-align: center;
        }
        
        .btn {
            display: block;
            width: 100%;
            margin: 10px 0;
        }
    }
</style>
</head>

<body>
<div class="place-container">
    <h1>Place Management</h1>
    
    <div class="form-container">
        <form id="form1" name="form1" method="post" action="">
            <input type="hidden" name="txt_hidden" id="txt_hidden" value="<?php echo $eid?>" />
            
            <div class="form-row">
                <div class="form-group">
                    <label for="sel_district">District:</label>
                    <select name="sel_district" id="sel_district" required>
                        <option value="">Select District</option>
                        <?php 
                        $selDistrict = "select * from tbl_district";
                        $dataDistrict = $conn -> query($selDistrict);
                        while($row = $dataDistrict -> fetch_assoc())
                        {
                        ?>
                        <option value="<?php echo $row["district_id"] ?>"
                        <?php
                            if($row["district_id"] == $edistrict_id)
                        {
                            echo "Selected";
                        }?>>
                        <?php echo  $row["district_name"] ?></option>
                        <?php } ?>
                    </select>
                </div>
                
                <div class="form-group">
                    <label for="txt_place">Place Name:</label>
                    <input type="text" name="txt_place" id="txt_place" value="<?php echo $ename?>" 
                           required title="Name Allows Only Alphabets,Spaces and First Letter Must Be Capital Letter" 
                           pattern="^[A-Z]+[a-zA-Z ]*$" />
                </div>
            </div>
            
            <div class="button-container">
                <input type="submit" name="btn_submit" id="btn_submit" class="btn btn-submit" 
                       value="<?php echo ($eid == '') ? 'Add Place' : 'Update Place'; ?>" />
                <input type="reset" class="btn btn-reset" value="Cancel" />
            </div>
        </form>
    </div>

    <div class="cards-container">
        <?php 
        $selectquery = "select * from tbl_place p inner join tbl_district d on d.district_id = p.district_id";
        $i=0;
        $data = $conn -> query($selectquery);
        
        if ($data->num_rows > 0) {
            while($row = $data -> fetch_assoc())
            {
                $i++;
        ?>
        <div class="place-card">
            <h3 class="place-name"><?php echo $row["place_name"]?></h3>
            
            <div class="place-details">
                
                
                <div class="detail-row">
                    <span class="detail-label">District:</span>
                    <span class="detail-value"><?php echo $row["district_name"]?></span>
                </div>
                
                
            </div>
            
            <div class="action-links">
                <a href="Place.php?did=<?php echo $row["place_id"]?>" 
                   class="action-link delete-link"
                   onclick="return confirm('Are you sure you want to delete this place?')">Delete</a>
                <a href="Place.php?eid=<?php echo $row["place_id"]?>" class="action-link edit-link">Edit</a>
            </div>
        </div>
        <?php 
            }
        } else {
        ?>
        <div class="empty-state">
            <h3>No Places Found</h3>
            <p>There are currently no places in the system. Add one using the form above.</p>
        </div>
        <?php } ?>
    </div>
</div>
</body>
</html>