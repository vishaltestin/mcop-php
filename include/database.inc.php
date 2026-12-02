<?php
/*
Displays a list of database functions.
*/
class Database
{
    // Connection parameters
	
	var $host = "";
    var $user = "";
    var $password = "";
    var $database = "";

    var $persistent = false;

	// Database connection handle 
    var $conn = NULL;

    // Query result 
    var $result = false;

//    function DB($host, $user, $password, $database, $persistent = false)
    function __construct()
    {
		$config = new Config();

	    $this->host = $config->host;
	
		$this->user = $config->user;
		$this->password = $config->password;
		$this->database = $config->database;
   	   
	}

    function open()
    {
        // Choose the appropriate connect function 
        if ($this->persistent) {
            $func = 'mysqli_pconnect';
        } else {
            $func = 'mysqli_connect';
        }

        // Connect to the MySQL server 
       $this->conn = $func($this->host, $this->user, $this->password,$this->database);
        if (!$this->conn) {
		header("Location: error.html");
		//echo mysqli_error();exit;
	    exit;
            return false;
        }

        // Select the requested database 
        if (!mysqli_select_db($this->conn,$this->database)) {
            return false;
        }

        return true;
    }

    function close()
    {
        return (mysqli_close($this->conn));
    }

    function error()
    {
        return (mysqli_error($this->conn));
    }

    function query($sql = '')
    {
	    
        $this->result = mysqli_query($sql, $this->conn);
		return ($this->result != false);
    }

    function affectedRows()
    {
        return (mysqli_affected_rows($this->conn));
    }

    function numRows()
    {
        return (mysqli_num_rows($this->result));
    }

    function numCols()
    {
        return mysql_num_fields($this->result);
    }
	
	function fieldName($field)
    {
       return (mysql_field_name($this->result,$field));
    }
	 function insertID()
    {
        return (mysqli_insert_id($this->conn));
    }
    
    function fetchObject()
    {
        return (mysql_fetch_object($this->result, MYSQL_ASSOC));
    }

    function fetchArray()
    {
        return (mysqli_fetch_array($this->result, MYSQL_BOTH));
    }

    function fetchAssoc()
    {
        return (mysqli_fetch_assoc($this->result));
    }

    function freeResult()
    {
        return (mysqli_free_result($this->result));
    }
	
	function execute_query($sql = '')
    {
	    
       return $this->result = mysqli_query($this->conn,$sql);
		 
    }
    
    	function get_single_value($sql = '') {
			$this->result = mysqli_query($sql, $this->conn);
			$row = mysqli_fetch_row($this->result);
			return $row[0];
		}		

}
?>