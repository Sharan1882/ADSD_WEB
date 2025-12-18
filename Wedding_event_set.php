<?php 
include('action.php');
session_check();
 
 $even_dat="";
 $even_plc="";


if (isset($_POST['evn_select'])) {
    $evid=$_POST['Evn_ID'];
    $_SESSION['Wedding_Event']=array("_event_ID"=>"$evid","OMP"=>"","_service"=>array(),"_resource"=>array());
    datasLoad();
    evn_detil();
    headerC("#pg_header");
}

else if (isset($_POST['service_add']) || isset($_POST['service_serc'])|| isset($_POST['resource_serc']) || isset($_POST['supplier_add'])|| isset($_POST['res_rm'])|| isset($_POST['serstf_rm'])|| isset($_POST['_Clear']) || isset($_POST['_ADD'])|| isset($_POST['OM_add'])) {
    evn_detil();
    headerC("#pg_header");
}
else{
    $_SESSION['Wedding_Event']=array("_event_ID"=>"2","OMP"=>"","_service"=>array(),"_resource"=>array());
    datasLoad();
    evn_detil();
}

//==================== Load functions =========================== 

function datasLoad(){
    $evid=$_SESSION['Wedding_Event']['_event_ID'];
    if ($evid!="") {

        $dqs=load("SELECT a.id,a.ser_id, s.NAME,a.COUNT  FROM `event_plane_service` as a INNER JOIN `service` as s on a.ser_id=s.id WHERE a.ev_id='$evid';");
         foreach($dqs as $d){
            for ($i=1; $i < $d[3]+1; $i++) { 
                $_SESSION['Wedding_Event']['_service']["$d[2]$i"] =array($d[1],"","");
            }
         }

         $dqs=load("SELECT  a.`id`, a.`res_id`,r.NAME, a.`place` FROM `event_plane_resource` as a INNER JOIN resource as r on a.res_id = r.id where a.ev_id='$evid';");
         foreach($dqs as $d){
            if ($d[3]=="Company") {
                $_SESSION['Wedding_Event']['_resource'][$d[1]]=array($d[2],"","");
            }
         }

    }    
}

function evn_detil(){
    $evid=$_SESSION['Wedding_Event']['_event_ID'];
    if ($evid!="") {
        $ld=load("SELECT  `event_date`, `event_place` FROM `event_plane` WHERE `id`='$evid';");
        // $even_dat=$ld[0][0];
        // $even_plc=$ld[0][1];
        $GLOBALS['even_dat'] = $ld[0][0];
        $GLOBALS['even_plc'] = $ld[0][1];
    }
}

if (isset($_POST['_Clear'])) {
    alertmsg("Clear",0);
    clearall();
    datasLoad();
}

//==================== action functions =========================== 


if (isset($_POST['service_add'])) {
    $wds=$_POST['wd_service'];
    if ($wds!="") {
        $wdsst=explode('##',$_POST['wd_ser_stf']);
        $_SESSION['Wedding_Event']['_service']["$wds"][1]=$wdsst[0];
        $_SESSION['Wedding_Event']['_service']["$wds"][2]=$wdsst[1];
    }
    headerC("#pg_service_set");
}

if (isset($_POST['serstf_rm'])) {
    $wdres=$_POST['stfsid'];
    $_SESSION['Wedding_Event']['_service']["$wdres"][1]="";
    $_SESSION['Wedding_Event']['_service']["$wdres"][2]="";
    headerC("#pg_service_set");
}

if (isset($_POST['supplier_add'])) {
    $wdres=$_POST['wd_resource'];
    if ($wdres!="") {
        $wdsupnam=explode('##',$_POST['wd_suppliers']);
        $_SESSION['Wedding_Event']['_resource']["$wdres"][1]=$wdsupnam[0];
        $_SESSION['Wedding_Event']['_resource']["$wdres"][2]=$wdsupnam[1];
    }
        headerC("#pg_resource_detail");
}

if (isset($_POST['res_rm'])) {
    $wdres=$_POST['resid'];
    $_SESSION['Wedding_Event']['_resource']["$wdres"][1]="";
    $_SESSION['Wedding_Event']['_resource']["$wdres"][2]="";
    headerC("#pg_resource_detail");

}

if (isset($_POST['OM_add'])) {
    $_SESSION['Wedding_Event']['OMP']=$_POST['wd_Om_stf'];
    headerC("#pg_OPM_set");
}


?>

<!doctype html>
<html class="no-js" lang="zxx">
<head>
    <meta charset="utf-8">
    <meta http-equiv="x-ua-compatible" content="ie=edge">
    <title>DreamD (Pvt) Ltd. Wedding plan </title>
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
                            <h2>Event plane set</h2>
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
                        <a href="Wedding_event.php" class="genric-btn danger-border small">Back</a>
                    </div>
