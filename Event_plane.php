<?php 
include('action.php');
session_check();

$__services=array();
 $dqs=load("SELECT * FROM service");
 foreach($dqs as $d){
    // array_push($__services,"$d[0]"=>array("$d[1]",$d[2]));
    $__services["$d[0]"] =array("$d[1]",$d[2]);

 }

 $__resource=array();
 $dqs=load("SELECT * FROM resource");
 foreach($dqs as $d){
    // array_push($__resource,"$d[0]"=>array("$d[1]",$d[2]));
    $__resource["$d[0]"] =array("$d[1]",$d[2]);
 }


if (isset($_POST['cus_Search']) || isset($_POST['service_add'])|| isset($_POST['resource_add'])|| isset($_POST['even_det_add']) || isset($_POST['_ADD'])) {
    // alertmsg($_SESSION['Project_plane']['_cust_ID'],0);

$pg=$_SESSION['Project_plane']['LP'];
headerC("#$pg");
}
else{
    // alertmsg("work",0);
$_SESSION['Project_plane']=array("_cust_ID"=>"","_event"=>array("Address"=>"","date"=>""),"_service"=>array(),"_resource"=>array(),"_cost"=>array("resource"=>0,"Service"=>0),"LP"=>"pg_header");

}
?>

<!doctype html>
<html class="no-js" lang="zxx">
<head>
    <meta charset="utf-8">
    <meta http-equiv="x-ua-compatible" content="ie=edge">
    <title>DreamD (Pvt) Ltd. Event plane </title>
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
                            <h2>Event plane</h2>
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
                        <div class="row">
                        <div class="col-4 text-left">
                            <form action="Event_plane.php" method="post">
                                <div class="form-group">
                                    <div class="input-group mb-3">
                                        <input type="text" name="cus_Sear" class="form-control" placeholder="Search Customer NIC" onfocus="this.placeholder = ''" onblur="this.placeholder = 'Search Customer NIC'">
                                        <button class="genric-btn danger medium" type="submit" name="cus_Search"><i class="ti-search"></i></button>
                                    </div>
                                </div>
                            </form>
                            </div>

                            <div class="col-8 text-right">
                                    <a href="Customer_Add.php" class="genric-btn primary circle">Add Customer</a>
                            </div>

                            
                        </div>
                    </div>

                    

                    <div class="col-lg-8 ">
                        <form class="form-contact contact_form " action="Event_plane.php" method="post" style="color:black;">

<br><hr><br>

<!-- Customer Details  -->
                            <div class="row" id="pg_customer">
<?Php

if (isset($_POST['cus_Search'])) {

$csid=$_POST['cus_Sear'];
$cid=load("select `id` FROM `customer` WHERE `id`='$csid' or `nic`='$csid';");
if (count($cid)>0) {
    $_SESSION['Project_plane']['_cust_ID']=$cid[0][0];
}
}
    
    $cs_nic="";
    $cs_name="";
    $cs_phone="";
    $cs_addres="";
    if ($_SESSION['Project_plane']['_cust_ID']!="") {

        $cs=$_SESSION['Project_plane']['_cust_ID'];
        $dq=load("select `nic`,`Name`,  `phoneno`, `address` FROM `customer` WHERE `id`='$cs';");
        $cs_nic=$dq[0][0];
        $cs_name=$dq[0][1];
        $cs_phone=$dq[0][2];
        $cs_addres=$dq[0][3];

        headerC("#pg_customer");


    }   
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


<?Php

    if (isset($_POST['even_det_add'])) {
         
       $_SESSION['Project_plane']['_event']["Address"]=$_POST['Even_Address'];
       $_SESSION['Project_plane']['_event']["date"]=$_POST['Even_date'];
        headerC("#pg_event_detail");
    } 

    $even_dat=$_SESSION['Project_plane']['_event']["date"];
    $even_plc=$_SESSION['Project_plane']['_event']["Address"];
?>

                    <form action="Event_plane.php" method="post">

                            <div class="row" id="pg_event_detail">

                                <div class="col-8">
                                    <h2 class="contact-title">Event Details</h2>
                                </div>

                                <div class="col-lg-8">
                                    <div class="form-group">
                                        <input type="date" name="Even_date" placeholder="Event date"
                                        onfocus="this.placeholder = ''" onblur="this.placeholder = 'Event date'"  
                                        class="single-input" value="<?php echo $even_dat; ?>" >
                                    </div>
                                </div>

                                <div class="col-lg-8">
                                    <div class="form-group">
                                        <textarea class="single-textarea"  name="Even_Address" placeholder="Event Place" onfocus="this.placeholder = ''"
                                        onblur="this.placeholder = 'Event Place'"><?php echo $even_plc; ?></textarea>
                                    </div>
                                </div>

                               
                            </div>

                            <div class="row">
                            <div class="col-sm-4 text-left">
                                <input type="submit"  name="even_det_add" class="genric-btn danger radius" value="ADD">
                            </div>
                        </div>
                    </form>
