<?php
ob_start();
include("include/class.digitalfueled.php");
error_reporting(1);
$digital_fueled = new DigitalFueledClass();

@extract($_POST);
$indate = date('Y-m-d');	

$status='1';

//print_r($_POST);


$uploaddir = 'document/'; 
$uploadfile='';
	
		if ($_FILES['reportFile']['name'] != '') 
		{				
		    $rid=rand();
			$uploadfile = $uploaddir . $rid."-".$_FILES['reportFile']['name']; 
			$filename=$rid."-".$_FILES['reportFile']['name']; 
			move_uploaded_file($_FILES['reportFile']['tmp_name'], $uploadfile);		
		    $reportFile = $filename;
		
		}
		else
		{
		$reportFile = '';
		}
		
		
				if ($_FILES['actionPlanFile']['name'] != '') 
		{				
		    $rid=rand();
			$uploadfile = $uploaddir . $rid."-".$_FILES['actionPlanFile']['name']; 
			$filenameR=$rid."-".$_FILES['actionPlanFile']['name']; 
			move_uploaded_file($_FILES['actionPlanFile']['tmp_name'], $uploadfile);		
		    $actionPlanFile = $filenameR;
		
		}
		else
		{
		$actionPlanFile = '';
		}
		
		



$sql="INSERT INTO `df_register` (`state`, `schoolName`, `teacherName`, `teacherEmail`, `teacherContact`, `schoolEmail`, `studentCount`, `studentDelegate1`, `studentDelegate2`, `mcopTarget`, `videoLink`, `reportFile`,`actionPlanFile`, `status`, `cdate`) VALUES ('$state', '$schoolName', '$teacherName', '$teacherEmail', '$teacherContact', '$schoolEmail', '$studentCount', '$studentDelegate1', '$studentDelegate2', '$mcopTarget', '$videoLink', '$reportFile','$actionPlanFile', '$status', '$indate')";
$result =$digital_fueled->execute_query($sql);

$ref_id=$digital_fueled->insertID();


if($_FILES['photoFiles']['name'][0] != '') 
{
				
			for ($j = 0; $j < count($_FILES['photoFiles']['name']); $j++) 
			{			
			$uploaddir = 'image/'; 	
		    $rid=rand();
			$uploadfile = $uploaddir . $rid."-".$_FILES['photoFiles']['name'][$j]; 
			$filename=$rid."-".$_FILES['photoFiles']['name'][$j]; 
			move_uploaded_file($_FILES['photoFiles']['tmp_name'][$j], $uploadfile);		
		    $photoFiles = $filename;	
						
			echo $sql="INSERT INTO `df_image` (`u_id`, `image`,`status`,`cdate`) VALUES ('$ref_id', '$photoFiles',1,'$indate')";
            $result =$digital_fueled->execute_query($sql);
		
			}
		
}


echo "File upload handler reached.";



?>