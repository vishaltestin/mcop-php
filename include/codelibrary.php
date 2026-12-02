<?php
require_once("config.inc.php");
require_once("database.inc.php");

$STATUS = array('1'=>'Active','0'=>'Deactive');

function month_date_convert($date){
$date_year=substr($date,0,4); 
$date_month=substr($date,5,2); 
$date_day=substr($date,8,2); 
$date=date("jS M", mktime(0,0,0,$date_month,$date_day,$date_year)); 
return $date; 
}


function date_day_convert($date){
$date_year=substr($date,0,4); 
$date_month=substr($date,5,2); 
$date_day=substr($date,8,2); 
$date=date("jS F, l", mktime(0,0,0,$date_month,$date_day,$date_year)); 
return $date; 
}

function date_convert($date){
$date_year=substr($date,0,4); 
$date_month=substr($date,5,2); 
$date_day=substr($date,8,2); 
$date=date("F jS, Y", mktime(0,0,0,$date_month,$date_day,$date_year)); 
return $date; 
}



function datetime_convert($date){
$date_year=substr($date,0,4); 
$date_month=substr($date,5,2); 
$date_day=substr($date,8,2); 

$date_hour = substr($date,11,2);
$date_min = substr($date,14,2);
$date_seconds = substr($date,17,2);

$date=date("F jS, Y  h:i:s A", mktime($date_hour,$date_min,$date_seconds,$date_month,$date_day,$date_year)); 
return $date; 
}



class Codelibrary  extends database{
	var $data;	
	//var $query;	
	var $db;	
	var $table_name;	
	var $notice;	
	var $msg;	
	var $status;	
	var $error;	
	var $del;	
	var $act;
	var $inact;


	function __construct($tablename=''){
		 parent::__construct();
		  $this->open();
		    $this->table_name = _DB_PREFIX . $tablename ;
	}

   
	function is_post_back()
	{
		if(count($_POST)>0)
		{
		return true;
		}
		else
		{
		return false;
		}
	}

	function is_get_back()
	{
		if(count($_REQUEST)>0)
		{
		return true;
		}
		else
		{
		return false;
		}
	}



	function get_inserted_id()
	{
		return $this->data->get_inserted_id();
	}

	function get_max_id()
	{
		$this->query = "SELECT MAX(id) FROM " . $this->table_name;
		return $this->get_single_value();
	}

	function get_table($tablename, $cond ="1", $field='*', $sort_column = "", $sort_direction = "")
	{	
		
		if (($sort_column) || ($cond != "1"))
		{ 
		$this->query = "SELECT $field FROM "._DB_PREFIX.$tablename." WHERE  $cond $sort_column $sort_direction"; 		
		}
		else
		{
		 $this->query = "SELECT * FROM "._DB_PREFIX.$tablename; 
		} 
			
		//echo $this->query;
		
			$sqlfinal= $this->execute_query($this->query); 
		
		return $sqlfinal;
	}
	
	
	
	function insert_data($tablename, $field, $data, $required ="" )
	{ 
	
     $sql =  "INSERT INTO "._DB_PREFIX.$tablename . $field ." Values ". $data; 

	  if($required)
	  {  
	  $sql =  "INSERT INTO "._DB_PREFIX.$tablename . $field ." Values ". $data; 
	  }
	
/*	echo $sql;
	die();*/
     $result = $this->execute_query($sql); 
	 if($result) 
	 return 1; 
	 else 
	 return 0; 	 
	
	}
	
	 
	function update_data($tablename, $fields, $cond="")
	{ 
	
	//echo "UPDATE "._DB_PREFIX.$tablename." SET $fields WHERE $cond"; die();
	if($fields) 
	  	$rs = $this->execute_query("UPDATE "._DB_PREFIX.$tablename." SET $fields WHERE $cond");
	  	if($rs)
		return 1;		    
		else
		return 0;		
	}

	function get_all_record($tablename,$order,$start="", $pagesize="", $cond = '')
	{ 
		$sql = "SELECT * FROM ". _DB_PREFIX.$tablename;
		if($cond != NULL){
		 $sql .= " WHERE 1 $cond ";
		}
		if($order != NULL){
		 $sql .= " ORDER BY id $order ";
		}
		if(($start != NULL) || ($pagesize != NULL)){
		 $sql .= " LIMIT $start, $pagesize ";
		} 		


		//echo $sql;
		 
			$sqlfinal= $this->execute_query($sql);
      		
		return $sqlfinal;
	}
	
	
		function get_all_record_order($tablename,$order,$start="", $pagesize="", $cond = '')
	{ 
		$sql = "SELECT * FROM ". _DB_PREFIX.$tablename;
		if($cond != NULL){
		 $sql .= " WHERE 1 $cond ";
		}
		if($order != NULL){
		 $sql .= " ORDER BY $order ";
		}
		if(($start != NULL) || ($pagesize != NULL)){
		 $sql .= " LIMIT $start, $pagesize ";
		} 		


		 //echo $sql;
		// exit;
			$sqlfinal= $this->execute_query($sql);
      		
		return $sqlfinal;
	}
	
	
	  
