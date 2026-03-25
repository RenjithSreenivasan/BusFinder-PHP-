<?php include("../Assets/Connection/Connection.php");
 include("Header.php");
 

 
  ?>




<?php
$busowner_id = $_SESSION["bid"];

if (isset($_POST["btn_submit"])) {
    $name     = $_POST["txt_name"];
    $number   = $_POST["txt_num"];
    $photo=$_FILES["img_photo"]["name"];
	  $temp=$_FILES["img_photo"]["tmp_name"];
	  move_uploaded_file($temp,'../Assets/File/User/'.$photo);

    $insertQuery = "INSERT INTO tbl_bus(bus_name, bus_number, bus_photo, busowner_id) 
                    VALUES('$name', '$number', '$photo', '$busowner_id')";

    if ($conn->query($insertQuery)) {
       ?>
         <script>
		    alert("Inserted");
		    window.location="AddBus.php";
		    </script>
        <?php
		
        
    } 
}
?>
<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Add BUS</title>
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
    }
    
    h1 {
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
        padding: 25px;
        background-color: white;
        border-radius: 10px;
        box-shadow: 0 5px 15px rgba(0, 0, 0, 0.08);
        transition: transform 0.3s ease;
    }
    
    .form-container:hover {
        transform: translateY(-5px);
    }
    
    /* Form table */
    table {
        width: 100%;
        border-collapse: collapse;
    }
    
    tr {
        border-bottom: 1px solid #e8f5e9;
        transition: background-color 0.3s;
    }
    
    tr:hover {
        background-color: #f1f8e9;
    }
    
    td {
        padding: 15px 10px;
    }
    
    td:first-child {
        width: 30%;
        font-weight: 600;
        color: #2e7d32;
    }
    
    /* Form elements */
    input[type="text"], 
    input[type="file"] {
        width: 100%;
        padding: 12px 15px;
        border: 1px solid #c8e6c9;
        border-radius: 5px;
        font-size: 16px;
        transition: all 0.3s;
        outline: none;
    }
    
    input[type="text"]:focus, 
    input[type="file"]:focus {
        border-color: #4caf50;
        box-shadow: 0 0 0 2px rgba(76, 175, 80, 0.2);
    }
    
    input[type="submit"] {
        background-color: #4caf50;
        color: white;
        border: none;
        padding: 12px 25px;
        border-radius: 5px;
        cursor: pointer;
        font-size: 16px;
        font-weight: 600;
        transition: all 0.3s;
        display: block;
        margin: 20px auto 0 auto;
        width: 200px;
    }
    
    input[type="submit"]:hover {
        background-color: #2e7d32;
        transform: scale(1.05);
    }
    
    /* Responsive design */
    @media (max-width: 768px) {
        .form-container {
            margin: 0 15px 30px 15px;
            padding: 20px;
        }
        
        table, tbody, tr {
            display: block;
            width: 100%;
        }
        
        tr {
            margin-bottom: 15px;
            display: flex;
            flex-direction: column;
            border-bottom: none;
            padding: 10px;
            border: 1px solid #e8f5e9;
            border-radius: 5px;
        }
        
        td {
            display: block;
            width: 100% !important;
            padding: 8px 5px;
        }
        
        td:first-child {
            padding-bottom: 5px;
            border-bottom: 1px dashed #c8e6c9;
            margin-bottom: 8px;
        }
        
        input[type="submit"] {
            width: 100%;
        }
    }
    
    /* Success message */
    .success-message {
        background-color: #e8f5e9;
        color: #2e7d32;
        padding: 15px;
        border-radius: 5px;
        margin-bottom: 20px;
        text-align: center;
        display: none;
    }
</style>
</head>

<body>
  <br>
  <br>
<h1>Add BUS</h1>

<div class="form-container">
    <form id="form1" name="form1" method="post" enctype="multipart/form-data" action="">
        <table>
            <tr>
                <td>Bus Name</td>
                <td>
                    <input type="text" name="txt_name" id="txt_name" placeholder="Enter Name" required 
                        title="Name Allows Only Alphabets,Spaces and First Letter Must Be Capital Letter" 
                        pattern="^[A-Z]+[a-zA-Z ]*$"/>
                </td>
            </tr>
            <tr>
                <td>Bus Number</td>
                <td>
                    <input type="text" name="txt_num" id="txt_num" placeholder="Enter number" required/>
                </td>
            </tr>
            <tr>
                <td>Photo</td>
                <td>
                    <input type="file" name="img_photo" id="img_photo" required/>
                </td>
            </tr>
        </table>
        <input type="submit" name="btn_submit" id="btn_submit" value="Submit" />
    </form>
</div>

<?php include("Footer.php"); ?>
</body>
</html>