<br><hr><br>

                    <div class="col-12" >
                        <?php 
                        $evid=$_SESSION['Wedding_Event']['_event_ID'];
                        echo "<h1>Event ID : $evid</h1>";?>                    

                    </div>

                    

                    <div class="col-lg-8 ">
                       

<br><hr><br>


<!-- Event Details -->
                    <form action="Wedding_event_set.php" method="post">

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
                                    <h2 class="contact-title">Operational Manager Assign</h2>
                                </div>

                                <div class="col-8">
                                <form action="Wedding_event_set.php" method="post">
                                    <div class="form-group">
                                        <div class="input-group mb-3">

                                            <select name="wd_Om_stf" class="form-control" tabindex="0">
                                            <option value="">Operational manager</option>
<?php

$sld=load("SELECT `Em_ID`, `NAME` FROM `empolyee` WHERE `TYPE`='OPM';");
    foreach ($sld as $value) {
            // echo "<option value='$value[0]' >$value[1]</option>";
            echo "<option value='$value[0]'";
            if ($_SESSION['Wedding_Event']['OMP']==$value[0]) { echo 'selected="selected"'; }
            echo ">$value[1]</option>";
    }

?>
                                        </select>

                                            <button class="genric-btn danger medium" type="submit" name="OM_add"><i class="ti-plus"></i></button>
                                        </div>

                                    </div>
                                </form>
                                </div>
                                
                            
                            </div>

<!-- operation manager end -->  
<br><hr><br>


<!-- Event services -->
                            <div class="row" id="pg_service_set">

                                <div class="col-8">
                                    <h2 class="contact-title">Service Staff Assign</h2>
                                </div>

                                <div class="col-8">
                                <form action="Wedding_event_set.php" method="post">
                                    <div class="form-group">
                                        <div class="input-group mb-3">

                                            <select name="wd_service" class="form-control" tabindex="0">
<?php
$__services=$_SESSION['Wedding_Event']['_service'];
if (count($__services)>0) {
    foreach ($__services as $key => $value) {
        // alertmsg("$key $value[0] $value[1] $value[2] ",0);
        if ($value[1]=="") {
            echo "<option value='$key'>$key</option>";
        }
    }
}
else{
    echo "<option value=''>services</option>";
}

?>
                                        </select>

                                            <button class="genric-btn danger medium" type="submit" name="service_serc"><i class="ti-search"></i></button>
                                        </div>



                                        <div class="input-group mb-3">

                                            <select name="wd_ser_stf" class="form-control" tabindex="0">
<?php
if (isset($_POST['service_serc'])) {
    $__services=$_SESSION['Wedding_Event']['_service'];
    $wds=$__services[$_POST['wd_service']][0];
    $sld=load("SELECT `id`, `NAME` FROM `service_staff` WHERE `Service`='$wds';");
    foreach ($sld as $value) {
            echo "<option value='$value[0]##$value[1]'>$value[1]</option>";
    }
        headerC("#pg_service_set");
}
else{
       echo "<option value=''>Staff</option>";
    }
?>
                                        </select>

                                            <button class="genric-btn danger medium" type="submit" name="service_add"><i class="ti-plus"></i></button>
                                        </div>
                                    </div>
                                </form>
                                </div>
<?php


?>

<form action="Wedding_event_set.php" method="post">

                    <div class="progress-table-wrap" style="width: 90%;overflow: hidden;">
                        <div class="progress-table">
                            <div class="table-head">
                                <div class="serial">ID</div>
                                <div class="visit">Service</div>
                                <div class="visit">Staff ID</div>
                                <div class="visit">Staff Name</div>
                                <div class="serial"></div>
                            </div>