	 function search_records($cond){
	    $sql = "SELECT * from ". $this->table_name . " WHERE 1   ";
	    if($cond != NULL){
	    	$sql .=  $cond;	
	    } 
     	return $this->execute_query($sql);
    }  
     
	  function get_total_records($tablename, $cond){ 
	   $sql = "SELECT COUNT(*) as value FROM ". _DB_PREFIX.$tablename." WHERE 1 $cond " ;
		$res= $this->execute_query($sql);	
		$rs= @mysqli_fetch_row($res);
		return $rs[0];
	  }

  
	function getrecordtoedit($id,$tablename){
		$query =  "SELECT * FROM "._DB_PREFIX.$tablename." WHERE md5(id) = '$id' " ;
		$this->execute_query($query);
		return $this->fetchAssoc();
	}
	 
	function  active($tablename,$id){
		
     	$rs = $this->execute_query("UPDATE "._DB_PREFIX.$tablename." SET status = 1 WHERE id IN ($id) ");
     	if(isset($rs))
			{
				$this->notice = "success";
				$this->msg=" Selected Record were activated successfully!";
			}	
	}
	 
	function  inactive($tablename,$id){
		//echo "UPDATE "._DB_PREFIX.$tablename." SET status = 0 WHERE id IN ($id)"; 
		if(($tablename == "users") && ($id ==1)){
		    return 0;
	 	
		}else{
			
	  	$rs = $this->execute_query("UPDATE "._DB_PREFIX.$tablename." SET status = 0 WHERE id IN ($id) " );
	  	if($rs)
			{
				$this->notice = "success";
				$this->msg=" Selected Record was inactivated successfully!";
			}	
			
		}
	}
	 
	function delete_record($id,$table_name)
	{
	if(($table_name == "users") && ($id ==1)){
		     return 0;
	 	
		}else{
			
	    return  $this->execute_query ("DELETE FROM ". _DB_PREFIX.$table_name . " WHERE  id IN ($id) ");
		}
	}	
	 
	function action($tablename)
	{
		@extract($_GET);
		$chka=$_POST['chkid'];
		$temp="";
		if(is_array($chka))
		{
			foreach($chka as $val)
			{
				$temp.=$val.",";
			}
		   $temp=substr($temp,0,strlen($temp)-1);
		}
			
		if($Action=="Delete")
		{
			$rs = $this->delete_record($temp,$tablename);
				
			if($rs)
			{
				$this->notice="success";
				$this->msg=" Item deleted successfully. ";
			}

		}
					
		if($Action=="Active")
		{
			$rs = $this->active($tablename,$temp);

			if($rs)
			{
				$this->notice="success";
				$this->msg=" Item Activated successfully";
			}			
		}
					
		if($Action=="Inactive")
		{

			$rs = $this->inactive($tablename,$temp);

			if($rs)
			{
				$this->notice="success";
				$this->msg=" Item Inactivated successfully. ";
			}			
		}		
	}
	

	
  function check_input($data)
  {
   $data = trim($data);
   $data = stripslashes($data);
   $data = htmlspecialchars($data);
   return $data;
  }
  
 	
	        function Template($id)
			{
				
				$sq="SELECT * FROM `df_email_temp` where  `status`='1' &&  `id` =  '$id'";
				$rs=$this->execute_query($sq);				
				$Templ=array();
				while($row=mysqli_fetch_assoc($rs))
				{
					$Templ[]=$row;
				}
		        return $Templ;
			}
	


	function check_email($email){
	$s = $this->execute_query("SELECT id FROM df_register WHERE email ='". $email ."'"); 
	$r = mysqli_fetch_row($s);
	if ($r[0] == NULL)
	return 0;
	else
	return 1;
	}
	
	function check_user($user){
	$s = $this->execute_query("SELECT id FROM ". _DB_PREFIX."users WHERE username ='". $user ."'"); 
	$r = mysqli_fetch_row($s);
	if ($r[0] == NULL)
	return 0;
	else
	return 1;
	}
	
	
	function isValidMd5($md5)
	{
		return !empty($md5) && preg_match('/^[a-f0-9]{32}$/', $md5);
	}
	
	function call_to_class() {
       $r = get_called_class();
	   return $r;
    }
	
	
	
	
	function RemoveFile($id,$tablename,$field)
	{
	if(($table_name == "users") && ($id ==1)){
		     return 0;
	 	
		}else{
			
	    $sql = "SELECT ".$field." FROM ". _DB_PREFIX.$tablename." WHERE id ='$id' " ;
		$res= $this->execute_query($sql);	
		$r = mysqli_fetch_row($res);
		unlink('../image/'.$r[0]);
		
		return $this->execute_query("UPDATE "._DB_PREFIX.$tablename." SET ".$field." = '' WHERE id ='$id' " );
		
		
		}
	}
	
	
	
	
	
	 
	
	
	
}
 

?>