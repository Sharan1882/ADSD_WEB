<?php

include('action.php');
session_check();


    $ID="";
    $nic="";
    $name="";
    $add="";
    $phn="";
    $serv="";
    $type="";

if (isset($_POST['SS_select'])) {

    $ID=$_POST['SS_ID'];
    $nic=$_POST['SS_NIC'];
    $name=$_POST['SS_Name'];
    $add=$_POST['SS_Address'];
    $phn=$_POST['SS_Phoneno'];
    $serv=$_POST['SS_service'];
    $type=$_POST['SS_Type'];

    // alertmsg($serv,0);
}

?>
<!doctype html>
<html class="no-js" lang="zxx">
<head>
    <meta charset="utf-8">
    <meta http-equiv="x-ua-compatible" content="ie=edge">
    <title>DreamD (Pvt) Ltd. Manage User </title>
    <meta name="description" content="">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link rel="manifest" href="site.webmanifest">
    <link rel="shortcut icon" type="image/x-icon" href="assets/img/favicon.ico">

    <!-- CSS here -->
    <link rel="stylesheet" href="assets/css/bootstrap.min.css">
    <link rel="stylesheet" href="assets/css/owl.carousel.min.css">
    <link rel="stylesheet" href="assets/css/flaticon.css">
    <link rel="stylesheet" href="assets/css/slicknav.css">
    <link rel="stylesheet" href="assets/css/animate.min.css">
    <link rel="stylesheet" href="assets/css/magnific-popup.css">
    <link rel="stylesheet" href="assets/css/fontawesome-all.min.css">
    <link rel="stylesheet" href="assets/css/themify-icons.css">
    <link rel="stylesheet" href="assets/css/slick.css">
    <link rel="stylesheet" href="assets/css/nice-select.css">
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
<!-- Preloader Start -->
<div id="preloader-active">
    <div class="preloader d-flex align-items-center justify-content-center">
        <div class="preloader-inner position-relative">
            <div class="preloader-circle"></div>
            <div class="preloader-img pere-text">
                <img src="assets/img/logo/logo.png" alt="">
            </div>
        </div>
    </div>
</div>
<!-- Preloader Start -->
<header>
    <!-- Header Start -->
    <div class="header-area">
        <div class="main-header header-sticky">
            <div class="container">
                <div class="row align-items-center">
                    <!-- Logo -->
                    <div class="col-xl-2 col-lg-2">
                        <div class="logo">
                            <a href="index.html"><img src="assets/img/logo/logo.png" alt=""></a>
                        </div>
                    </div>
                    <div class="col-xl-10 col-lg-10 col-md-10">
                        <!-- Main-menu -->
                        <div class="main-menu f-right d-none d-lg-block">
                             <ul id="navigation">                                                          
                                        <?php
