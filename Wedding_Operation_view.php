<?php 
include('action.php');
session_check();
 
 $even_dat="";
 $even_plc="";


if (isset($_POST['evn_select'])) {
    $evid=$_POST['Evn_ID'];
    $_SESSION['Wedding_Event_view']=array("_event_ID"=>"$evid");
    evn_detil();
    headerC("#pg_header");
}

//==================== Load functions =========================== 


function evn_detil(){
    $evid=$_SESSION['Wedding_Event_view']['_event_ID'];
    if ($evid!="") {
        $ld=load("SELECT  `event_date`, `event_place` FROM `event_plane` WHERE `id`='$evid';");
        $GLOBALS['even_dat'] = $ld[0][0];
        $GLOBALS['even_plc'] = $ld[0][1];
    }
}


?>

<!doctype html>
<html class="no-js" lang="zxx">
<head>
    <meta charset="utf-8">
    <meta http-equiv="x-ua-compatible" content="ie=edge">
    <title>DreamD (Pvt) Ltd. Wedding Operations Shedules </title>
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
<header id="pg_header">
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
                            <nav>                              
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
                            </nav>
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
                            <h2>Wedding Operations Shedules</h2>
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

                    <div class="col-12" >
                        <?php 
    $evid=$_SESSION['Wedding_Event_view']['_event_ID'];
                        echo "<h1>Event ID : $evid</h1>";?>                    

                    </div>

                    

                    <div class="col-lg-8 ">
                       

<br><hr><br>

<!-- Customer Details  -->
                            <div class="row" id="pg_customer">
<?Php

$sqls="select `nic`,`Name`,  `phoneno`, `address` FROM `customer` WHERE `id`=(SELECT  `cus_id` FROM `event_plane` WHERE  `id`='$evid');";
// echo "$sqls";
$dq=load("$sqls");
$cs_nic=$dq[0][0];
$cs_name=$dq[0][1];
$cs_phone=$dq[0][2];
$cs_addres=$dq[0][3];



  
?>

                                <div class="col-8">
                                    <h2 class="contact-title">Customer Details</h2>
                                </div>

                                <div class="col-lg-8">
                                    <div class="form-group">
                                        <input type="text" name="CUS_NIC" placeholder="Customer NIC"
                                        onfocus="this.placeholder = ''" onblur="this.placeholder = 'Event_plane NIC'" disabled value="<?php echo $cs_nic; ?>"
                                        class="single-input">
                                    </div>
                                </div>
                                 <div class="col-lg-8">
                                    <div class="form-group">
                                        <input type="text" name="CUS_NAME" placeholder="Customer Name"
                                        onfocus="this.placeholder = ''" onblur="this.placeholder = 'Event_plane Name'" disabled value="<?php echo $cs_name; ?>" 
                                        class="single-input">
                                    </div>
                                </div>
                            
                                <div class="col-lg-8">
                                    <div class="form-group">
                                        <input type="text" name="CUS_PHN" placeholder="Customer Phoneno"
                                        onfocus="this.placeholder = ''" onblur="this.placeholder = 'Event_plane PhoneNo'" disabled value="<?php echo $cs_phone; ?>"
                                        class="single-input">
                                    </div>
                                </div>

                                <div class="col-lg-8">
                                    <div class="form-group">
                                        <textarea class="single-textarea"  name="CUS_Address" placeholder="Address" onfocus="this.placeholder = ''" disabled 
                                        onblur="this.placeholder = 'Address'"><?php echo "$cs_addres";?>
                                        </textarea>
                                    </div>
                                </div>
                            </div>

<br><hr><br>


<!-- Event Details -->
                    <form action="Wedding_operation_view.php" method="post">

                            <div class="row" id="pg_event_detail">

                                <div class="col-8">
                                    <h2 class="contact-title">Event Details</h2>
                                </div>

                                <div class="col-lg-8">
                                    <div class="form-group">
                                        <input type="text" name="Even_date" placeholder="Event date"
                                        onfocus="this.placeholder = ''" onblur="this.placeholder = 'Event date'"  
                                        class="single-input" value="<?php echo $even_dat; ?>" disabled>
                                    </div>
                                </div>

                                <div class="col-lg-8">
                                    <div class="form-group">
                                        <textarea class="single-textarea"  name="Even_Address" placeholder="Event Place" onfocus="this.placeholder = ''"
                                        onblur="this.placeholder = 'Event Place'" disabled><?php echo $even_plc; ?></textarea>
                                    </div>
                                </div>

                               
                            </div>
                    </form>
