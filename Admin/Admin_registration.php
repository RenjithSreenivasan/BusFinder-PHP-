<?php
include("../Assets/Connection/Connection.php");
if (isset($_POST["btn_submit"]))
{
	$name=$_POST["txt_name"];
	$email=$_POST["txt_email"];
	$contact=$_POST["txt_condact"];
	$password=$_POST["txt_password"];
	$hid = $_POST["txt_hidden"];
	
	if($hid =="" )
	{
	$insertquery="insert into tbl_admin(admin_name,admin_email,admin_contact,admin_password) values('".$name."','".$email."','".$contact."','".$password."')";
	if($conn -> query($insertquery))
	{
		?>
        <script>
		alert("Inserted");
		window.location="Admin_registration.php";
		</script>
        <?php
	
	}
	}else
	{
		
		$updateQuery = "update tbl_admin set admin_name = '".$name."', admin_email = '".$email."', admin_contact='".$contact."', admin_password='".$password."' where admin_id = '".$hid."'";
		if($conn -> query($updateQuery))
	{
		?>
        <script>
		alert("Updated");
		window.location="Admin_registration.php";
		</script>
        <?php
	}
		
		
		}
	
	
}



?>
<?php
if(isset($_GET["did"]))
{
	
	$deleteQuery = "delete from  tbl_admin where admin_id = '".$_GET["did"]."'";
	
	if($conn -> query($deleteQuery))
	{
		?>
		<script>
		alert("Deleted");
		window.location="Admin_registration.php";
        </script>
		<?php
		}
	
	
	}

?>
<?php 
$eid="";
$ename="";
$eemail="";
$econtact="";
$epassword="";
if(isset($_GET["eid"]))
{
	
	$selectAdmin = "select * from tbl_admin where admin_id = '".$_GET["eid"]."'";
	$adminRow = $conn -> query($selectAdmin);
	if($adminData = $adminRow-> fetch_assoc())
	{
		$eid = $adminData["admin_id"];
		$ename = $adminData["admin_name"];
		$eemail = $adminData["admin_email"];
		$econtact = $adminData["admin_contact"];
		$epassword = $adminData["admin_password"];
		
		
		}
	
	
	}


?>



<body>
<h1 align="center">Admin Registration</h1>
<form id="form1" name="form1" method="post" >

  <table width="200" border="1" align="center">
    <tr>
      <td>Name</td>
      <td><label for="txt_name"></label>
      <input type="hidden" name="txt_hidden" id="txt_hidden"  value="<?php echo $eid ?>"/>
      <input type="text" name="txt_name" id="txt_name" placeholder="Enter Name" value="<?php echo $ename ?>" required="required" title="Name Allows Only Alphabets,Spaces and First Letter Must Be Capital Letter" pattern="^[A-Z]+[a-zA-Z ]*$"/>
      </td>
    </tr>
    <tr>
      <td>Email</td>
      <td><label for="txt_email"></label>
      <input type="email" name="txt_email" id="txt_email" placeholder="Enter Email" required="required" value="<?php echo $eemail?>"/></td>
    </tr>
    <tr>
      <td>Contact</td>
      <td><label for="txt_condact"></label>
      <input type="text" name="txt_condact" id="txt_condact"  placeholder="Enter Condact Number" value="<?php echo $econtact?>" required="required" pattern="[7-9]{1}[0-9]{9}" 
                title="Phone number with 7-9 and remaing 9 digit with 0-9"/></td>
    </tr>
    <tr>
      <td>Password</td>
      <td><label for="txt_password"></label>
      <input type="password" name="txt_password" id="txt_password" placeholder="Enter Password" value="<?php echo $epassword?>" required="required" pattern="(?=.*\d)(?=.*[a-z])(?=.*[A-Z]).{8,}" title="Must contain at least one number and one uppercase and lowercase letter, and at least 8 or more characters" required name="txt_pass"/></td>
    </tr>
    <tr>
      <td colspan="2"><div align="center">
        <input type="submit" name="btn_submit" id="btn_submit" value="Submit" />
        <input type="reset" name="btn_cancel" id="btn_cancel" value="Cancel" />
      </div>
     
      </td>
    </tr>
    
  </table>
   <br /> <br />
    <table width="200" border="1" align="center">
    <tr>
      <td>SINO</td>
      <td>Name</td>
      <td>Email</td>
      <td>Contact</td>
    
      <td>Password</td>
        <td>Action</td>
      
    </tr>
    
  <?php
  $SelQry="select * from tbl_admin";
	$result= $conn->query($SelQry);
	$i=0;
	while($data = $result->fetch_assoc())
	{
		$i++;
  
  ?> 
    
    
    <tr>
      <td><?php echo $i?></td>
      <td><?php echo  $data['admin_name']?></td>
      <td><?php echo  $data['admin_email']?></td>
      <td><?php echo  $data['admin_contact']?></td>
    
      <td><?php echo  $data['admin_password']?></td>
        <td>
        	<a href="Admin_registration.php?eid=<?php echo  $data['admin_id']?>">Edit</a>
        	<a href="Admin_registration.php?did=<?php echo  $data['admin_id']?>">Delete</a>
        </td>
    </tr>
     <?php
	}
	?>
  </table>
</form>
 