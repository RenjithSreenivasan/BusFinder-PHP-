<?php
include("../Assets/Connection/Connection.php");
include("Header.php");

// Assume busowner_id is stored in session when the bus owner logs in
$busowner_id = $_SESSION['bid'];  // Ensure 'bid' is set in session

if (isset($_POST['btn_submit'])) {
    $feedback = $_POST['txt_feedback'];

    $insertQuery = "INSERT INTO tbl_feedback (feedback_content, busowner_id) 
                    VALUES ('$feedback', '$busowner_id')";

    if ($conn->query($insertQuery)) {
        echo "<script>alert('Feedback submitted successfully.'); window.location='feedback.php';</script>";
    } else {
        echo "<script>alert('Failed to submit feedback.');</script>";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Submit Feedback</title>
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
        
        textarea {
            width: 100%;
            padding: 15px;
            border: 1px solid #c8e6c9;
            border-radius: 5px;
            font-size: 16px;
            transition: all 0.3s;
            outline: none;
            min-height: 180px;
            resize: vertical;
        }
        
        textarea:focus {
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
        
        /* Feedback character count */
        .char-count {
            text-align: right;
            font-size: 14px;
            color: #666;
            margin-top: 5px;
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
    <h2>Feedback Box</h2>

    <div class="form-container">
        <form method="post">
            <div class="form-group">
                <label for="txt_feedback">Feedback Content:</label>
                <textarea name="txt_feedback" id="txt_feedback" required 
                    placeholder="Please share your valuable feedback with us..."></textarea>
                <div class="char-count"><span id="char-counter">0</span> characters</div>
            </div>

            <button type="submit" name="btn_submit">Submit Feedback</button>
        </form>
    </div>

    <script>
        // Character counter for feedback textarea
        const textarea = document.getElementById('txt_feedback');
        const counter = document.getElementById('char-counter');
        
        textarea.addEventListener('input', function() {
            counter.textContent = this.value.length;
        });
    </script>
<?php include("Footer.php"); ?>
</body>
</html>