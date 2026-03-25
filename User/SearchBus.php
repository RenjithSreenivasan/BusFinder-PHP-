<?php
include("../Assets/Connection/Connection.php");
include("Header.php");
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Bus Search</title>
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <style>
        :root {
            --primary-color: #2E8B57; /* Sea Green */
            --primary-light: #3CB371; /* Medium Sea Green */
            --primary-dark: #1D5C3A; /* Dark Green */
            --accent-color: #FFFFFF; /* White */
            --text-color: #333333;
            --light-gray: #f5f5f5;
            --border-radius: 8px;
            --box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
        }
        
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }
        
        body {
            background-color: #f9f9f9;
            color: var(--text-color);
            line-height: 1.6;
        }
        
        .container {
            width: 100%;
            max-width: 1200px;
            margin: 0 auto;
            padding: 0 20px;
        }
        
        header {
            background-color: var(--primary-color);
            color: var(--accent-color);
            padding: 1.5rem 0;
            box-shadow: var(--box-shadow);
        }
        
        .logo {
            font-size: 1.8rem;
            font-weight: bold;
            display: flex;
            align-items: center;
        }
        
        .logo-icon {
            margin-right: 10px;
            font-size: 2rem;
        }
        
        .search-section {
            background-color: var(--accent-color);
            padding: 2rem;
            margin: 2rem auto;
            border-radius: var(--border-radius);
            box-shadow: var(--box-shadow);
        }
        
        .search-title {
            color: var(--primary-dark);
            margin-bottom: 1.5rem;
            text-align: center;
        }
        
        .search-form {
            display: grid;
            grid-template-columns: 1fr;
            gap: 1.5rem;
        }
        
        .form-group {
            display: flex;
            flex-direction: column;
        }
        
        .form-group label {
            margin-bottom: 0.5rem;
            font-weight: 600;
            color: var(--primary-dark);
        }
        
        .form-group select {
            padding: 12px;
            border: 1px solid #ddd;
            border-radius: var(--border-radius);
            font-size: 1rem;
            background-color: var(--accent-color);
            transition: border-color 0.3s;
        }
        
        .form-group select:focus {
            border-color: var(--primary-color);
            outline: none;
        }
        
        .btn {
            background-color: var(--primary-color);
            color: var(--accent-color);
            border: none;
            padding: 12px 24px;
            border-radius: var(--border-radius);
            font-size: 1rem;
            font-weight: 600;
            cursor: pointer;
            transition: background-color 0.3s;
            text-align: center;
        }
        
        .btn:hover {
            background-color: var(--primary-dark);
        }
        
        .results-section {
            margin: 2rem auto;
        }
        
        .results-title {
            color: var(--primary-dark);
            margin-bottom: 1.5rem;
            text-align: center;
        }
        
        .no-results {
            text-align: center;
            padding: 2rem;
            background-color: var(--accent-color);
            border-radius: var(--border-radius);
            box-shadow: var(--box-shadow);
        }
        
        .bus-cards {
            display: grid;
            grid-template-columns: 1fr;
            gap: 1.5rem;
        }
        
        .bus-card {
            background-color: var(--accent-color);
            border-radius: var(--border-radius);
            overflow: hidden;
            box-shadow: var(--box-shadow);
            transition: transform 0.3s;
        }
        
        .bus-card:hover {
            transform: translateY(-5px);
        }
        
        .bus-image {
            width: 100%;
            height: 200px;
            object-fit: cover;
        }
        
        .bus-details {
            padding: 1.5rem;
        }
        
        .bus-name {
            color: var(--primary-dark);
            margin-bottom: 0.5rem;
            font-size: 1.4rem;
        }
        
        .bus-number {
            color: #666;
            margin-bottom: 1rem;
            font-size: 1rem;
        }
        
        .route-details {
            display: grid;
            grid-template-columns: 1fr;
            gap: 1rem;
            margin-bottom: 1.5rem;
        }
        
        .pickup-details, .drop-details {
            display: flex;
            flex-direction: column;
        }
        
        .detail-label {
            font-size: 0.8rem;
            color: #888;
            margin-bottom: 0.2rem;
        }
        
        .detail-value {
            font-weight: 600;
            color: var(--primary-color);
        }
        
        .time-details {
            display: flex;
            justify-content: space-between;
            border-top: 1px solid #eee;
            padding-top: 1rem;
        }
        
        .time {
            display: flex;
            flex-direction: column;
            align-items: center;
        }
        
        .time-label {
            font-size: 0.8rem;
            color: #888;
        }
        
        .time-value {
            font-weight: 600;
            color: var(--primary-dark);
        }
        
        footer {
            background-color: var(--primary-dark);
            color: var(--accent-color);
            text-align: center;
            padding: 2rem 0;
            margin-top: 3rem;
        }
        
        @media (min-width: 768px) {
            .search-form {
                grid-template-columns: 1fr 1fr;
            }
            
            .bus-cards {
                grid-template-columns: 1fr 1fr;
            }
            
            .route-details {
                grid-template-columns: 1fr 1fr;
            }
        }
        
        @media (min-width: 1024px) {
            .bus-cards {
                grid-template-columns: repeat(3, 1fr);
            }
        }
    </style>
