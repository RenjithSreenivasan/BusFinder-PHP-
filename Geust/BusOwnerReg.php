<?php include("../Assets/Connection/Connection.php"); ?>
<?php
if(isset($_POST["btn_submit"]))
{
    $name = $_POST["txt_name"];
    $email = $_POST["txt_email"];
    $contact = $_POST["txt_contact"];
    $aadhaar   = $_POST["txt_aadhaar"];
    $address = $_POST["txt_address"];
    $gender = $_POST["btn_gender"];
    $dob = $_POST["txt_dob"];
    $district = $_POST["sel_district"];
    $place = $_POST["sel_place"];
    $password = $_POST["txt_password"];
    $repassword = $_POST["txt_repassword"];
    $photo=$_FILES["img_photo"]["name"];
    $temp=$_FILES["img_photo"]["tmp_name"];
    move_uploaded_file($temp,'../Assets/File/User/'.$photo);
    if($password == $repassword)
    {
    $insertQuery = "insert into tbl_busowner(busowner_name, busowner_email, busowner_contact,busowner_aadhaar, busowner_address, busowner_gender, busowner_dob, place_id, busowner_photo, busowner_password) values('".$name."', '".$email."', '".$contact."','".$aadhaar."','".$address."', '".$gender."', '".$dob."', '".$place."', '".$photo."', '".$password."')";
    if($conn -> query($insertQuery))
    {
        
        ?>
         <script>
        alert("Registration Successful! Please wait for admin approval.");
        window.location="BusOwnerReg.php";
        </script>
        <?php
        
        
        }
    }
    else
    {
        ?>
        <script>
        alert("Passwords do not match!");
        </script>
        <?php
    }
}
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8" />
    <title>Bus Owner Registration</title>
    <style>
        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
        }
        
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: url('../Assets/Templates/main/images/BG.png') no-repeat center center fixed;
            background-size: cover;
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 100vh;
            padding: 20px;
            position: relative;
        }
        
        /* Overlay for better readability */
        body::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(255, 255, 255, 0.2);
            backdrop-filter: blur(5px);
            z-index: -1;
        }
        
        .registration-container {
            width: 100%;
            max-width: 800px;
            background: rgba(255, 255, 255, 0.9);
            border-radius: 16px;
            box-shadow: 0 8px 32px rgba(31, 97, 71, 0.3);
            padding: 30px;
            backdrop-filter: blur(10px);
            border: 1px solid rgba(255, 255, 255, 0.5);
        }
        
        .registration-header {
            text-align: center;
            margin-bottom: 30px;
            color: #27ae60;
            position: relative;
        }
        
        .registration-header h1 {
            font-size: 2.2em;
            margin-bottom: 10px;
            font-weight: 600;
        }
        
        .registration-header::after {
            content: '';
            display: block;
            width: 80px;
            height: 3px;
            background: #27ae60;
            margin: 10px auto;
            border-radius: 2px;
        }
        
        .form-grid {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 20px;
        }
        
        .form-group {
            margin-bottom: 15px;
        }
        
        .form-group label {
            display: block;
            margin-bottom: 8px;
            color: #2c3e50;
            font-weight: 500;
        }
        
        .form-group input,
        .form-group select,
        .form-group textarea {
            width: 100%;
            padding: 12px 15px;
            border: 1px solid #ddd;
            border-radius: 8px;
            background: rgba(255, 255, 255, 0.9);
            font-size: 1em;
            transition: all 0.3s ease;
        }
        
        .form-group input:focus,
        .form-group select:focus,
        .form-group textarea:focus {
            outline: none;
            border-color: #2ecc71;
            box-shadow: 0 0 0 3px rgba(46, 204, 113, 0.2);
        }
        
        .form-group textarea {
            resize: vertical;
            min-height: 100px;
        }
        
        .gender-group {
            display: flex;
            gap: 20px;
            align-items: center;
        }
        
        .gender-option {
            display: flex;
            align-items: center;
            gap: 5px;
        }
        
        .gender-option input {
            width: auto;
        }
        
        .full-width {
            grid-column: span 2;
        }
        
        .button-group {
            grid-column: span 2;
            display: flex;
            justify-content: center;
            gap: 20px;
            margin-top: 20px;
        }
        
        .btn {
            padding: 12px 30px;
            border: none;
            border-radius: 8px;
            font-size: 1.1em;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s ease;
        }
        
        .btn-submit {
            background: linear-gradient(135deg, #2ecc71, #27ae60);
            color: white;
            box-shadow: 0 4px 15px rgba(46, 204, 113, 0.4);
        }
        
        .btn-submit:hover {
            background: linear-gradient(135deg, #27ae60, #219653);
            transform: translateY(-2px);
            box-shadow: 0 6px 20px rgba(46, 204, 113, 0.5);
        }
        
        .btn-cancel {
            background: #e74c3c;
            color: white;
            box-shadow: 0 4px 15px rgba(231, 76, 60, 0.4);
        }
        
        .btn-cancel:hover {
            background: #c0392b;
            transform: translateY(-2px);
            box-shadow: 0 6px 20px rgba(231, 76, 60, 0.5);
        }
        
        /* Responsive adjustments */
        @media (max-width: 768px) {
            .form-grid {
                grid-template-columns: 1fr;
            }
            
            .full-width {
                grid-column: span 1;
            }
            
            .button-group {
                grid-column: span 1;
                flex-direction: column;
            }
        }
        
        .password-note {
            font-size: 0.85em;
            color: #7f8c8d;
            margin-top: 5px;
        }
        
        .file-input {
            padding: 8px;
        }
    </style>
</head>
<body>
    <div class="registration-container">
        <div class="registration-header">
            <h1>Bus Owner Registration</h1>
            <p>Please fill in all the details to create your account</p>
        </div>
        
        <form id="form1" name="form1" method="post" action="" enctype="multipart/form-data">
            <div class="form-grid">
                <div class="form-group">
                    <label for="txt_name">Full Name</label>
                    <input type="text" name="txt_name" id="txt_name" placeholder="Enter Your Name" required 
                           title="Name Allows Only Alphabets,Spaces and First Letter Must Be Capital Letter" 
                           pattern="^[A-Z]+[a-zA-Z ]*$"/>
                </div>
                
                <div class="form-group">
                    <label for="txt_email">Email Address</label>
                    <input type="email" name="txt_email" id="txt_email" placeholder="Enter Your Email" required />
                </div>
                
                <div class="form-group">
                    <label for="txt_contact">Contact Number</label>
                    <input type="text" name="txt_contact" id="txt_contact" placeholder="Enter Contact Number" required  
                           pattern="[7-9]{1}[0-9]{9}" 
                           title="Phone number with 7-9 and remaining 9 digits with 0-9"/>
                </div>
                
                <div class="form-group">
                    <label for="txt_aadhaar">Aadhaar Number</label>
                    <input type="text" name="txt_aadhaar" id="txt_aadhaar" placeholder="Enter Aadhaar Number" required 
                           pattern="[0-9]{12}"
                           title="Enter a valid 12-digit Aadhar number, digits only"/>
                </div>
                
                <div class="form-group full-width">
                    <label for="txt_address">Address</label>
                    <textarea name="txt_address" id="txt_address" placeholder="Enter Your Complete Address" required></textarea>
                </div>
                
                <div class="form-group">
                    <label>Gender</label>
                    <div class="gender-group">
                        <div class="gender-option">
                            <input type="radio" name="btn_gender" id="btn_male" value="Male" required />
                            <label for="btn_male">Male</label>
                        </div>
                        <div class="gender-option">
                            <input type="radio" name="btn_gender" id="btn_female" value="Female" />
                            <label for="btn_female">Female</label>
                        </div>
                    </div>
                </div>
                
                <div class="form-group">
                    <label for="txt_dob">Date of Birth</label>
                    <input type="date" name="txt_dob" id="txt_dob" required/>
                </div>
                
                <div class="form-group">
                    <label for="sel_district">District</label>
                    <select name="sel_district" id="sel_district" onChange="getPlace(this.value)" required>
                        <option value="">-- Select District --</option>
                        <?php 
                        $selectDistrict = "select * from tbl_district";
                        $data = $conn -> query($selectDistrict);
                        while($row = $data ->fetch_assoc())
                        {
                        ?>
                        <option value="<?php echo $row["district_id"] ?>"><?php echo $row["district_name"] ?></option>
                        <?php } ?>
                    </select>
                </div>
                
                <div class="form-group">
                    <label for="sel_place">Place</label>
                    <select name="sel_place" id="sel_place" required>
                        <option value="">-- Select Place --</option>
                    </select>
                </div>
                
                <div class="form-group">
                    <label for="img_photo">Photo</label>
                    <input type="file" name="img_photo" id="img_photo" class="file-input" required/>
                </div>
                
                <div class="form-group">
                    <label for="txt_password">Password</label>
                    <input type="password" name="txt_password" id="txt_password" placeholder="Enter Password" required 
                           pattern="(?=.*\d)(?=.*[a-z])(?=.*[A-Z]).{8,}" 
                           title="Must contain at least one number, one uppercase and lowercase letter, and at least 8 or more characters"/>
                    <p class="password-note">Must include uppercase, lowercase, number, and 8+ characters</p>
                </div>
                
                <div class="form-group">
                    <label for="txt_repassword">Confirm Password</label>
                    <input type="password" name="txt_repassword" id="txt_repassword" placeholder="Re-enter Password" required 
                           pattern="(?=.*\d)(?=.*[a-z])(?=.*[A-Z]).{8,}" 
                           title="Must contain at least one number, one uppercase and lowercase letter, and at least 8 or more characters"/>
                </div>
                
                <div class="button-group full-width">
                    <input type="submit" name="btn_submit" id="btn_submit" value="Register" class="btn btn-submit">
                    <input type="button" name="btn_cancel" id="btn_cancel" value="Back" class="btn btn-cancel" onclick="window.location.href='../index.php';">

                </div>
            </div>
        </form>
    </div>

    <script src="../Assets/JQ/jQuery.js"></script> 
    <script>
    function getPlace(did)
    {
        $.ajax({
          url:"../Assets/Ajaxpages/Ajaxplace.php?did="+did,
          success: function(html){
            $("#sel_place").html(html);
          }
        });
    }
    </script>
</body>
</html>