$url= $_SESSION['URole'];
if ($url=="Admin") {

?>
                                    <li><a href="admin.php"> home</a></li>
                                    <li><a href="">admin Manage</a>
                                            <ul class="submenu">
                                                <li><a href="ManageUser.php">User Manage</a> 
                                                <li><a href="customer.php">Customer Manage</a>
                                                <li><a href="service.php">Service Manage</a>
                                                <li><a href="resource.php">resource</a>
                                                <li><a href="Service_staff.php">Service Staff</a>
                                                <li><a href="Supplier.php">Supplier</a>
                                            </ul>
                                        </li>

                                        <li><a href="">project  Consultant</a>
                                            <ul class="submenu">
                                                <li><a href="customer.php">Customer Manage</a>
                                                <li><a href="Event_plane.php">Create Event plane</a>
                                                <li><a href="Event_plane_view.php">Event plane</a>

                                            </ul>
                                        </li>

                                        <li><a href="">Office manager</a>
                                            <ul class="submenu">
                                                <li><a href="Wedding_event.php">Wedding Event</a>
                                            </ul>
                                        </li>

                                         <li><a href="">Operation manager</a>
                                            <ul class="submenu">
                                                <li><a href="Wedding_operation.php">Wedding Operation</a>
                                            </ul>
                                        </li>
<?php

}
elseif ($url=="PJC") {
  ?>
                                      <li><a href="ProjectConsultant.php"> home</a></li>
                                        <li><a href="customer.php">Customer Manage</a>
                                        <li><a href="Event_plane.php">Create Event plane</a>
                                        <li><a href="Event_plane_view.php">Event plane</a>

<?php 
}
elseif ($url=="OFM") {
  ?>
                                      <li><a href="OfficeManager.php"> home</a></li>
                                        <li><a href="Wedding_event.php">Wedding Event</a>
                                        <li><a href="service.php">Service Manage</a>
                                        <li><a href="resource.php">resource</a>
                                        <li><a href="Service_staff.php">Service Staff</a>
                                        <li><a href="Supplier.php">Supplier</a>

<?php 
}
elseif ($url=="OPM") {
  ?>
                                      <li><a href="OperationManager.php"> home</a></li>
                                        <li><a href="Wedding_operation.php">Wedding Operation</a>
<?php
}

 ?> 

                                        <li><a href="logout.php">LOG OUT</a></li>
                                    </ul>
                        </div>
                    </div> 
                    <!-- Mobile Menu -->
                    <div class="col-12">
                        <div class="mobile_menu d-block d-lg-none"></div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- Header End -->
</header>
<main>
    <!--? slider Area Start-->
    <div class="slider-area2 ">
        <div class="single-slider slider-height2  hero-overly d-flex align-items-center">
            <div class="container">
                <div class="row">
                    <div class="col-xl-12">
                        <div class="hero-cap">
                            <h2>Manage Service Staff</h2>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- ================ contact section start ================= -->
    <section class="contact-section">
        <!-- <div class="slider-area2 "> -->
            <div class="container">
                
                <div class="row">
                    <div class="col-8">
                        <a href="Service_Staff.php" class="genric-btn danger-border small">Back</a>
                    </div>
                    <div class="col-8">
                        <h2 class="contact-title">Edit Service Staff</h2>
                    </div>
                    <div class="col-lg-8 ">
                        <form class="form-contact contact_form " action="Service_Staff_Edit.php" method="post" style="color:black;">

                            <div class="row">

                                <div class="col-lg-8">
                                    <div class="form-group">
                                        <input type="hidden" name="SS_ID" value="<?php echo $ID; ?>" >
                                        <input type="text" name="SS_ID" placeholder="Service Staff ID"
                                        onfocus="this.placeholder = ''" onblur="this.placeholder = 'Service Staff ID'" required value="<?php echo $ID; ?>" disabled
                                        class="single-input">
                                    </div>
                                </div>
                                <div class="col-lg-8">
                                    <div class="form-group">
                                        <input type="text" name="SS_NIC" placeholder="Service Staff NIC"
                                        onfocus="this.placeholder = ''" onblur="this.placeholder = 'Service Staff NIC'" required value="<?php echo $nic; ?>"
                                        class="single-input">
                                    </div>
                                </div>
                                 <div class="col-lg-8">
                                    <div class="form-group">
                                        <input type="text" name="SS_NAME" placeholder="Service Staff Name"
                                        onfocus="this.placeholder = ''" onblur="this.placeholder = 'Service Staff Name'" required value="<?php echo $name; ?>"
                                        class="single-input">
                                    </div>
                                </div>
                                <div class="col-lg-8">
                                    <div class="form-group">
                                        <textarea class="single-textarea"  name="SS_Address" placeholder="Address" onfocus="this.placeholder = ''" 
                                        onblur="this.placeholder = 'Address'"><?php echo $add; ?></textarea>
                                    </div>
                                </div>
                                                                <div class=" col-lg-8 "><br></div>
                                
                                <div class="col-lg-8">
                                    <div class="form-group">
                                        <input type="text" name="SS_PHN" placeholder="Service Staff Phone no"
                                        onfocus="this.placeholder = ''" onblur="this.placeholder = 'Service Staff Phone no'" value="<?php echo $phn; ?>"
                                        class="single-input">
                                    </div>
                                </div>

      
                                <div class=" col-lg-8 ">
                                    <!-- <div class="icon"><i class="fa fa-plane" aria-hidden="true"></i></div> -->
                                    <div class="form-select" id="default-select"">
                                        <select name="SS_service" class="nice-select" tabindex="0">
                                            <option value=" 1">Service</option>

