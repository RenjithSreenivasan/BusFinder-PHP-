<?php include("../Assets/Connection/Connection.php"); 
include("Header.php");
?>
<!DOCTYPE html>
<html>
<head>
    <title>Admin - Feedback List</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <style>
    /* Dark Blue & Orange Theme - Consistent with place.php */
    .feedback-container {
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
    
    .feedback-container h2 {
        text-align: center;
        color: var(--orange);
        margin-bottom: 30px;
        padding-top: 20px;
    }
    
    .cards-container {
        display: grid;
        grid-template-columns: repeat(auto-fill, minmax(350px, 1fr));
        gap: 25px;
        padding: 20px;
    }
    
    .feedback-card {
        background: linear-gradient(145deg, var(--medium-blue), var(--light-blue));
        border-radius: 12px;
        box-shadow: var(--shadow);
        overflow: hidden;
        transition: transform 0.3s ease, box-shadow 0.3s ease;
        border-top: 4px solid var(--orange);
        padding: 20px;
    }
    
    .feedback-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 10px 20px rgba(0, 0, 0, 0.4);
    }
    
    .feedback-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 15px;
        padding-bottom: 10px;
        border-bottom: 1px dashed rgba(255, 255, 255, 0.1);
    }
    
    .feedback-id {
        background-color: var(--orange);
        color: var(--dark-blue);
        padding: 5px 10px;
        border-radius: 15px;
        font-weight: bold;
        font-size: 14px;
    }
    
    .busowner-name {
        font-weight: bold;
        color: var(--light-orange);
        font-size: 18px;
    }
    
    .feedback-content {
        line-height: 1.6;
        margin-top: 15px;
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
    }
    
    @media screen and (max-width: 480px) {
        .feedback-card {
            padding: 15px;
        }
        
        .feedback-header {
            flex-direction: column;
            align-items: flex-start;
            gap: 10px;
        }
    }
    </style>
</head>
<body>
<div class="feedback-container">
    <h2>All Feedbacks</h2>

    <div class="cards-container">
        <?php
        $selectQuery = "SELECT * FROM tbl_feedback f INNER JOIN tbl_busowner b ON 
        f.busowner_id = b.busowner_id
         ORDER BY feedback_id ASC";
        $result = $conn->query($selectQuery);

        if ($result->num_rows > 0) {
            while ($row = $result->fetch_assoc()) {
                echo '<div class="feedback-card">';
                echo '<div class="feedback-header">';
                
                echo '<span class="busowner-name">' . htmlspecialchars($row['busowner_name']) . '</span>';
                echo '</div>';
                echo '<div class="feedback-content">' . nl2br(htmlspecialchars($row['feedback_content'])) . '</div>';
                echo '</div>';
            }
        } else {
            echo '<div class="empty-state">';
            echo '<h3>No Feedbacks Found</h3>';
            echo '<p>There are currently no feedbacks in the system.</p>';
            echo '</div>';
        }
        ?>
    </div>
</div>
</body>
</html>