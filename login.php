<?php
include('action.php');
session_start();

if(isset($_POST["Login"])){
	echo "work";
	$UID=$_POST['User_ID'];
	$UPW=$_POST['User_PW'];

	$sql="SELECT password,type,Name FROM `empolyee` WHERE Em_ID= '$UID';";
	$res=load($sql);

	if ($res[0][0]===$UPW) {
		$_SESSION['UID'] = $UID;
		$_SESSION['URole'] = $res[0][1];
		$_SESSION['UName'] = $res[0][2];

		if ($res[0][1]=="Admin") {
			header("Location:admin.php");
		}
		elseif ($res[0][1]=="PJC") {
			header("Location:ProjectConsultant.php");
		}
		elseif ($res[0][1]=="OFM") {
			header("Location:OfficeManager.php");
		}
		elseif ($res[0][1]=="OPM") {
			header("Location:OperationManager.php");
		}
		else{
			alertmsg("Please valid you'r role",1);
		}
	}
	else{
		alertmsg("login faill",1);
	}	
}

?>

