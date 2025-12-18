<?php
$GLOBALS['conn'] = mysqli_connect('localhost','root','','dream_d');

function alertmsg($msg,$his){
    echo "<script type='text/javascript'>";
    echo "alert('".$msg."');";
    if ($his==1) {
        echo "history.back();";
    }
    echo "</script>";
}

function alertcheck($msg){
    $res=0;
    echo "<script> confirm('$msg;') </script>";
    return $res;
}


function headerC($page){
    echo "<script type='text/javascript'>";
    echo "window.location ='".$page."' ;";
    echo "</script>";
}

function ref(){
    for ($i=0; $i <1 ; $i++) { 
        echo "  <script>
                location.reload();
                </script>
            ";
    }
}


// INSERT UPDATE DELETE
function execute($sql){
    try {
    	$quree=mysqli_query($GLOBALS['conn'],$sql);
        return $quree;
    	
    } 
    catch (Exception $e) {
    	return $e;
    }
}


// SELECT
function load($sql){

    $ld=array();
    $quree=mysqli_query($GLOBALS['conn'],$sql);
    $coun=mysqli_num_rows($quree);
    if ($coun<1){
        alertmsg("No Data found",0);
    }
    else{
      foreach($quree as $d){
        $rw=array();
        foreach ($d as $dt) {
            array_push($rw,$dt);
        }
        array_push($ld,$rw);
      }
    }

    return $ld;
}

function loadPro($sql){

    $ld=array();
    $quree=mysqli_query($GLOBALS['conn'],$sql);
    $coun=mysqli_num_rows($quree);
    if ($coun>0){
     foreach($quree as $d){
        $rw=array();
        foreach ($d as $dt) {
            array_push($rw,$dt);
        }
        array_push($ld,$rw);
      }
    }

    return $ld;
}



//$dq=loadPro("SELECT * FROM `customer`");
// foreach($dq as $d){
//     foreach ($d as $dt) {
//         echo "$dt  ";
//     }
// //   echo "$d[0] $d[1] $d[2] $d[3] $d[4] $d[5]";
//     echo "<br>";
// }

function session_check()
{
    session_start();
    if(!isset($_SESSION["UID"])){
        session_destroy();
        header("Location:index.html");
        exit(); 
    }
    
}

?>


<!-- <script type="text/javascript">
    var name = prompt("Enter your name:", "John");

if (name == null || name == "") {
    document.getElementById("msg").innerHTML = "You did not entert anything. Please enter your name again";
}
else
{
    document.getElementById("msg").innerHTML = "You enterted: " + name;
}


var userPreference;

if (confirm("Do you want to save changes?") == true) {
    userPreference = "Data saved successfully!";
} else {
    userPreference = "Save Cancelled!";
}
</script> -->