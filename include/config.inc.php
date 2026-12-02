<?php
session_start(); 

error_reporting(1);

$_SERVER["DOCUMENT_ROOT"]  = $_SERVER["DOCUMENT_ROOT"] ."/mcop6/";

$path="https://".$_SERVER['HTTP_HOST']."/mcop6/";

date_default_timezone_set('Asia/kolkata');



// SITE CONSTANTS

//------------------------------------------------------------------------------

define("_PANEL_NAME",   "MCOP6");

define("_DB_PREFIX",    "df_");

define("_SCRIPT_NAME", $_SERVER['SCRIPT_NAME']);

$date=date('Y-m-d');

//------------------------------------------------------------------------------





class Config

{



    var $host = 'localhost';

    var $user = 'root'; 

    var $password = '';

    var $database = 'mcop6';  



    function __construct()

    {

		$this->host     = "localhost";  

		$this->user     = "root";

		$this->password = "";

		$this->database = "mcop6";

			

    }

	

	



}



?>