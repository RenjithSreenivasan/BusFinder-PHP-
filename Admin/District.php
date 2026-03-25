<?php
include("../Assets/Connection/Connection.php");
include("Header.php");
if (isset($_POST["btn_submit"])) {
    $district = $_POST["txt_district"];
    $hid = $_POST["txt_hidden"];

    if ($hid == "") {
        $insertquery = "INSERT INTO tbl_district(district_name) VALUES('" . $district . "')";
        if ($conn->query($insertquery)) {
            echo '<script>alert("District Added"); window.location="District.php";</script>';
        }
    } else {
        $updateQuery = "UPDATE tbl_district SET district_name = '" . $district . "' WHERE district_id = '" . $hid . "'";
        if ($conn->query($updateQuery)) {
            echo '<script>alert("District Updated"); window.location="District.php";</script>';
        }
    }
}

if (isset($_GET["did"])) {
    $deleteQuery = "DELETE FROM tbl_district WHERE district_id = '" . $_GET["did"] . "'";
    if ($conn->query($deleteQuery)) {
        echo '<script>alert("District Deleted"); window.location="District.php";</script>';
    }
}

$eid = "";
$ename = "";
if (isset($_GET["eid"])) {
    $selectdistrict = "SELECT * FROM tbl_district WHERE district_id = '" . $_GET["eid"] . "'";
    $districtRow = $conn->query($selectdistrict);
    if ($districtData = $districtRow->fetch_assoc()) {
        $eid = $districtData["district_id"];
        $ename = $districtData["district_name"];
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>District Management</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <style>
        /* Dark Blue & Orange Theme */
        .district-container {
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
        
        .district-container h2, .district-container h3 {
            text-align: center;
            color: var(--orange);
            margin-bottom: 30px;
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
        
        .form-group {
            margin-bottom: 20px;
        }
        
        .form-group label {
            display: block;
            margin-bottom: 8px;
            font-weight: bold;
            color: var(--light-orange);
        }
        
        .form-group input[type="text"] {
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
        
        .form-group input[type="text"]:focus {
            border-color: var(--orange);
            outline: none;
        }
        
        .button-group {
            display: flex;
            gap: 15px;
            justify-content: center;
        }
        
        .btn {
            padding: 12px 25px;
            border: none;
            border-radius: 30px;
            font-weight: bold;
            cursor: pointer;
            transition: all 0.3s ease;
            font-size: 16px;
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
        
        .district-card {
            background: linear-gradient(145deg, var(--medium-blue), var(--light-blue));
            border-radius: 12px;
            box-shadow: var(--shadow);
            overflow: hidden;
            transition: transform 0.3s ease, box-shadow 0.3s ease;
            border-top: 4px solid var(--orange);
            padding: 20px;
            text-align: center;
        }
        
        .district-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 20px rgba(0, 0, 0, 0.4);
        }
        
        .district-name {
            font-size: 1.4rem;
            margin: 0 0 15px 0;
            color: var(--orange);
            font-weight: 600;
        }
        
        .district-id {
            color: var(--light-text);
            font-size: 0.9rem;
            margin: 0 0 20px 0;
            opacity: 0.8;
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
            
            .button-group {
                flex-direction: column;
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
        }
    </style>
</head>
<body>
<div class="district-container">
    <h2>District Management</h2>

    <div class="form-container">
        <form method="post" action="">
            <input type="hidden" name="txt_hidden" value="<?php echo $eid; ?>" />
            
            <div class="form-group">
                <label for="txt_district">District Name:</label>
                <input type="text" id="txt_district" name="txt_district" value="<?php echo $ename; ?>" required
                       pattern="^[A-Z]+[a-zA-Z ]*$"
                       title="First letter capital, alphabets and spaces only" />
            </div>
            
            <div class="button-group">
                <input type="submit" name="btn_submit" class="btn btn-submit" 
                       value="<?php echo ($eid == "") ? 'Add District' : 'Update District'; ?>" />
                <input type="reset" class="btn btn-reset" value="Cancel" />
            </div>
        </form>
    </div>

    <h3>District List</h3>
    <div class="cards-container">
        <?php
        $SelQry = "SELECT * FROM tbl_district";
        $result = $conn->query($SelQry);
        $i = 0;
        
        if ($result->num_rows > 0) {
            while ($data = $result->fetch_assoc()) {
                $i++;
        ?>
        <div class="district-card">
            <h3 class="district-name"><?php echo $data['district_name']; ?></h3>
           
            <div class="action-links">
                <a href="District.php?eid=<?php echo $data['district_id']; ?>" class="action-link edit-link">Edit</a>
                <a href="District.php?did=<?php echo $data['district_id']; ?>" 
                   class="action-link delete-link" 
                   onclick="return confirm('Are you sure you want to delete this district?')">Delete</a>
            </div>
        </div>
        <?php
            }
        } else {
        ?>
        <div class="empty-state">
            <h3>No Districts Found</h3>
            <p>There are currently no districts in the system. Add one using the form above.</p>
        </div>
        <?php
        }
        ?>
    </div>
</div>
</body>
</html>