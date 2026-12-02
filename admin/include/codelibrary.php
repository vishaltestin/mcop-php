<?php
/**
 *
 * @author: Digital Fueled Development Team
 * @copyright: 2024
 * @website:www.digitalfueled.com
 *
 **/
require_once "config.inc.php";
require_once "database.inc.php";

$STATUS = ["1" => "Active", "0" => "Deactive"];

function month_date_convert($date)
{
    $date_year = substr($date, 0, 4);
    $date_month = substr($date, 5, 2);
    $date_day = substr($date, 8, 2);
    $date = date("jS M", mktime(0, 0, 0, $date_month, $date_day, $date_year));
    return $date;
}

function date_day_convert($date)
{
    $date_year = substr($date, 0, 4);
    $date_month = substr($date, 5, 2);
    $date_day = substr($date, 8, 2);
    $date = date(
        "jS F, l",
        mktime(0, 0, 0, $date_month, $date_day, $date_year)
    );
    return $date;
}

function date_convert($date)
{
    $date_year = substr($date, 0, 4);
    $date_month = substr($date, 5, 2);
    $date_day = substr($date, 8, 2);
    $date = date(
        "F jS, Y",
        mktime(0, 0, 0, $date_month, $date_day, $date_year)
    );
    return $date;
}

function datetime_convert($date)
{
    $date_year = substr($date, 0, 4);
    $date_month = substr($date, 5, 2);
    $date_day = substr($date, 8, 2);

    $date_hour = substr($date, 11, 2);
    $date_min = substr($date, 14, 2);
    $date_seconds = substr($date, 17, 2);

    $date = date(
        "F jS, Y  h:i:s A",
        mktime(
            $date_hour,
            $date_min,
            $date_seconds,
            $date_month,
            $date_day,
            $date_year
        )
    );
    return $date;
}
	function date_current($date){
		//$date_year=substr($date,0,4); 
		//$date_month=substr($date,5,2); 
		//$date_day=substr($date,8,2); 
		$date=date("d-m-Y H:i", strtotime($date)); 
		return $date; 
	}
class Codelibrary extends database
{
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
    var $connection;
    var $cond;
    var $limit;