<?php
 $sql="SELECT * FROM service";
 $dq=load($sql);
 foreach($dq as $d){
    echo "<option value='$d[0]'";
    if ($serv==$d[0]) { echo 'selected="selected"'; }
    echo ">$d[1]</option>";
 }
?>

                                        </select>
                                    </div>
                                </div>
                                
                                <div class=" col-lg-8 "><br></div>


                                <div class=" col-lg-8 ">
                                    <!-- <div class="icon"><i class="fa fa-plane" aria-hidden="true"></i></div> -->
                                    <div class="form-select" id="default-select"">
                                        <select name="SS_Type" class="nice-select" tabindex="0">
                                            <option value=" 1">Position</option>
                                            <option value="Internal" 
                                            <?php if ($type=="Internal") { echo 'selected="selected"'; } ?>
                                            >Internal</option>
                                            <option value="Hire"
                                            <?php if ($type=="Hire") { echo 'selected="selected"'; } ?>
                                            >Hire</option>
                                        </select>
                                    </div>
                                </div>
                            <div class="col-sm-12"><br><br></div>

                            <div class="col-sm-4 text-left">
                                <input type="submit"  name="Delete" class="genric-btn danger radius" value="Delete">
                            </div>

                            <div class="col-sm-4 text-right">
                                 <input type="submit"  name="Edit" class="genric-btn success circle text-right" value="Edit">
                            </div>

                            </div>



                            </div>

                            <!-- <div class="form-group mt-3">
                                <input type="submit" name="User_Edit" class="button button-contactForm boxed-btn" value="Update">
                            </div> -->

                        </form>
                    </div>
                </div>
            </div>
        <!-- </div> -->
    </section>
    <!-- ================ contact section end ================= -->
</main>
<footer>
    <!-- Footer Start-->
    <div class="footer-main" data-background="assets/img/gallery/section_bg4.png">
        <div class="footer-area footer-padding">
            <div class="container">
                <div class="row d-flex justify-content-between">
                    <div class="col-xl-2  col-lg-3 col-md-5 col-sm-6">
                        <div class="single-footer-caption mb-50">
                            <div class="single-footer-caption mb-30">
                                <!-- logo -->
                                <div class="footer-logo">
                                    <a href="index.html"><img src="assets/img/logo/logo2_footer.png" alt=""></a>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-xl-3  col-lg-3 col-lg-2 col-md-5 col-sm-6">
                        <div class="single-footer-caption mb-50">
                            <div class="footer-tittle">
                                <h4>WEDDING INFO</h4>
                                <ul>
                                    <li><a href="#">Why Hire a Planner?</a></li>
                                    <li><a href="#">How Can I Make An</a></li>
                                    <li><a href="#">Appointment?</a></li>
                                    <li><a href="#">How to Choose a Venue</a></li>
                                    <li><a href="#">Event Catalogue</a></li>
                                    <li><a href="#"> Accept</a></li>
                                </ul>
                            </div>
                        </div>
                    </div>
                    <div class="col-xl-2  col-lg-3 col-md-5 col-sm-6">
                        <div class="single-footer-caption mb-50">
                            <div class="footer-tittle">
                                <h4>ABOUT US</h4>
                                <ul>
                                    <li><a href="#">Bridesmaids</a></li>
                                    <li><a href="#">November 22, 2020</a></li>
                                    <li><a href="#">Groomsmen</a></li>
                                    <li><a href="#">Groomsmen</a></li>
                                    <li><a href="#">November 22, 2020</a></li>
                                    <li><a href="#">JEWELRY</a></li>
                                </ul>
                            </div>
                        </div>
                    </div>
                    <div class="col-xl-2  col-lg-3 col-md-5 col-sm-6">
                        <div class="single-footer-caption mb-50">
                            <div class="footer-tittle">
                                <h4>LOCATION</h4>
                                <ul>
                                    <li><a href="#">Coloelib.com</a></li>
                                    <li>+(123) 456 - 7890 - 456 35 W 46nd Street NY</li>
                                </ul>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <!-- footer-bottom area -->
        <div class="footer-bottom-area">
            <div class="container">
                <div class="footer-border">
                    <div class="row d-flex align-items-center">
                        <div class="col-xl-12 ">
                            <div class="footer-copy-right text-center">
                                <p><!-- Link back to Colorlib can't be removed. Template is licensed under CC BY 3.0. -->
  Copyright &copy;<script>document.write(new Date().getFullYear());</script> <i class="fa fa-heart" aria-hidden="true"></i> by <a href="" target="_blank">DreamD (Pvt.) Ltd</a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- Footer End-->
