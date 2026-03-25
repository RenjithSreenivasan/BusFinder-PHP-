<?php
session_start();
include('../Assets/Connection/Connection.php');
?>
<!DOCTYPE html>
<html lang="en">
   <head>
      <!-- basic -->
      <meta charset="utf-8">
      <meta http-equiv="X-UA-Compatible" content="IE=edge">
      <!-- mobile metas -->
      <meta name="viewport" content="width=device-width, initial-scale=1">
      <meta name="viewport" content="initial-scale=1, maximum-scale=1">
      <!-- site metas -->
      <title>Pluto - Responsive Bootstrap Admin Panel Templates</title>
      <meta name="keywords" content="">
      <meta name="description" content="">
      <meta name="author" content="">
      <!-- site icon -->
      <link rel="icon" href="../Assets/Templates/Admin/images/fevicon.png" type="../Assets/Templates/Admin/images/png" />
      <!-- bootstrap css -->
      <link rel="stylesheet" href="../Assets/Templates/Admin/css/bootstrap.min.css" />
      <!-- site css -->
      <link rel="stylesheet" href="../Assets/Templates/Admin/style.css" />
      <!-- responsive css -->
      <link rel="stylesheet" href="../Assets/Templates/Admin/css/responsive.css" />
      <!-- color css -->
      <link rel="stylesheet" href="../Assets/Templates/Admin/css/colors.css" />
      <!-- select bootstrap -->
      <link rel="stylesheet" href="../Assets/Templates/Admin/css/bootstrap-select.css" />
      <!-- scrollbar css -->
      <link rel="stylesheet" href="../Assets/Templates/Admin/css/perfect-scrollbar.css" />
      <!-- custom css -->
      <link rel="stylesheet" href="../Assets/Templates/Admin/css/custom.css" />
      <!--[if lt IE 9]>
      <script src="https://oss.maxcdn.com/libs/html5shiv/3.7.0/html5shiv.js"></script>
      <script src="https://oss.maxcdn.com/libs/respond.../Assets/Templates/Admin/js/1.4.2/respond.min.js"></script>
      <![endif]-->
   </head>
   <body class="dashboard dashboard_1">
      <div class="full_container">
         <div class="inner_container">
            <!-- Sidebar  -->
            <nav id="sidebar">
               <div class="sidebar_blog_1">
                  <div class="sidebar-header">
                     <div class="logo_section">
                        <a href="index.html"><img class="logo_icon img-responsive" src="../Assets/Templates/Admin/images/logo/logo_icon.png" alt="#" /></a>
                     </div>
                  </div>
                  <div class="sidebar_user_info">
                     <div class="icon_setting"></div>
                     <?php
                     $selectquery = "select * from   tbl_admin where admin_id = '".$_SESSION['aid']."'";
                        $result= $conn->query($selectquery);
                        
                        while($data = $result->fetch_assoc())
                        {
                     ?>
                     <div class="user_profle_side">
                        <div class="user_img"><img class="img-responsive" src="../Assets/Templates/Admin/images/layout_img/img.jpg" alt="#" /></div>
                        <div class="user_info">
                           <h6><?php echo  $data['admin_name']?></h6>
                           <p><span class="online_animation"></span> Online</p>
                        </div>
                     </div>
                  </div>
               </div>
              
               <div class="sidebar_blog_2">
                  <h4>General</h4>
                  <ul class="list-unstyled components">
                     
                     <li><a href="Homepage.php"><span>Dashboard</span></a></li>
                     <li><a href="BusownerVerify.php"><span>Bus Owner</span></a></li>
                     <li><a href="District.php"> <span>District</span></a></li>
                     <li><a href="Place.php"><span>Place</span></a></li>
                     <li><a href="admin_complaint.php"><span>Complaints</span></a></li>
                     <li><a href="Feedbacks.php"><span>Feedback</span></a></li>
                     <li><a href="Time.php"> <span>Time</span></a></li>
                     <li><a href="Myprofile.php"> <span>My Profile</span></a></li>
                      <li><a href="../Logout.php"> <span>Logout</span></a></li>
                  </ul>
               </div>
            </nav>
            <!-- end sidebar -->
            <!-- right content -->
            <div id="content">
               <!-- topbar -->
               <div class="topbar">
                  <nav class="navbar navbar-expand-lg navbar-light">
                     <div class="full">
                        <button type="button" id="sidebarCollapse" class="sidebar_toggle"><i class="fa fa-bars"></i></button>
                        <div class="logo_section">
                           <a href="index.html"><img class="img-responsive" src="../Assets/Templates/Admin/images/logo/logo2.png" alt="#" /></a>
                        </div>
                        <div class="right_topbar">
                           <div class="icon_info">
                              
                              <ul class="user_profile_dd">
                                 <li>
                                    <a class="dropdown-toggle" data-toggle="dropdown"><img class="img-responsive rounded-circle" src="../Assets/Templates/Admin/images/layout_img/img.jpg" alt="#" /><span class="name_user"><?php echo  $data['admin_name']?></span></a>
                                    <div class="dropdown-menu">
                                       <!-- <a class="dropdown-item" href="profile.html">My Profile</a> -->
                                       
                                       <a class="dropdown-item" href="../logout.php"><span>Log Out</span> <i class="fa fa-sign-out"></i></a>
                                    </div>
                                 </li>
                              </ul>
                           </div>
                        </div>
                     </div>
                  </nav>
               </div>
<?php }?>               <!-- end topbar -->