</head>
<body>
    <header>
        <div class="container">
            <div class="logo">
                <span class="logo-icon"></span>
                <span>Bus Search</span>
                
            </div>
        </div>
    </header>

    <main class="container">
        <section class="search-section">
            <h2 class="search-title">Search Buses by Pickup Location</h2>
            
            <form method="GET" class="search-form">
                <div class="form-group">
                    <label for="pickup_district">Pickup District:</label>
                    <select name="pickup_district" id="pickup_district" required onchange="getPickupPlace(this.value)">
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
                    <label for="pickup_place">Pickup Place:</label>
                    <select name="pickup_place" id="pickup_place" required>
                        <option value="">-- Select Place --</option>
                    </select>
                </div>
                <div class="form-group">
                <label for="drop_district">Drop District:</label>
                <select name="drop_district" id="drop_district" required onchange="getDropPlace(this.value)">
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
                    <label for="drop_place">Drop Place:</label>
                    <select name="drop_place" id="drop_place" required>
                        <option value="">-- Select Place --</option>
                    </select>
                </div>

                
                <div class="form-group" style="grid-column: span 2;">
                    <button type="submit" name="search" class="btn">Search Buses</button>
                </div>
            </form>
        </section>

        <script>
        function getPickupPlace(did) {
            if (did === "") {
                $("#pickup_place").html('<option value="">-- Select Place --</option>');
            } else {
                $.ajax({
                    url: '../Assets/Ajaxpages/Ajaxplace.php',
                    type: 'GET',
                    data: { did: did },
                    success: function(html) {
                        $("#pickup_place").html(html);
                    }
                });
            }
        }
        function getDropPlace(did) {
            if (did === "") {
                $("#drop_place").html('<option value="">-- Select Place --</option>');
            } else {
                $.ajax({
                    url: '../Assets/Ajaxpages/Ajaxplace.php',
                    type: 'GET',
                    data: { did: did },
                    success: function(html) {
                        $("#drop_place").html(html);
                    }
                });
            }
        }

        </script>

     <?php