<br><hr><br>

<!-- operation manager start -->
                            <div class="row" id="pg_OPM_set">

                                <div class="col-8">
                                    <h2 class="contact-title">Operational Manager </h2>
                                </div>

<?php 
    $evid=$_SESSION['Wedding_Event_view']['_event_ID'];
    $ev_opm=loadPro("SELECT `Em_ID` FROM `wedding_event` WHERE `ev_id`='$evid';")[0][0];
?>                    

                            
                                <div class="col-lg-8">
                                    <div class="form-group">
                                        <input type="text" name="Even_date" placeholder="Event date"
                                        onfocus="this.placeholder = ''" onblur="this.placeholder = 'Event date'"  
                                        class="single-input" value="<?php echo $ev_opm; ?>" disabled>
                                    </div>
                                </div>
                                
                            
                            </div>

<!-- operation manager end -->  
<br><hr><br>


<!-- Event services -->
                            <div class="row" id="pg_service_set">

                                <div class="col-8">
                                    <h2 class="contact-title">Wedding Services</h2>
                                </div>

                            

<form action="Wedding_operation_view.php" method="post">

                    <div class="progress-table-wrap" style="overflow: hidden;">
                        <div class="progress-table">
                            <div class="table-head">
                                <div class="visit">Service </div>
                                <div class="visit">Staff id</div>
                                <div class="visit">Staff Name</div>
                                <div class="visit">Staff PhoneNo</div>
                                <div class="visit">Staff Type</div>
                            </div>

<?php

 $vals=load("SELECT  a.`Service`,a.`stf_id`,b.NAME,b.phoneno,b.TYPE FROM `event_service_staff` as a INNER JOIN service_staff as b on  a.stf_id=b.id WHERE a.ev_id='$evid'");

foreach ($vals as $value) {
     ?>
        <div class="table-row">
            <div class="visit"><?php echo $value[0]; ?></div>
            <div class="visit"><?php echo $value[1]; ?></div>
            <div class="visit"><?php echo $value[2]; ?></div>
            <div class="visit"><?php echo $value[3]; ?></div>
            <div class="visit"><?php echo $value[4]; ?></div>
            
       </div>
    <?php

}


?>

                        </div>
                    </div>

                                
                            
                            </div>

<!-- End Service -->  
<br><hr><br>

<!-- ============================Event resource============================================ -->
                            <div class="row" id="pg_resource_detail">

                                <div class="col-8">
                                    <h2 class="contact-title">Wedding Resources</h2>
                                </div>

                            
                    <div class="progress-table-wrap" style="width: 90%;overflow: hidden;">
                        <div class="progress-table">
                            <div class="table-head">
                                <div class="visit">Resource </div>
                                <div class="visit">Supplier </div>
                            </div>

<?php

// SELECT
//     a.`res_id` AS 'resource id',
//     b.NAME AS 'Resource Name',
//     d.COUNT,
//     d.place,
//     c.NAME AS 'supplier name',
//     c.phoneno
// FROM
//     `event_resource_supplier` AS a
// RIGHT JOIN resource AS b
// ON
//     a.res_id = b.id
// RIGHT JOIN supplier AS c
// ON
//     a.sub_id = c.id
// RIGHT JOIN event_plane_resource AS d
// ON
//     a.res_id = d.res_id;
    
$sql2="SELECT a.`res_id` as '1',b.NAME  as '2', a.`sub_id`  as '3',c.NAME  as '4' FROM `event_resource_supplier` as a INNER JOIN resource as b on a.res_id=b.id INNER JOIN supplier as c on a.sub_id=c.id WHERE a.ev_id='$evid';";
 $vals2=load("$sql2");

foreach ($vals2 as $value) {
     ?>
        <div class="table-row">
            <div class="visit"><?php echo $value[1]; ?></div>
            <div class="visit"><?php echo $value[3]; ?></div>            
       </div>
    <?php

}


?>

                        </div>
                    </div>

                                
                            
                            </div>
<br><hr><br>
                        <div class="switch-wrap d-flex justify-content-between text-right">
                                    <p> </p>
                                    <input type="submit" class="genric-btn primary radius" name="Get report" value="Generate Report">

                        </div>
                <div class="row">
                        <div class="col-sm-12"><br><br></div>
                        <div class="col-sm-4 text-left">
                            <a href="Wedding_operation.php" class="genric-btn danger radius">Back</a>
                        </div>
                    </div>
                        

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
