<?php
/**
*
* @author: Digital Fueled IT Pvt Ltd Development Team
* @copyright: 2025
* @website:www.digitalfueled.com
*
**/
include_once("codelibrary.php");

class DigitalFueledClass extends codelibrary
{
var $table_name; 
	
}


/////////////////Validation Class Start////////////////////////////////
class  Validate 
{
	function check_input($data)
	{
	   $data = trim($data);
	   $data = stripslashes($data);
	   $data = htmlspecialchars($data);
	   return $data;
	}  
 }
 


?>