if (isset($_GET['search'])) {
    $pickup_district = (int)$_GET['pickup_district'];
    $pickup_place = (int)$_GET['pickup_place'];
    $drop_district = (int)$_GET['drop_district'];
    $drop_place = (int)$_GET['drop_place'];

    // Query to get buses that match the pickup place, pickup district, drop place, and drop district
    $query = "SELECT DISTINCT b.bus_id, b.bus_name, b.bus_number, b.bus_photo,
             pd.bustime_id AS pickup_bustime_id, pd.place_id AS pickup_place_id,
             pdd.district_id AS pickup_district_id,
             dd.bustime_id AS drop_bustime_id, dd.place_id AS drop_place_id,
             pdd2.district_id AS drop_district_id
      FROM tbl_bus b
      JOIN tbl_pickup pd ON b.bus_id = pd.bus_id
      JOIN tbl_place pdd ON pd.place_id = pdd.place_id
      JOIN tbl_drop dd ON b.bus_id = dd.bus_id
      JOIN tbl_place pdd2 ON dd.place_id = pdd2.place_id
      WHERE pdd.district_id = '$pickup_district' AND pd.place_id = '$pickup_place'
        AND pdd2.district_id = '$drop_district' AND dd.place_id = '$drop_place'";

    $result = $conn->query($query);

    echo '<section class="results-section">';
    
    if ($result->num_rows > 0) {
        echo "<h3 class='results-title'>Available Buses</h3>";
        echo "<div class='bus-cards'>";

        while ($row = $result->fetch_assoc()) {
            $bus_photo = $row['bus_photo'];

            // Get pickup district name, place name, and time
            $pickupDistrictName = $conn->query("SELECT district_name FROM tbl_district WHERE district_id = '{$row['pickup_district_id']}'")->fetch_assoc()['district_name'];
            $pickupPlaceName    = $conn->query("SELECT place_name FROM tbl_place WHERE place_id = '{$row['pickup_place_id']}'")->fetch_assoc()['place_name'];
            $pickupTime         = $conn->query("SELECT bustime_time FROM tbl_bustime WHERE bustime_id = '{$row['pickup_bustime_id']}'")->fetch_assoc()['bustime_time'];
            $pickupTimeFormatted = date("h:i A", strtotime($pickupTime));

            // Get drop district name, place name, and time
            $dropDistrictName = $conn->query("SELECT district_name FROM tbl_district WHERE district_id = '{$row['drop_district_id']}'")->fetch_assoc()['district_name'];
            $dropPlaceName    = $conn->query("SELECT place_name FROM tbl_place WHERE place_id = '{$row['drop_place_id']}'")->fetch_assoc()['place_name'];
            $dropTime         = $conn->query("SELECT bustime_time FROM tbl_bustime WHERE bustime_id = '{$row['drop_bustime_id']}'")->fetch_assoc()['bustime_time'];
            $dropTimeFormatted = date("h:i A", strtotime($dropTime));

            echo "<div class='bus-card'>";
            echo "  <img src='../Assets/File/User/{$bus_photo}' alt='{$row['bus_name']}' class='bus-image'>";
            echo "  <div class='bus-details'>";
            echo "      <h3 class='bus-name'>{$row['bus_name']}</h3>";
            echo "      <p class='bus-number'>{$row['bus_number']}</p>";
            echo "      <div class='route-details'>";
            echo "          <div class='pickup-details'>";
            echo "              <span class='detail-label'>From</span>";
            echo "              <span class='detail-value'>{$pickupPlaceName}, {$pickupDistrictName}</span>";
            echo "          </div>";
            echo "          <div class='drop-details'>";
            echo "              <span class='detail-label'>To</span>";
            echo "              <span class='detail-value'>{$dropPlaceName}, {$dropDistrictName}</span>";
            echo "          </div>";
            echo "      </div>";
            echo "      <div class='time-details'>";
            echo "          <div class='time'>";
            echo "              <span class='time-label'>Departure</span>";
            echo "              <span class='time-value'>{$pickupTimeFormatted}</span>";
            echo "          </div>";
            echo "          <div class='time'>";
            echo "              <span class='time-label'>Arrival</span>";
            echo "              <span class='time-value'>{$dropTimeFormatted}</span>";
            echo "          </div>";
            echo "      </div>";
            echo "  </div>";
            echo "</div>";
        }

        echo "</div>";
    } else {
        echo "<div class='no-results'>";
        echo "  <h3>No buses found</h3>";
        echo "  <p>We couldn't find any buses matching your search criteria. Please try different locations.</p>";
        echo "</div>";
    }
    
    echo '</section>';
}
?>

    </main>

    <footer>
        <div class="container">
            <p>&copy; 2023 GreenRide Bus Services. All rights reserved.</p>
        </div>
    </footer>
</body>
</html>