</footer>

    <!-- JS here -->

    <script src="./assets/js/vendor/modernizr-3.5.0.min.js"></script>
    <!-- Jquery, Popper, Bootstrap -->
    <script src="./assets/js/vendor/jquery-1.12.4.min.js"></script>
    <script src="./assets/js/popper.min.js"></script>
    <script src="./assets/js/bootstrap.min.js"></script>
    <!-- Jquery Mobile Menu -->
    <script src="./assets/js/jquery.slicknav.min.js"></script>

    <!-- Jquery Slick , Owl-Carousel Plugins -->
    <script src="./assets/js/owl.carousel.min.js"></script>
    <script src="./assets/js/slick.min.js"></script>
    
    <!-- One Page, Animated-HeadLin -->
    <script src="./assets/js/wow.min.js"></script>
    <script src="./assets/js/animated.headline.js"></script>
    
    <!-- Scrollup, nice-select, sticky -->
    <script src="./assets/js/jquery.scrollUp.min.js"></script>
    <script src="./assets/js/jquery.nice-select.min.js"></script>
    <script src="./assets/js/jquery.sticky.js"></script>
    <script src="./assets/js/jquery.magnific-popup.js"></script>

    <!-- contact js -->
    <script src="./assets/js/contact.js"></script>
    <script src="./assets/js/jquery.form.js"></script>
    <script src="./assets/js/jquery.validate.min.js"></script>
    <script src="./assets/js/mail-script.js"></script>
    <script src="./assets/js/jquery.ajaxchimp.min.js"></script>
    
    <!-- Jquery Plugins, main Jquery -->	
    <script src="./assets/js/plugins.js"></script>
    <script src="./assets/js/main.js"></script>
    
</body>
</html>


<?php 


if (isset($_POST['Edit'])) {

    $id=$_POST['SS_ID'];
    $nic=$_POST['SS_NIC'];
    $name=$_POST['SS_NAME'];
    $add=$_POST['SS_Address'];
    $phn=$_POST['SS_PHN'];
    $serv=$_POST['SS_service'];
    $type=$_POST['SS_Type'];

    $sql="UPDATE `service_staff` SET `nic`='$nic',`NAME`='$name',`address`='$add',`phoneno`='$phn',`Service`='$serv',`TYPE`='$type' WHERE `id`='$id'";
    
    $res=execute($sql);
    if ($res==1) {
        alertmsg("Update succesfull",0);
        header("Location:Service_Staff.php");
    }
    else{
        alertmsg($res,1);
    }
}

if (isset($_POST['Delete'])) {

    $ID=$_POST['SS_ID'];

    $sql="DELETE FROM `service_staff` WHERE `id`='$ID'";
    
    $res=execute($sql);
    if ($res==1) {
        alertmsg("Delete succesfull",0);
        headerC("Service_staff.php");
    }
    else{
        alertmsg($res,1);
    }
}

?>