<?php
include("../Assets/Connection/Connection.php");
include("Header.php");
// Get bus_id from URL
$bus_id = isset($_GET['tid']) ? (int)$_GET['tid'] : 0;
?>

<!DOCTYPE html>
<html>
<head>
    <title>View Trips</title>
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
        
        h2 {
            text-align: center;
            margin: 25px 0;
            color: #2e7d32;
            font-size: 2.2rem;
            text-shadow: 1px 1px 2px rgba(0,0,0,0.1);
        }
        
        /* Trip cards container */
        .trip-cards {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(350px, 1fr));
            gap: 25px;
            margin: 30px 0;
        }
        
        /* Individual trip card */
        .trip-card {
            background-color: white;
            border-radius: 10px;
            overflow: hidden;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.08);
            transition: all 0.3s ease;
        }
        
        .trip-card:hover {
            transform: translateY(-8px);
            box-shadow: 0 12px 20px rgba(0, 0, 0, 0.15);
        }
        
        .card-header {
            background-color: #4caf50;
            color: white;
            padding: 15px 20px;
            font-weight: 600;
            font-size: 1.2rem;
        }
        
        .card-body {
            padding: 20px;
        }
        
        .trip-detail {
            display: flex;
            justify-content: space-between;
            margin-bottom: 15px;
            padding-bottom: 15px;
            border-bottom: 1px solid #e8f5e9;
        }
        
        .trip-detail:last-child {
            margin-bottom: 0;
            padding-bottom: 0;
            border-bottom: none;
        }
        
        .detail-label {
            font-weight: 600;
            color: #2e7d32;
            flex: 1;
        }
        
        .detail-value {
            flex: 2;
            text-align: right;
        }
        
        .no-trips {
            text-align: center;
            padding: 40px;
            background-color: white;
            border-radius: 10px;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.08);
            grid-column: 1 / -1;
        }
        
        .no-trips p {
            font-size: 1.2rem;
            color: #666;
        }
        
        /* Responsive adjustments */
        @media (max-width: 768px) {
            .trip-cards {
                grid-template-columns: 1fr;
            }
            
            h2 {
                font-size: 1.8rem;
            }
        }
        
        @media (max-width: 480px) {
            body {
                padding: 15px;
            }
            
            .card-body {
                padding: 15px;
            }
            
            .trip-detail {
                flex-direction: column;
            }
            
            .detail-value {
                text-align: left;
                margin-top: 5px;
            }
        }
    </style>
</head>
<body>
<br><br>
    <h2>Pickup & Drop Details</h2>

    <div class="trip-cards">
        <?php
        $pickupQuery = "SELECT p.place_id AS pickup_place_id, p.district_id AS pickup_district_id, t.bustime_time AS pickup_time
                        FROM tbl_pickup pu
                        JOIN tbl_place p ON pu.place_id = p.place_id
                        JOIN tbl_district d ON p.district_id = d.district_id
                        JOIN tbl_bustime t ON pu.bustime_id = t.bustime_id
                        WHERE pu.bus_id = '$bus_id'";

        $dropQuery = "SELECT p.place_id AS drop_place_id, p.district_id AS drop_district_id, t.bustime_time AS drop_time
                      FROM tbl_drop dr
                      JOIN tbl_place p ON dr.place_id = p.place_id
                      JOIN tbl_district d ON p.district_id = d.district_id
                      JOIN tbl_bustime t ON dr.bustime_id = t.bustime_id
                      WHERE dr.bus_id = '$bus_id'";

        $pickupResult = $conn->query($pickupQuery);
        $dropResult   = $conn->query($dropQuery);

        $i = 0;
        $hasData = false;
        
        // Store results in arrays to handle different counts
        $pickups = [];
        $drops = [];
        
        while ($pickup = $pickupResult->fetch_assoc()) {
            $pickups[] = $pickup;
        }
        
        while ($drop = $dropResult->fetch_assoc()) {
            $drops[] = $drop;
        }
        
        // Determine the maximum count
        $maxCount = max(count($pickups), count($drops));
        
        for ($i = 0; $i < $maxCount; $i++) {
            $hasData = true;
            $pickup = isset($pickups[$i]) ? $pickups[$i] : null;
            $drop = isset($drops[$i]) ? $drops[$i] : null;
            
            if ($pickup) {
                $pickupDistrict = $conn->query("SELECT district_name FROM tbl_district WHERE district_id = '{$pickup['pickup_district_id']}'")->fetch_assoc()['district_name'];
                $pickupPlace    = $conn->query("SELECT place_name FROM tbl_place WHERE place_id = '{$pickup['pickup_place_id']}'")->fetch_assoc()['place_name'];
                $pickupTimeFormatted = date("h:i A", strtotime($pickup['pickup_time']));
            } else {
                $pickupDistrict = "N/A";
                $pickupPlace = "N/A";
                $pickupTimeFormatted = "N/A";
            }
            
            if ($drop) {
                $dropDistrict = $conn->query("SELECT district_name FROM tbl_district WHERE district_id = '{$drop['drop_district_id']}'")->fetch_assoc()['district_name'];
                $dropPlace    = $conn->query("SELECT place_name FROM tbl_place WHERE place_id = '{$drop['drop_place_id']}'")->fetch_assoc()['place_name'];
                $dropTimeFormatted   = date("h:i A", strtotime($drop['drop_time']));
            } else {
                $dropDistrict = "N/A";
                $dropPlace = "N/A";
                $dropTimeFormatted = "N/A";
            }
            ?>
            <div class="trip-card">
                <div class="card-header">Trip #<?php echo $i + 1; ?></div>
                <div class="card-body">
                    <div class="trip-detail">
                        <span class="detail-label">Pickup District:</span>
                        <span class="detail-value"><?php echo $pickupDistrict; ?></span>
                    </div>
                    <div class="trip-detail">
                        <span class="detail-label">Pickup Place:</span>
                        <span class="detail-value"><?php echo $pickupPlace; ?></span>
                    </div>
                    <div class="trip-detail">
                        <span class="detail-label">Pickup Time:</span>
                        <span class="detail-value"><?php echo $pickupTimeFormatted; ?></span>
                    </div>
                    <div class="trip-detail">
                        <span class="detail-label">Drop District:</span>
                        <span class="detail-value"><?php echo $dropDistrict; ?></span>
                    </div>
                    <div class="trip-detail">
                        <span class="detail-label">Drop Place:</span>
                        <span class="detail-value"><?php echo $dropPlace; ?></span>
                    </div>
                    <div class="trip-detail">
                        <span class="detail-label">Drop Time:</span>
                        <span class="detail-value"><?php echo $dropTimeFormatted; ?></span>
                    </div>
                </div>
            </div>
            <?php
        }

        if (!$hasData) {
            echo '
            <div class="no-trips">
                <p>No trip data found.</p>
            </div>';
        }
        ?>
    </div>
<?php include("Footer.php"); ?>
</body>
</html>