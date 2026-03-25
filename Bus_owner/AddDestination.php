<?php
include("../Assets/Connection/Connection.php");
include("Header.php");

// Get the bus ID from URL
$bus_id = isset($_GET['tid']) ? (int)$_GET['tid'] : 0;

// Handle form submission
if (isset($_POST['btn_addtrip'])) {
    $district_id = (int)$_POST['sel_district'];
    $place_id = (int)$_POST['sel_place'];
    $bustime_id = (int)$_POST['sel_bustime'];

    // Insert into tbl_pickup
    $insertQuery = "INSERT INTO tbl_drop (bus_id, place_id, bustime_id) VALUES ('$bus_id', '$place_id', '$bustime_id')";
    if ($conn->query($insertQuery)) {
        echo "<script>alert('Trip added successfully'); window.location='BusList.php';</script>";
    } else {
        echo "<script>alert('Error adding trip');</script>";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Add Destination</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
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
        
        h2 {
            text-align: center;
            margin: 25px 0;
            color: #2e7d32;
            font-size: 2.2rem;
            text-shadow: 1px 1px 2px rgba(0,0,0,0.1);
        }
        
        /* Form container */
        .form-container {
            max-width: 600px;
            margin: 0 auto 40px auto;
            padding: 30px;
            background-color: white;
            border-radius: 10px;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.08);
            transition: transform 0.3s ease;
        }
        
        .form-container:hover {
            transform: translateY(-5px);
        }
        
        /* Form elements */
        .form-group {
            margin-bottom: 25px;
        }
        
        label {
            display: block;
            margin-bottom: 8px;
            font-weight: 600;
            color: #2e7d32;
        }
        
        select {
            width: 100%;
            padding: 12px 15px;
            border: 1px solid #c8e6c9;
            border-radius: 5px;
            font-size: 16px;
            transition: all 0.3s;
            outline: none;
            background-color: #fff;
            appearance: none;
            background-image: url("data:image/svg+xml;charset=UTF-8,%3csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 24 24' fill='none' stroke='%234caf50' stroke-width='2' stroke-linecap='round' stroke-linejoin='round'%3e%3cpolyline points='6 9 12 15 18 9'%3e%3c/polyline%3e%3c/svg%3e");
            background-repeat: no-repeat;
            background-position: right 10px center;
            background-size: 16px;
        }
        
        select:focus {
            border-color: #4caf50;
            box-shadow: 0 0 0 2px rgba(76, 175, 80, 0.2);
        }
        
        button {
            background-color: #4caf50;
            color: white;
            border: none;
            padding: 14px 25px;
            border-radius: 5px;
            cursor: pointer;
            font-size: 16px;
            font-weight: 600;
            transition: all 0.3s;
            display: block;
            margin: 30px auto 0 auto;
            width: 100%;
        }
        
        button:hover {
            background-color: #2e7d32;
            transform: scale(1.02);
        }
        
        /* Responsive design */
        @media (max-width: 768px) {
            .form-container {
                margin: 0 15px 30px 15px;
                padding: 20px;
            }
            
            h2 {
                font-size: 1.8rem;
            }
        }
        
        @media (max-width: 480px) {
            body {
                padding: 15px;
            }
            
            .form-container {
                padding: 15px;
            }
        }
    </style>
</head>
<body>
    <br><br>

    <h2>Add Destination</h2>

    <div class="form-container">
        <form method="post">
            <div class="form-group">
                <label for="sel_district">District:</label>
                <select name="sel_district" id="sel_district" required onchange="getPlace(this.value)">
                    <option value="">-- Select District --</option>
                    <?php
                    $districtQuery = "SELECT * FROM tbl_district";
                    $districts = $conn->query($districtQuery);
                    while ($district = $districts->fetch_assoc()) {
                        echo "<option value='{$district['district_id']}'>{$district['district_name']}</option>";
                    }
                    ?>
                </select>
            </div>

            <div class="form-group">
                <label for="sel_place">Place:</label>
                <select name="sel_place" id="sel_place" required>
                    <option value="">--- Select Place ---</option>
                </select>
            </div>

            <div class="form-group">
                <label for="sel_bustime">Time:</label>
                <select name="sel_bustime" id="sel_bustime" required>
                    <option value="">-- Select Time --</option>
                    <?php
                    $timeQuery = "SELECT * FROM tbl_bustime";
                    $times = $conn->query($timeQuery);
                    while ($time = $times->fetch_assoc()) {
                        echo "<option value='{$time['bustime_id']}'>{$time['bustime_time']}</option>";
                    }
                    ?>
                </select>
            </div>

            <button type="submit" name="btn_addtrip">Add Destination</button>
        </form>
    </div>

    <script>
    function getPlace(did) {
        $.ajax({
            url: '../Assets/Ajaxpages/Ajaxplace.php',
            type: 'GET',
            data: { did: did },
            success: function(html) {
                $("#sel_place").html(html);
            }
        });
    }
    </script>
<?php include("Footer.php"); ?>
</body>
</html>