    function __construct($tablename = "")
    {
        //parent::__construct();
        $this->open();

        $this->table_name = _DB_PREFIX . $tablename;

        $this->connection = $_SESSION["conn"];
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

    function get_table(
        $tablename,
        $cond = "1",
        $field = "*",
        $sort_column = "",
        $sort_direction = ""
    ) {
        if ($sort_column || $cond != "1") {
            $this->query =
                "SELECT $field FROM " .
                _DB_PREFIX .
                $tablename .
                " WHERE   $cond $sort_column $sort_direction";
        } else {
            $this->query = "SELECT * FROM " . _DB_PREFIX . $tablename;
        }

        //echo $this->query;
        //exit;

        $sqlfinal = $this->execute_query($this->query);

        return $sqlfinal;
    }

    function insert_data($tablename, $field, $data, $required = "")
    {
        $sql =
            "INSERT INTO " .
            _DB_PREFIX .
            $tablename .
            $field .
            " Values " .
            $data;

        if ($required) {
            $sql =
                "INSERT INTO " .
                _DB_PREFIX .
                $tablename .
                $field .
                " Values " .
                $data;
        }
        $result = $this->execute_query($sql);

        if ($result) {
            return 1;
        } else {
            return 0;
        }
    }

    function update_data($tablename, $fields, $cond = "")
    {
        //echo "UPDATE "._DB_PREFIX.$tablename." SET $fields WHERE $cond";
        //exit;

        if ($fields) {
            $rs = $this->execute_query(
                "UPDATE " . _DB_PREFIX . $tablename . " SET $fields WHERE $cond"
            );
        }
        if ($rs) {
            return 1;
        } else {
            return 0;
        }
    }

    function get_all_record(
        $order,
        $start = "",
        $pagesize = "",
        $cond = "",
        $group = ""
    ) {
        $sql = "SELECT * FROM " . $this->table_name;
        if ($cond != null) {
            $sql .= " WHERE 1 $cond ";
        }

        if ($group != null) {
            $sql .= " group BY $group ";
        }

        if ($order != null) {
            $sql .= " ORDER BY id $order ";
        }
        if ($start != null || $pagesize != null) {
            $sql .= " LIMIT $start, $pagesize ";
        }

        //echo $sql;

        $sqlfinal = $this->execute_query($sql);

        return $sqlfinal;
    }

    function get_all_record_order(
        $order,
        $start = "",
        $pagesize = "",
        $cond = "",
        $group = ""
    ) {
        $sql = "SELECT * FROM " . $this->table_name;
        if ($cond != null) {
            $sql .= " WHERE 1 $cond ";
        }

        if ($group != null) {
            $sql .= " group BY $group ";
        }

        if ($order != null) {
            $sql .= " ORDER BY $order ";
        }
        if ($start != null || $pagesize != null) {
            $sql .= " LIMIT $start, $pagesize ";
        }

        $sqlfinal = $this->execute_query($sql);

        return $sqlfinal;
    }
	
	
	
	
	function get_all_score_record($order,$start="", $pagesize="", $cond = '', $group = '')
	{ 
	
	$sql = "SELECT df_answer.*,`df_register`.`name`,`df_register`.`email`,`df_register`.`mobile`,`df_register`.`state`,sum(`df_answer`.`point`) as points FROM `df_answer` left join `df_register` on df_register.id=df_answer.u_id where df_answer.u_id!=''  ";
	
			
		if($cond != NULL){
		 $sql .= "  $cond ";
		}
		
		
		 $sql .= " group by `df_answer`.`rid` ";
		
		
		
		 $sql .= " order by points DESC, totaltime ASC";
		
		if(($start != NULL) || ($pagesize != NULL)){
		 $sql .= " LIMIT $start, $pagesize ";
		} 		
		 
		

		 $sqlfinal= $this->execute_query($sql);
      		
		return $sqlfinal;
	}
	
	
	
	
	 function get_total_score_records($tablename, $cond, $group = ''){ 	  
	   //$sql = "SELECT COUNT(*) as value FROM ". _DB_PREFIX.$tablename." WHERE 1 $cond group by `df_answer`.`rid`" ;	   
	   $sql = "SELECT COUNT(*) as value FROM `df_answer` left join `df_register` on df_register.id=df_answer.u_id where df_answer.u_id!='' $cond group by `df_answer`.`rid` ";	   
	   $res= $this->execute_query($sql);	
		//$rs= mysqli_fetch_row($res);
		//return $rs[0];
		
		$Ur=array();				
				while($row=mysqli_fetch_row($res))
				{					 
					$Ur[]=$row;					 
				}
		        return count($Ur);
		
		
		
		
	  }
	
	
	
	
	
	
	
	
	
	

    function search_records($cond)
    {
        $sql = "SELECT * from " . $this->table_name . " WHERE 1   ";
        if ($cond != null) {
            $sql .= $cond;
        }
        return $this->execute_query($sql);
    }

    function get_total_records($tablename, $cond, $group = "")
    {
        if ($group != null) {
            $sql .= " group BY $group ";
        }

        $sql =
            "SELECT COUNT(*) as value FROM " .
            _DB_PREFIX .
            $tablename .
            " WHERE 1 $cond $group";
        $res = $this->execute_query($sql);
        $rs = mysqli_fetch_row($res);
        return $rs[0];
    }

    function getrecordtoedit($id, $tablename)
    {
        $query =
            "SELECT * FROM " .
            _DB_PREFIX .
            $tablename .
            " WHERE md5(id) = '$id' ";
        $rt = $this->execute_query($query);
        return $this->fetchAssoc($rt);
    }

    function active($tablename, $id)
    {
        $rs = $this->execute_query(
            "UPDATE " .
                _DB_PREFIX .
                $tablename .
                " SET status = 1 WHERE id IN ($id) "
        );
        if (isset($rs)) {
            $this->notice = "success";
            $this->msg = " Selected Record were activated successfully!";
        }
    }

    function inactive($tablename, $id)
    {
        //echo "UPDATE "._DB_PREFIX.$tablename." SET status = 0 WHERE id IN ($id)";
        if ($tablename == "users" && $id == 1) {
            return 0;
        } else {
            $rs = $this->execute_query(
                "UPDATE " .
                    _DB_PREFIX .
                    $tablename .
                    " SET status = 0 WHERE id IN ($id) "
            );
            if ($rs) {
                $this->notice = "success";
                $this->msg = " Selected Record was inactivated successfully!";
            }
        }
    }

    function delete_record($id, $table_name)
    {
        if ($table_name == "users" && $id == 1) {
            return 0;
        } else {
            return $this->execute_query(
                "DELETE FROM " .
                    _DB_PREFIX .
                    $table_name .
                    " WHERE  id IN ($id) "
            );
        }
    }

    function action($tablename)
    {
        @extract($_GET);
        $chka = $_POST["chkid"];
        $temp = "";
        if (is_array($chka)) {
            foreach ($chka as $val) {
                $temp .= $val . ",";
            }
            $temp = substr($temp, 0, strlen($temp) - 1);
        }

        if ($Action == "Delete") {
            $rs = $this->delete_record($temp, $tablename);

            if ($rs) {
                $this->notice = "success";
                $this->msg = " Item deleted successfully. ";
            }
        }

        if ($Action == "Active") {
            $rs = $this->active($tablename, $temp);

            if ($rs) {
                $this->notice = "success";
                $this->msg = " Item Activated successfully";
            }
        }

        if ($Action == "Inactive") {
            $rs = $this->inactive($tablename, $temp);

            if ($rs) {
                $this->notice = "success";
                $this->msg = " Item Inactivated successfully. ";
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

    function check_email($email)
    {
        $s = $this->execute_query(
            "SELECT id FROM " .
                _DB_PREFIX .
                "users WHERE email ='" .
                $email .
                "'"
        );
        $r = mysqli_fetch_row($s);
        if ($r[0] == null) {
            return 0;
        } else {
            return 1;
        }
    }

    function check_user($user)
    {
        $s = $this->execute_query(
            "SELECT id FROM " .
                _DB_PREFIX .
                "users WHERE username ='" .
                $user .
                "'"
        );
        $r = mysqli_fetch_row($s);
        if ($r[0] == null) {
            return 0;
        } else {
            return 1;
        }
    }

    function isValidMd5($md5)
    {
        return !empty($md5) && preg_match('/^[a-f0-9]{32}$/', $md5);
    }

    function call_to_class()
    {
        $r = get_called_class();
        return $r;
    }

    function RemoveFile($id, $tablename, $field)
    {
        if ($table_name == "users" && $id == 1) {
            return 0;
        } else {
            $sql =
                "SELECT " .
                $field .
                " FROM " .
                _DB_PREFIX .
                $tablename .
                " WHERE id ='$id' ";
            $res = $this->execute_query($sql);
            $r = mysqli_fetch_row($res);
            unlink("../image/" . $r[0]);

            return $this->execute_query(
                "UPDATE " .
                    _DB_PREFIX .
                    $tablename .
                    " SET " .
                    $field .
                    " = '' WHERE id ='$id' "
            );
        }
    }

    function get_pagination_table(
        $tablename,
        $cond = "1",
        $field = "*",
        $sort_column = "",
        $sort_direction = "",
        $limit = ""
    ) {
        if ($sort_column || $cond != 1 || $limit) {
            $this->query =
                "SELECT $field FROM " .
                _DB_PREFIX .
                $tablename .
                " WHERE  $cond $sort_column $sort_direction  $limit  ";
        } else {
            $this->query =
                "SELECT * FROM " . _DB_PREFIX . $tablename . " " . $limit;
        }
        $this->query;

        $sqlfinal = $this->execute_query($this->query);
        return $sqlfinal;
    }

    function pagination($per_page = 10, $page = "", $url = "", $total = "")
    {
        $adjacents = "2";

        $page = $page == 0 ? 1 : $page;
        $start = ($page - 1) * $per_page;

        $prev = $page - 1;
        $next = $page + 1;
        $lastpage = ceil($total / $per_page);
        $lpm1 = $lastpage - 1;

        $pagination = "";
        if ($lastpage > 1) {
            $pagination .= "<ul class='pagination'>";
            // $pagination .= "<li class='details'>Page $page of $lastpage</li>";
            if ($lastpage < 7 + $adjacents * 2) {
                for ($counter = 1; $counter <= $lastpage; $counter++) {
                    if ($counter == $page) {
                        $pagination .= "<li><a class='current'>$counter</a></li>";
                    } else {
                        $pagination .= "<li><a href='{$url}$counter'>$counter</a></li>";
                    }
                }
            } elseif ($lastpage > 5 + $adjacents * 2) {
                if ($page < 1 + $adjacents * 2) {
                    for (
                        $counter = 1;
                        $counter < 4 + $adjacents * 2;
                        $counter++
                    ) {
                        if ($counter == $page) {
                            $pagination .= "<li><a class='current'>$counter</a></li>";
                        } else {
                            $pagination .= "<li><a href='{$url}$counter'>$counter</a></li>";
                        }
                    }
                    $pagination .= "<li class='dot'>...</li>";
                    $pagination .= "<li><a href='{$url}$lpm1'>$lpm1</a></li>";
                    $pagination .= "<li><a href='{$url}$lastpage'>$lastpage</a></li>";
                } elseif (
                    $lastpage - $adjacents * 2 > $page &&
                    $page > $adjacents * 2
                ) {
                    $pagination .= "<li><a href='{$url}1'>1</a></li>";
                    $pagination .= "<li><a href='{$url}2'>2</a></li>";
                    if ($page != 5) {
                        $pagination .= "<li class='dot'>...</li>";
                    }
                    for (
                        $counter = $page - $adjacents;
                        $counter <= $page + $adjacents;
                        $counter++
                    ) {
                        if ($counter == $page) {
                            $pagination .= "<li><a class='current'>$counter</a></li>";
                        } else {
                            $pagination .= "<li><a href='{$url}$counter'>$counter</a></li>";
                        }
                    }
                    $pagination .= "<li class='dot'>..</li>";
                    $pagination .= "<li><a href='{$url}$lpm1'>$lpm1</a></li>";
                    $pagination .= "<li><a href='{$url}$lastpage'>$lastpage</a></li>";
                } else {
                    $pagination .= "<li><a href='{$url}1'>1</a></li>";
                    $pagination .= "<li><a href='{$url}2'>2</a></li>";
                    $pagination .= "<li class='dot'>..</li>";

                    for (
                        $counter = $lastpage - (2 + $adjacents * 2);
                        $counter <= $lastpage;
                        $counter++
                    ) {
                        if ($counter == $page) {
                            $pagination .= "<li><a class='current'>$counter</a></li>";
                        } else {
                            $pagination .= "<li><a href='{$url}$counter'>$counter</a></li>";
                        }
                    }
                }
            }

            if ($page < $counter - 1) {
                // $pagination.= "<li><a href='{$url}$next'>Next</a></li>";
                // $pagination.= "<li><a href='{$url}$lastpage'>Last</a></li>";
            } else {
                // $pagination.= "<li><a class='current'>Next</a></li>";
                // $pagination.= "<li><a class='current'>Last</a></li>";
            }
            $pagination .= "</ul>\n";
        }
        return $pagination;
    }

    public static function loadmodules()
    {
        // Register all module here

      /*  $mod = [
            1 => [
                "id" => "User",
                "name" => "Administartor",
                "link" => "admin-listing.php",
                "has_child" => 1,
                "child" => [
                    1 => [
                        "name" => "Admin Listing",
                        "link" => "admin-listing.php",
                    ],
                    2 => [
                        "name" => "Admin Role Listing",
                        "link" => "role-listing.php",
                    ],
                ],
            ],
            2 => [
                "id" => "Menu",
                "name" => "Menu",
                "link" => "menu-listing.php",
                "has_child" => 1,
                "child" => [
                    1 => [
                        "name" => "Menu Listing",
                        "link" => "menu-listing.php",
                    ],
                ],
            ],
            3 => [
                "id" => "Article",
                "name" => "Articles",
                "link" => "article-listing.php",
                "has_child" => 1,
                "child" => [
                    1 => [
                        "name" => "Article Listing",
                        "link" => "article-listing.php",
                    ],
                    2 => [
                        "name" => "Article Category Listing",
                        "link" => "article-category-listing.php",
                    ],
                ],
            ],
            4 => [
                "id" => "Banner",
                "name" => "Banner",
                "link" => "banner-listing.php",
                "has_child" => 1,
                "child" => [
                    1 => [
                        "name" => "Banner Listing",
                        "link" => "banner-listing.php",
                    ],
                ],
            ],
        ];
*/
      	$mod = array( 1=>array('id' =>'User', 'name' =>'Administartor', 'link' =>'admin-listing.php', 'has_child' => 1, 'child' => array(1 => array('name'=>'Admin Listing', 'link' =>'admin-listing.php'),2 => array('name'=>'Admin Role Listing', 'link' =>'role-listing.php'))),
		
		2 => array('id' => 'Users', 'name' =>'Users', 'link' =>'user-listing.php', 'has_child' => 1, 'child' => array(1 => array('name'=>'Users Listing', 'link' =>'user-listing.php'),2 => array('name'=>'Register User Listing', 'link' =>'register-user-listing.php'))),
	
		
3 => array('id' => 'Quize', 'name' =>'Quize', 'link' =>'quize-listing.php', 'has_child' => 1, 'child' => array(1 => array('name'=>'Quize Listing', 'link' =>'quize-listing.php'),2 => array('name'=>'Quize Category Listing', 'link' =>'quize-category-listing.php'))),

4 => array('id' => 'Score', 'name' =>'Score', 'link' =>'score-listing.php', 'has_child' => 1, 'child' => array(1 => array('name'=>'Score Listing', 'link' =>'score-listing.php'),2 => array('name'=>'User Score Listing', 'link' =>'user-score-listing.php'))),

		);
			
			return $mod;
    }

    public static function module_list()
    {
        $arr = [];
        $mod = self::loadmodules();
        $j = 1;
        foreach ($mod as $key) {
            $arr[$j] = $key["id"];
            $j++;
        }
        return $arr;
    }

    public static function check_user_perm($table)
    {
        $uid = $_SESSION["ib_uid"];
        $connection = $_SESSION["conn"];
        $s = mysqli_query(
            $connection,
            "SELECT usertype FROM " . _DB_PREFIX . "users WHERE id =$uid "
        );
        $r = mysqli_fetch_row($s);
        $arr = []; //changes here
        if ($r[0] != null) {
            $s = mysqli_query(
                $connection,
                "SELECT perm_id FROM " .
                    _DB_PREFIX .
                    $table .
                    " WHERE role_id =$r[0] ORDER BY perm_id ASC"
            );
            //$s = Codelibrary :: get_table($table, 'role_id ='. $uid, 'perm_id');
            while ($r = mysqli_fetch_array($s)) {
                if (strlen($r["perm_id"]) == 3) {
                    $val = substr($r["perm_id"], 1);
                    $key = substr($r["perm_id"], 0, 1); //echo '<br /> k===='. $key  .' v==='. $val;
                } else {
                    $val = substr($r["perm_id"], 2);
                    $key = substr($r["perm_id"], 0, 2);
                }
                $arr[$key][] = $val;
                //echo '<br /> key===='. $key  .' val==='. $val;
            } // print_r($arr); die();
            return $arr;
        } else {
            return 0;
        }
    }

    public static function check_mod_perm($mod_id)
    {
        $uid = $_SESSION["ib_uid"];
        $connection = $_SESSION["conn"];
        $s = mysqli_query(
            $connection,
            "SELECT usertype FROM " . _DB_PREFIX . "users WHERE id =$uid "
        );
        $r = mysqli_fetch_row($s);
        $arr = [];
        if ($r[0] != null) {
            $s = mysqli_query(
                $connection,
                "SELECT perm_id FROM " .
                    _DB_PREFIX .
                    "role_perm WHERE role_id =$r[0] ORDER BY perm_id ASC"
            );
            while ($r = mysqli_fetch_array($s)) {
                if (strlen($r["perm_id"]) == 3) {
                    $val = substr($r["perm_id"], 1);
                    $key = substr($r["perm_id"], 0, 1);
                } else {
                    $val = substr($r["perm_id"], 2);
                    $key = substr($r["perm_id"], 0, 2);
                }

                if ((int) $key == (int) $mod_id) {
                    $arr[] = $val;
                }
            }
            return $arr;
        }
    }
}

?>
