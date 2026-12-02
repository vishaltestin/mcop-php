<?php
/**
*
* @author: Digital Fueled Development Team
* @copyright: 2013
* @website:www.digitalfueled.com
*
**/

include_once("codelibrary.php");

class User extends codelibrary
{
 var $table_name;
 var $connection;
 public $perm = array();
 
    function __construct($tablename='')
    {
          		parent::__construct();
				$this->table_name = _DB_PREFIX . $tablename ;
				$this->connection = $_SESSION['conn'];
	}
	
	
	  function update_user($post){ 
		@extract($post);
		$indate = date('Y-m-d H:i:s');
		
		if((isset($password) != NULL) && ($c_password != NULL) && ($password == $c_password))
		{
			$sql =  sprintf("UPDATE ". $this->table_name . " SET name ='%s', usertype = '%s',status =%d, password = '%s' WHERE md5(id) = '%s' ",mysqli_real_escape_string($this->connection,$name),mysqli_real_escape_string($this->connection,$usertype),mysqli_real_escape_string($this->connection,intval($status)), md5($password),  mysqli_real_escape_string($this->connection,$id));
		}
		else
		{
			$sql =  sprintf("UPDATE ". $this->table_name . " SET name ='%s', usertype = '%s',status =%d WHERE md5(id) = '%s' ",mysqli_real_escape_string($this->connection,$name),mysqli_real_escape_string($this->connection,$usertype),mysqli_real_escape_string($this->connection,intval($status)),  mysqli_real_escape_string($this->connection,$id)); 
		}
     
		$result = $this->execute_query($sql);
			
		if($result)
		{
			$this->notice = "success";
			$this->msg = "User updated successfully";
		}
			
	}
	
		
    function insert_user($post){ 
		@extract($post);
		
		$indate = date('Y-m-d H:i:s');
	    $email = strtolower($email);
		if(eregi("^[_a-z0-9-]+(\.[_a-z0-9-]+)*@[a-z0-9-]+(\.[a-z0-9-]+)*(\.[a-z]{2,3})$", $email))
		{
			$e = $this->check_email(trim($email)); //returns 0 if not already exist
			$u = $this->check_user(trim($username)); //returns 0 if not already exist
			
			if( ($e ==  0 ) ||  ($u ==0)){
			$sql =  sprintf("INSERT INTO ". $this->table_name . " SET name ='%s',username ='%s',password = '%s', email = '%s',usertype = '%s',status = 1 ,registerDate = '%s'", mysqli_real_escape_string($this->connection,$name),mysqli_real_escape_string($this->connection,$username),md5($password),mysqli_real_escape_string($this->connection,$email),mysqli_real_escape_string($this->connection,$usertype),mysqli_real_escape_string($this->connection,$indate));
				  
					$result = $this->execute_query($sql);
						
					if($result)
					{
						$this->notice = "success";
						$this->msg = "User inserted successfully";
					}
			}else{
			     $message = ($e) ? 'email':'';
				 if($e && $u) $message .= ' & ';
				 $message .= ($u) ? ' user':'';
				  
			$this->notice = "failure";
			$this->msg = $message." already exists.";
		}
		}
		else
		{
			$this->notice = "failure";
			$this->msg = "Email Id is invalid.";
		}
				

			
	}
	
	
	
	function insert_role_perm($arr, $role){ $i=0;
	if(($arr != NULL) && ($role != NULL)){
	$sql = 'INSERT INTO '. $this->table_name . ' (role_id, perm_id) VALUES';
	foreach($arr as $key){ 
	if($i > 0)
	$sql .=' , ';
	$sql .= '('. $role .', '. $key .')';
	$i++;
	}
	$result = $this->execute_query($sql);
	return $i;
	}
	}
	
	function delete_role_perm($arr, $role){ 
	if(($arr != NULL) && ($role != NULL)){
	$comma_separated = implode(",", $arr);
	$sql = "DELETE FROM ". $this->table_name. " WHERE  role_id = $role AND perm_id IN ($comma_separated)  ";
	$this->execute_query($sql);
	$r=mysqli_affected_rows();
	return $r;
	}
	
	}
	
	function find_all_perm($uid, $table){
		
	$arr = array();
	$s = $this->get_table($table, 'role_id ='. $uid, 'perm_id');
	$num = mysqli_num_rows($s);
	if($num > 0 ){
		while($r = mysqli_fetch_array($s)){
		array_push($arr, $r['perm_id']);
		}
	return $arr; }
	else
	return $arr;
	
	
	}
	
	function perm_update($old_data, $new_data, $rid){ $new = array(); $remove = array(); $r=0; $c=0;
	$ccount = count($new_data);
	if($ccount == 0) {$new_data = $new; } else {
	foreach($new_data as $key){
	 if(in_array($key, $old_data) == false) array_push($new, $key);	
	} }
	foreach($old_data as $key){
	 if(in_array($key, $new_data) == false) array_push($remove, $key);
	 }
	 
	 if(count($new) > 0)
	 $r =$this->insert_role_perm($new, $rid); 
	 if(count($remove) > 0)
	 $c =$this->delete_role_perm($remove, $rid); 
	 $result = "$r Permissions added and $c Permissions removes";
	 return $result;
	
	}
	
	
public static function permission(){
	$perm = array('view user', 'create user', 'edit user', 'active/inactive user', 'delete user', 'view role', 'create role', 'edit role', 'role permission');
	return $perm;
	}	
	
	
	
	
}	
?>