<br><hr><br>
<!-- Event services -->
                            <div class="row" id="pg_service_detail">

                                <div class="col-8">
                                    <h2 class="contact-title">Service Details</h2>
                                </div>

                                <div class="col-8">
                                <form action="Event_plane.php" method="post">
                                    <div class="form-group">
                                        <div class="input-group mb-3">

                                            <select name="SS_service" class="form-control" tabindex="0">
                                            <option value=" 1">Service</option>

<?php
foreach ($__services as $key => $value) {
    echo "<option value='$key'>$value[0]</option>";
}
?>

                                        </select>

                                            <button class="genric-btn danger medium" type="submit" name="service_add"><i class="ti-plus"></i></button>
                                        </div>

                                        <div class="input-group mb-3">
                                        <input type="number" name="ser_coun" placeholder="count" value="1" 
                                        onfocus="this.placeholder = ''" onblur="this.placeholder = 'count'" required class="single-input">
                                        </div>

                                    </div>
                                </form>
                                </div>
<?php


if (isset($_POST['service_add'])) {
   // alertmsg("work 2",0);
    $ser=$_POST['SS_service'];
    $sercon=$_POST['ser_coun'];
    // $arr=$_SESSION['Project_plane']['_service'];
    // array_push($arr, $ser);
    // $_SESSION['Project_plane']['_service']=$arr;
    $_SESSION['Project_plane']['_service']["$ser"]=$sercon;


    headerC("#pg_service_detail");
}


?>

<form action="Event_plane.php" method="post">

                    <div class="progress-table-wrap" style="overflow: hidden;">
                        <div class="progress-table">
                            <div class="table-head">
                                <div class="serial">ID</div>
                                <div class="percentage">Service</div>
                                <div class="visit">Cost</div>
                                <div class="visit">Count</div>
                                <div class="visit">Net Count</div>
                            </div>

<?php
$vals=$_SESSION['Project_plane']['_service'];
if (count($vals)>0) {
$s_c=0;
foreach ($vals as $key => $value) {
    // echo("$__services["1"][1] == $value");

    ?>
            <div class="table-row">
            <div class="serial"><?php echo "$key"; ?></div>
            <div class="percentage"><?php echo $__services["$key"][0]; ?></div>
            <div class="visit"><?php echo $__services["$key"][1]; ?></div>
            <div class="visit"><?php echo "$value"; ?></div>
            <div class="visit"><?php echo $__services["$key"][1]*$value; ?></div>
            </div>
    <?php
    $s_c+=$__services["$key"][1]*$value;
}

$_SESSION['Project_plane']['_cost']["Service"]=$s_c;

}


?>

                        </div>
                    </div>

                                
                            
                            </div>
<br><hr><br>
<!-- Event resource -->
                            <div class="row" id="pg_resource_detail">

                                <div class="col-8">
                                    <h2 class="contact-title">resource Details</h2>
                                </div>

                                <div class="col-8">
                                <form action="Event_plane.php" method="post">
                                    <div class="form-group">
                                        <div class="input-group mb-3">

                                            <select name="SS_resource" class="form-control" tabindex="0">
                                            <option value=" 1">resource</option>

<?php
foreach ($__resource as $key => $value) {
    echo "<option value='$key'>$value[0]</option>";
}
?>

                                        </select>

                                            <button class="genric-btn danger medium" type="submit" name="resource_add"><i class="ti-plus"></i></button>
                                        </div>

                                        <div class="input-group mb-3">
                                        <input type="number" name="res_coun" placeholder="count" value="1" 
                                        onfocus="this.placeholder = ''" onblur="this.placeholder = 'count'" required class="single-input">
                                        </div>

                                        <div class="input-group mb-3">
                                        <select name="SS_res_plc" class="form-control" tabindex="0">
                                        <option value="Company">Company</option>
                                        <option value="Home">Home</option>
                                        </select>
                                        </div>


                                    </div>
                                </form>

<?php


if (isset($_POST['resource_add'])) {
   // alertmsg("work 2",0);
    $res=$_POST['SS_resource'];
    $rescon=$_POST['res_coun'];
    $resplc=$_POST['SS_res_plc'];

    $_SESSION['Project_plane']['_resource']["$res"]=array("$rescon","$resplc");

    headerC("#pg_resource_detail");

}


?>

                                </div>
                 <form action="Event_plane.php" method="post">
                    <div class="progress-table-wrap" style="overflow: hidden;">
                        <div class="progress-table">
                            <div class="table-head">
                                <div class="serial">ID</div>
                                <div class="percentage">resource</div>
                                <div class="visit">Cost</div>
                                <div class="visit">Count</div>
                                <div class="visit">Net Count</div>
                                <div class="visit">place</div>
                            </div>

