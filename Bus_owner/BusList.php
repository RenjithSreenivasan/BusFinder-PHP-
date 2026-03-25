<?php

include("../Assets/Connection/Connection.php");
include("Header.php");

// Assuming the logged-in bus owner ID is stored in session
$owner_id = $_SESSION['bid'];
?>

<!DOCTYPE html>
<html>
<head>
    <title>My Buses</title>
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
        
        /* Bus cards container */
        .bus-cards {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(300px, 1fr));
            gap: 25px;
            margin: 30px 0;
        }
        
        /* Individual bus card */
        .bus-card {
            background-color: white;
            border-radius: 10px;
            overflow: hidden;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.08);
            transition: all 0.3s ease;
        }
        
        .bus-card:hover {
            transform: translateY(-8px);
            box-shadow: 0 12px 20px rgba(0, 0, 0, 0.15);
        }
        
        .bus-image {
            height: 180px;
            overflow: hidden;
        }
        
        .bus-image img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            transition: transform 0.5s ease;
        }
        
        .bus-card:hover .bus-image img {
            transform: scale(1.05);
        }
        
        .bus-details {
            padding: 20px;
        }
        
        .bus-name {
            font-size: 1.4rem;
            color: #2e7d32;
            margin-bottom: 8px;
            font-weight: 600;
        }
        
        .bus-number {
            color: #666;
            margin-bottom: 15px;
            font-size: 1.1rem;
        }
        
        .bus-actions {
            display: flex;
            flex-direction: column;
            gap: 12px;
            margin-top: 20px;
        }
        
        .action-btn {
            display: block;
            text-align: center;
            padding: 10px 15px;
            border-radius: 5px;
            text-decoration: none;
            font-weight: 500;
            transition: all 0.3s;
        }
        
        .action-primary {
            background-color: #4caf50;
            color: white;
        }
        
        .action-primary:hover {
            background-color: #2e7d32;
        }
        
        .action-secondary {
            background-color: #e8f5e9;
            color: #2e7d32;
            border: 1px solid #c8e6c9;
        }
        
        .action-secondary:hover {
            background-color: #c8e6c9;
        }
        
        .no-buses {
            text-align: center;
            padding: 40px;
            background-color: white;
            border-radius: 10px;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.08);
            grid-column: 1 / -1;
        }
        
        .no-buses p {
            font-size: 1.2rem;
            color: #666;
            margin-bottom: 20px;
        }
        
        .add-bus-link {
            display: inline-block;
            padding: 12px 25px;
            background-color: #4caf50;
            color: white;
            text-decoration: none;
            border-radius: 5px;
            font-weight: 600;
            transition: all 0.3s;
        }
        
        .add-bus-link:hover {
            background-color: #2e7d32;
            transform: scale(1.05);
        }
        
        /* Responsive adjustments */
        @media (max-width: 768px) {
            .bus-cards {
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
            
            .bus-details {
                padding: 15px;
            }
            
            .bus-name {
                font-size: 1.2rem;
            }
        }
    </style>
</head>
<body>
<br>
<br><br>

    <div class="bus-cards">
        <?php
        $query = "SELECT * FROM tbl_bus WHERE busowner_id = '$owner_id'";
        $result = $conn->query($query);

        if ($result->num_rows > 0) {
            $i = 0;
            while ($bus = $result->fetch_assoc()) {
                $i++;
                ?>
                <div class="bus-card">
                    <div class="bus-image">
                        <img src="../Assets/File/User/<?php echo $bus['bus_photo'] ?>" alt="<?php echo $bus['bus_name'] ?>" />
                    </div>
                    <div class="bus-details">
                        <h3 class="bus-name"><?php echo $bus['bus_name'] ?></h3>
                        <p class="bus-number"><?php echo $bus['bus_number'] ?></p>
                        
                        <div class="bus-actions">
                            <a href="Addtrip.php?tid=<?php echo $bus["bus_id"] ?>" class="action-btn action-primary">Add Pickup</a>
                            <a href="AddDestination.php?tid=<?php echo $bus["bus_id"] ?>" class="action-btn action-secondary">Add Drop</a>
                            <a href="ViewTrip.php?tid=<?php echo $bus["bus_id"] ?>" class="action-btn action-secondary">View Trip</a>
                        </div>
                    </div>
                </div>
                <?php
            }
        } else {
            echo '
            <div class="no-buses">
                <p>No buses found. Add your first bus to get started!</p>
                <a href="AddBus.php" class="add-bus-link">Add New Bus</a>
            </div>';
        }
        ?>
    </div>

<?php include("Footer.php"); ?>
</body>
</html>