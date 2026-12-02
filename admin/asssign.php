<?php
ob_start();
require_once("include/class.login.inc.php");
$login = new Login('users');
if($login->isUserLoggedIn() != true) 
{    
header('location:index.php?not');
}
require_once("include/class.user.php");
$id = (isset($_REQUEST['id'])) ? $_REQUEST['id'] : "";
$redirect_link="user-management.php";
$tablename ="users";
$obj_user = new Users($tablename);
$chk_class= $obj_user->call_to_class();


$reg = mysqli_query($obj_user->connection,"SELECT * FROM df_users WHERE id=".$_POST['expert']); 
$row = mysqli_fetch_array($reg);

mysqli_query($obj_user->connection,"UPDATE `df_register` SET `expert` = '".$_POST['expert']."' , `assign_date`=now(),`expert_name`='".$_POST['expertName']."' WHERE `df_register`.`id` = ".$_POST['projectId']); 


?>