<?php
$vals=$_SESSION['Wedding_Event']['_service'];
if (count($vals)>0) {
$c=0;
foreach ($vals as $key => $value) {
    if ($value[1]!="") {
     ?>
        <div class="table-row">
            <div class="serial"><?php echo ++$c; ?></div>
            <div class="visit"><?php echo $key; ?></div>
            <div class="visit"><?php echo $value[1]; ?></div>
            <div class="visit"><?php echo $value[2]; ?></div>
            <div class="serial">
                <form action="Wedding_event_set.php" method="post">
                    <input type="hidden" name="stfsid" value=<?php echo $key;?>>
                    <button class="genric-btn danger circle" style="height: 110%;" type="submit" name="serstf_rm"><i class="ti-trash"></i></button>
                </form>
            </div>
       </div>
    <?php
    }
}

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
                                    <h2 class="contact-title">Resource Supplier Assign</h2>
                                </div>

                                <div class="col-8">
                                <form action="Wedding_event_set.php" method="post">
                                    <div class="form-group">
                                        <div class="input-group mb-3">

                                            <select name="wd_resource" class="form-control" tabindex="0">
<?php
$__resource=$_SESSION['Wedding_Event']['_resource'];
if (count($__services)>0) {
    foreach ($__resource as $key => $value) {
        //alertmsg("work",0);
        if ($value[2]=="") {
            echo "<option value='$key'>$value[0]</option>";
        }
    }
}
    echo "<option value=''></option>";
?>
                                        </select>

                                            <!-- <button class="genric-btn danger medium" type="submit" name="resource_serc"><i class="ti-search"></i></button> -->
                                        </div>


                                        <div class="input-group mb-3">

                                            <select name="wd_suppliers" class="form-control" tabindex="0">
                                            <!-- <option value=" 1">resource</option> -->

<?php
// if (isset($_POST['resource_serc'])) {
//     $wdrs=$_POST['wd_resource'];
//     $sld=load("SELECT `id`, `NAME` FROM `supplier`;");
//     foreach ($sld as $value) {
//             echo "<option value='$value[0]'>$value[1]</option>";
//     }
//         headerC("#pg_service_set");
// }
// else{
//        echo "<option value=''>Staff</option>";
//     }

$sld=load("SELECT `id`, `NAME` FROM `supplier`;");
    foreach ($sld as $value) {
            echo "<option value='$value[0]##$value[1]'>$value[1]</option>";
    }

?>

                                        </select>

                            <button class="genric-btn danger medium" type="submit" name="supplier_add"><i class="ti-plus"></i></button>
                                        </div>

                                    </div>
                                </form>

<?php
// check();
function check(){
    echo "<br><hr><br>";
    $__services=$_SESSION['Wedding_Event']['_resource'];

      foreach($__services as $key => $value){
        echo "$key |> ";
        foreach ($value as $dt) {
            echo " $dt |";
        }
        echo "<br>";
      }

}


?>

                                </div>
                    <div class="progress-table-wrap" style="width: 90%;overflow: hidden;">
                        <div class="progress-table">
                            <div class="table-head">
                                <div class="serial">ID</div>
                                <div class="visit">Resource</div>
                                <div class="visit">Supplier id </div>
                                <div class="visit">Supplier Name</div>
                                <div class="serial"></div>
                            </div>

<?php
$vals=$_SESSION['Wedding_Event']['_resource'];
if (count($vals)>0) {
$c=0;
foreach ($vals as $key => $value) {
    if ($value[2]!="") {
     ?>
        <div class="table-row">
            <div class="serial"><?php echo ++$c; ?></div>
            <div class="visit"><?php echo $value[0]; ?></div>
            <div class="visit"><?php echo $value[1]; ?></div>
            <div class="visit"><?php echo $value[2]; ?></div>
            <div class="serial">
                <form action="Wedding_event_set.php" method="post">
                    <input type="hidden" name="resid" value=<?php echo $key;?>>
                    <button class="genric-btn danger circle" type="submit" name="res_rm" style="height: 110%;"><i class="ti-trash"></i></button>
                </form>
            </div>
       </div>
    <?php
    }
}

}


?>

                        </div>
                    </div>

                                
                            
                            </div>
<br><hr><br>

            <form action="Wedding_event_set.php" method="post">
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


    $a_OPM=$_SESSION['Wedding_Event']["OMP"];
    $a_evn_id=$_SESSION['Wedding_Event']["_event_ID"];
    $a_service=$_SESSION['Wedding_Event']["_service"];
    $a_resource=$_SESSION['Wedding_Event']["_resource"];

if ($a_evn_id=="" or count($a_service)<0 or count($a_resource)<0) {
    alertmsg("Fill all field",1);
}
else{

    $sql="INSERT INTO `wedding_event`(`ev_id`, `Em_ID`, `progress`) VALUES ('$a_evn_id','$a_OPM','none')";
    $res=execute($sql);

    if ($res==1) {
        foreach ($a_resource as $key => $value) {
            $sql="INSERT INTO `event_resource_supplier`(`ev_id`, `res_id`, `sub_id`) VALUES ('$a_evn_id','$key','$value[1]')";
            $ress=execute($sql);
        }

        foreach ($a_service as $key => $value) {
            $sql="INSERT INTO `event_service_staff`( `ev_id`, `stf_id`, `Service`) VALUES ('$a_evn_id','$value[0]','$key');";
            $ress=execute($sql);
        }
    }


    alertmsg("Save Done!",0);
    clearall();
    headerC("Wedding_event.php");

}

}


function clearall(){
    $evid=$_SESSION['Wedding_Event']['_event_ID'];
    $_SESSION['Wedding_Event']=array("_event_ID"=>"$evid","OMP"=>"","_service"=>array(),"_resource"=>array());
}

?>