<?php
$vals=$_SESSION['Project_plane']['_resource'];
if (count($vals)>0) {
$s_c=0;
foreach ($vals as $key => $value) {
    // echo("$__services["1"][1] == $value");

    ?>
            <div class="table-row">
            <div class="serial"><?php echo "$key"; ?></div>
            <div class="percentage"><?php echo $__resource["$key"][0]; ?></div>
            <div class="visit"><?php echo $__resource["$key"][1]; ?></div>
            <div class="visit"><?php echo "$value[0]"; ?></div>
            <div class="visit"><?php 
            if ($value[1]=="Company") {
                echo $__resource["$key"][1]*$value[0]; 
            }
            else{
                echo "0";
            }
            ?></div>
            <div class="visit"><?php echo $value[1]; ?></div>

            </div>
    <?php
    if ($value[1]=="Company") {
        $s_c+=$__resource["$key"][1]*$value[0];
    }
}

$_SESSION['Project_plane']['_cost']["resource"]=$s_c;

}


?>

                        </div>
                    </div>

                                
                            
                            </div>
<br><hr><br>
<!-- Event resource -->

<!-- cutomert ok -->
                         <div class="row" id="pg_Final">
                            <div class="col-8">
                                    <h3 >Total cost</h3>
<?php
$cst=$_SESSION['Project_plane']['_cost'];
$ttot=$cst["resource"]+$cst["Service"];
echo "<h1>$ttot</h1>";
?>
                                    <!-- <h1>712398</h1> -->
                            </div>
                        </div>
 <!-- cutomert ok -->

<hr>
                        <div class="switch-wrap d-flex justify-content-between">
                                    <!-- <p>Customer status</p>
                                    <div class="confirm-switch">
                                        <input type="checkbox" id="confirm-switch" checked>
                                        <label for="confirm-switch"></label>
                                    </div> -->
                                    <input type="submit" class="genric-btn warning radius" name="Get report" value="Generate Report">

                                </div>

                        <div class="row">
                            <div class="col-sm-12"><br><br></div>

                            <div class="col-sm-4 text-left">
                                <input type="submit"  name="_Clear" class="genric-btn danger radius" value="Clear">
                            </div>

                            <div class="col-sm-6 text-right">
                                 <input type="submit"  name="_ADD" class="genric-btn success large circle text-right" value="ADD">
                            </div>
                        </div>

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

if (isset($_POST['_ADD'])) {

    $cusid=$_SESSION['Project_plane']['_cust_ID'];
    $emid=$_SESSION["UID"];
    $cst=$_SESSION['Project_plane']['_cost'];
    $ttot=$cst["resource"]+$cst["Service"];
    $evaddr=$_SESSION['Project_plane']['_event']["Address"];
    $evdat=$_SESSION['Project_plane']['_event']["date"];
    $service_=$_SESSION['Project_plane']['_service'];
    $resource_=$_SESSION['Project_plane']['_resource'];

if ($cusid=="" or $evaddr=="" or count($service_)<0 or count($resource_)<0) {
    // alertmsg("$cusid or ".count($service_)." or ".count($resource_),1);
    alertmsg("Fill all field",1);
}
else{

    $sql="INSERT INTO `event_plane`(`cus_id`, `Em_ID`, `Tcost`, `event_date`, `event_place`, `status`) VALUES ('$cusid','$emid','$ttot','$evdat','$evaddr','ok');";
    $res=execute($sql);

    if ($res==1) {
        $evn_id=load("SELECT max(id) FROM `event_plane`")[0][0];
        foreach ($service_ as $key => $value) {
            $sql="INSERT INTO `event_plane_service`( `ev_id`, `ser_id`, `COUNT`) VALUES ('$evn_id','$key','$value');";
            $ress=execute($sql);
        }

        foreach ($resource_ as $key => $value) {
            $sql="INSERT INTO `event_plane_resource`( `ev_id`, `res_id`, `COUNT`, `place`) VALUES ('$evn_id','$key','$value[0]','$value[1]');";
            $ress=execute($sql);
        }
    }


    alertmsg("Save Done!",0);
    clearall();
    headerC("Event_plane_view.php");

}

}

if (isset($_POST['_Clear'])) {
    alertmsg("Clear",0);
    clearall();
}


function clearall(){
    $_SESSION['Project_plane']=array("_cust_ID"=>"","_event"=>array("Address"=>"","date"=>""),"_service"=>array(),"_resource"=>array(),"_cost"=>array("resource"=>0,"Service"=>0),"LP"=>"pg_header");
}

?>