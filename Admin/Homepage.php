<?php include("Header.php"); ?>        
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Bus Management Dashboard</title>
    <style>
        /* Dark Blue & Orange Theme */
        .bus-dashboard-container {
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
        
        .dashboard-title {
            text-align: center;
            margin-bottom: 30px;
            color: var(--orange);
            padding-top: 20px;
        }
        
        .bus-cards-container {
            display: flex;
            flex-wrap: wrap;
            justify-content: center;
            gap: 25px;
            padding: 20px;
        }
        
        .bus-card {
            background: linear-gradient(145deg, var(--medium-blue), var(--light-blue));
            border-radius: 12px;
            box-shadow: var(--shadow);
            width: 300px;
            overflow: hidden;
            transition: transform 0.3s ease, box-shadow 0.3s ease;
            border-top: 4px solid var(--orange);
        }
        
        .bus-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 20px rgba(0, 0, 0, 0.4);
        }
        
        .bus-image {
            width: 100%;
            height: 180px;
            object-fit: cover;
            border-bottom: 2px solid var(--orange);
        }
        
        .bus-info {
            padding: 20px;
        }
        
        .bus-name {
            font-size: 1.4rem;
            margin: 0 0 10px 0;
            color: var(--orange);
            font-weight: 600;
        }
        
        .bus-number {
            background-color: var(--orange);
            color: var(--dark-blue);
            padding: 5px 12px;
            border-radius: 20px;
            font-weight: bold;
            display: inline-block;
            margin-bottom: 15px;
            font-size: 0.9rem;
        }
        
        .no-buses {
            text-align: center;
            padding: 40px;
            background-color: var(--medium-blue);
            border-radius: 12px;
            margin: 20px auto;
            max-width: 600px;
            color: var(--light-text);
        }
        
        /* Ensure compatibility with existing header */
        .bus-dashboard-container h1, 
        .bus-dashboard-container h2, 
        .bus-dashboard-container h3 {
            margin-top: 0;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }
    </style>
</head>
<body>
    <div class="bus-dashboard-container">
        <h1 class="dashboard-title">Bus Management Dashboard</h1>
        
        <div class="bus-cards-container">
            <?php
            $query = "SELECT * FROM tbl_bus b INNER JOIN tbl_busowner bo ON b.busowner_id = bo.busowner_id";
            $result = $conn->query($query);
            
            if ($result && $result->num_rows > 0) {
                while ($bus = $result->fetch_assoc()) {
            ?>
                <div class="bus-card">
                    <img src="../Assets/File/User/<?php echo $bus['bus_photo'] ?>" 
                         alt="<?php echo $bus['bus_name'] ?>" 
                         class="bus-image" onerror="this.src='https://via.placeholder.com/300x180/152642/ff7b31?text=Bus+Image'">
                    <div class="bus-info">
                        <h3 class="bus-name"><?php echo $bus['bus_name'] ?></h3>
                        <span class="bus-number"><?php echo $bus['bus_number'] ?></span>
                        <span class="bus-number"><?php echo $bus['busowner_name'] ?></span>
                    </div>
                </div>
            <?php 
                }
            } else {
            ?>
                <div class="no-buses">
                    <h2>No Buses Available</h2>
                    <p>There are currently no buses in the system.</p>
                </div>
            <?php } ?>
        </div>
    </div>
</body>
</html>

<?php include("Footer.php"); ?>