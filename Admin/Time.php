<?php
include("../Assets/Connection/Connection.php");
include("Header.php");

if (isset($_POST["btn_submit"])) {
    $bustime = $_POST["txt_bustime"];
    $hid = $_POST["txt_hidden"];

    if ($hid == "") {
        $insertquery = "INSERT INTO tbl_bustime(bustime_time) VALUES('" . $bustime . "')";
        if ($conn->query($insertquery)) {
            echo '<script>alert("Bus time Added"); window.location="Time.php";</script>';
        }
    } else {
        $updateQuery = "UPDATE tbl_bustime SET bustime_time = '" . $bustime . "' WHERE bustime_id = '" . $hid . "'";
        if ($conn->query($updateQuery)) {
            echo '<script>alert("Bus time Updated"); window.location="Time.php";</script>';
        }
    }
}

if (isset($_GET["did"])) {
    $deleteQuery = "DELETE FROM tbl_bustime WHERE bustime_id = '" . $_GET["did"] . "'";
    if ($conn->query($deleteQuery)) {
        echo '<script>alert("Bus time Deleted"); window.location="Time.php";</script>';
    }
}

$eid = "";
$etime = "";
if (isset($_GET["eid"])) {
    $selectbustime = "SELECT * FROM tbl_bustime WHERE bustime_id = '" . $_GET["eid"] . "'";
    $bustimeRow = $conn->query($selectbustime);
    if ($bustimeData = $bustimeRow->fetch_assoc()) {
        $eid = $bustimeData["bustime_id"];
        $etime = $bustimeData["bustime_time"];
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Bus Time Management</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <style>
    /* Dark Blue & Orange Theme - Consistent with place.php */
    .time-container {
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
    
    .time-container h2 {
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
    
    .form-group {
        margin-bottom: 20px;
    }
    
    .form-group label {
        display: block;
        margin-bottom: 8px;
        font-weight: bold;
        color: var(--light-orange);
    }
    
    .form-group input[type="time"] {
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
    
    .form-group input[type="time"]:focus {
        border-color: var(--orange);
        outline: none;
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
    
    .table-container {
        background: linear-gradient(145deg, var(--medium-blue), var(--light-blue));
        border-radius: 12px;
        padding: 25px;
        box-shadow: var(--shadow);
        border-top: 4px solid var(--orange);
        overflow: hidden;
    }
    
    .time-container h3 {
        text-align: center;
        color: var(--orange);
        margin-bottom: 20px;
    }
    
    .time-table {
        width: 100%;
        border-collapse: collapse;
    }
    
    .time-table th {
        background-color: var(--orange);
        color: var(--dark-blue);
        padding: 15px;
        text-align: left;
        font-weight: bold;
    }
    
    .time-table td {
        padding: 15px;
        border-bottom: 1px solid rgba(255, 255, 255, 0.1);
    }
    
    .time-table tr:nth-child(even) {
        background-color: rgba(30, 58, 95, 0.5);
    }
    
    .time-table tr:hover {
        background-color: rgba(255, 123, 49, 0.1);
    }
    
    .action-links {
        display: flex;
        gap: 10px;
    }
    
    .action-link {
        padding: 6px 12px;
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
    }
    
    /* Responsive Design */
    @media screen and (max-width: 768px) {
        .form-container,
        .table-container {
            padding: 15px;
        }
        
        .time-table {
            display: block;
            overflow-x: auto;
        }
        
        .action-links {
            flex-direction: column;
            gap: 5px;
        }
    }
    
    @media screen and (max-width: 480px) {
        .btn {
            display: block;
            width: 100%;
            margin: 10px 0;
        }
        
        .time-table th, 
        .time-table td {
            padding: 10px;
        }
    }
    </style>
</head>
<body>
<div class="time-container">
    <h2>Bus Time Management</h2>

    <div class="form-container">
        <form method="post" action="">
            <input type="hidden" name="txt_hidden" value="<?php echo $eid; ?>" />
            
            <div class="form-group">
                <label for="txt_bustime">Bus Time:</label>
                <input type="time" id="txt_bustime" name="txt_bustime" value="<?php echo $etime; ?>" required />
            </div>
            
            <div class="button-container">
                <input type="submit" name="btn_submit" class="btn btn-submit" 
                       value="<?php echo ($eid == '') ? 'Add Bus Time' : 'Update Bus Time'; ?>" />
                <input type="reset" class="btn btn-reset" value="Cancel" />
            </div>
        </form>
    </div>

    <div class="table-container">
        <h3>Bus Time List</h3>
        
        <?php
        $SelQry = "SELECT * FROM tbl_bustime";
        $result = $conn->query($SelQry);
        
        if ($result->num_rows > 0) {
        ?>
        <table class="time-table">
            <thead>
                <tr>
                    <th>S.No</th>
                    <th>Bus Time (AM/PM)</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php
                $i = 0;
                while ($data = $result->fetch_assoc()) {
                    $i++;
                    $time12 = date("h:i A", strtotime($data['bustime_time']));  // Format as 12-hour with AM/PM
                    echo "<tr>
                            <td>{$i}</td>
                            <td>{$time12}</td>
                            <td>
                                <div class='action-links'>
                                    <a href='Time.php?eid={$data['bustime_id']}' class='action-link edit-link'>Edit</a>
                                    <a href='Time.php?did={$data['bustime_id']}' class='action-link delete-link' 
                                       onclick=\"return confirm('Are you sure you want to delete this bus time?')\">Delete</a>
                                </div>
                            </td>
                        </tr>";
                }
                ?>
            </tbody>
        </table>
        <?php } else { ?>
            <div class="empty-state">
                <h3>No Bus Times Found</h3>
                <p>There are currently no bus times in the system. Add one using the form above.</p>
            </div>
        <?php } ?>
    </div>
</div>
</body>
</html>