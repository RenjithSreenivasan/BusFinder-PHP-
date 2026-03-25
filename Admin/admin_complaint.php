<?php include("../Assets/Connection/Connection.php");
include("Header.php");
?>
<!DOCTYPE html>
<html>
<head>
    <meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
    <title>Complaints</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <style>
    /* Dark Blue & Orange Theme - Consistent with other pages */
    .complaints-container {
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
    
    .complaints-header {
        text-align: center;
        margin-bottom: 30px;
    }
    
    .complaints-header h2 {
        color: var(--orange);
        margin: 0;
        font-size: 28px;
        padding: 15px;
        background: linear-gradient(145deg, var(--medium-blue), var(--light-blue));
        border-radius: 12px;
        box-shadow: var(--shadow);
        border-top: 4px solid var(--orange);
    }
    
    .complaints-table {
        width: 100%;
        border-collapse: collapse;
        background: linear-gradient(145deg, var(--medium-blue), var(--light-blue));
        border-radius: 12px;
        overflow: hidden;
        box-shadow: var(--shadow);
    }
    
    .complaints-table th {
        background-color: var(--orange);
        color: var(--dark-blue);
        padding: 15px;
        text-align: left;
        font-weight: bold;
    }
    
    .complaints-table td {
        padding: 15px;
        border-bottom: 1px solid rgba(255, 255, 255, 0.1);
    }
    
    .complaints-table tr:nth-child(even) {
        background-color: rgba(30, 58, 95, 0.5);
    }
    
    .complaints-table tr:hover {
        background-color: rgba(255, 123, 49, 0.1);
    }
    
    .complaint-content {
        max-width: 300px;
        word-wrap: break-word;
    }
    
    /* Empty state */
    .empty-state {
        text-align: center;
        padding: 40px;
        background: linear-gradient(145deg, var(--medium-blue), var(--light-blue));
        border-radius: 12px;
        margin: 20px auto;
        color: var(--light-text);
        box-shadow: var(--shadow);
        border-top: 4px solid var(--orange);
    }
    
    /* Responsive Design */
    @media screen and (max-width: 768px) {
        .complaints-table {
            display: block;
            overflow-x: auto;
        }
        
        .complaints-table th, 
        .complaints-table td {
            padding: 10px;
            font-size: 14px;
        }
        
        .complaint-content {
            max-width: 200px;
        }
    }
    
    @media screen and (max-width: 480px) {
        .complaints-container {
            padding: 10px;
        }
        
        .complaints-table th, 
        .complaints-table td {
            padding: 8px;
            font-size: 12px;
        }
        
        .complaints-header h2 {
            font-size: 22px;
            padding: 10px;
        }
    }
    </style>
</head>
<body>
<div class="complaints-container">
    <div class="complaints-header">
        <h2>Complaints</h2>
    </div>

    <?php
    $SelQry = "SELECT * FROM tbl_complaint c INNER JOIN tbl_busowner s ON s.busowner_id = c.busowner_id ORDER BY c.complaint_id DESC";
    $result = $conn->query($SelQry);
    
    if ($result->num_rows > 0) {
    ?>
    <table class="complaints-table">
        <thead>
            <tr>
                <th>S.No</th>
                <th>Name</th>
                <th>Title</th>
                <th>Content</th>
            </tr>
        </thead>
        <tbody>
            <?php
            $i = 0;
            while($data = $result->fetch_assoc()) {
                $i++;
            ?>
            <tr>
                <td><?php echo $i; ?></td>
                <td><?php echo htmlspecialchars($data['busowner_name']); ?></td>
                <td><?php echo htmlspecialchars($data['complaint_title']); ?></td>
                <td class="complaint-content"><?php echo nl2br(htmlspecialchars($data['complaint_content'])); ?></td>
            </tr>
            <?php } ?>
        </tbody>
    </table>
    <?php } else { ?>
        <div class="empty-state">
            <h3>No Complaints Found</h3>
            <p>There are currently no complaints in the system.</p>
        </div>
    <?php } ?>
</div>
</body>
</html>