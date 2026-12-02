<?php
ob_start();
error_reporting(1);
require_once("include/class.login.inc.php");
$login = new Login('users');
if(isset($_GET['logout']))
{
$login->doLogout();
//header("Location: index.php");
//exit;
}

//print_r($_SESSION);

if(isset($_GET['not']))
{
$login->doLogout();
//header("Location: index.php");
//exit;
}


if(isset($_SESSION['expire']) || isset($_SESSION['ib_sid']))
{
	if($login->isUserLoggedIn() == true) 
	{    
	header('location:dashboard.php');
	}
}



// variable declaration 

     $failure  = '';

	 $success = ''; 

// show negative messages

if($login->errors){

    foreach ($login->errors as $error) {

        $failure = $error;    

    }

}



// show positive messages

if($login->messages) {

    foreach ($login->messages as $message) {

       $success = $message;

    }

}

?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Project Evaluation System - Login</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.css" rel="stylesheet">
    <link href="css/login.css" rel="stylesheet">
	<script language="javascript">

function focus()
{
document.getElementById('username').focus();
}
function validate()
{
var username=document.getElementById('username').value;
var passwd=document.getElementById('passwd').value;
if(username=="")
{
alert("Please Enter Your User Name");
document.getElementById('username').focus();
return false
}
if(passwd=="")
{
alert("Please Enter Your Password");
document.getElementById('passwd').focus();
return false
}
}

</script>
</head>

<body>
    <div class="login-container">
        <div class="login-card">
            <div class="login-header">
                <div class="login-logo">
                    <i class="fas fa-project-diagram"></i>
                    <h1>MCOP Admin</h1>
                </div>
                <p class="login-subtitle">Sign in to access your Admin dashboard</p>
            </div>

           
			<form enctype="multipart/form-data" name="form" onSubmit="return validate()" id="form" method="post">
			
			 <?php
						if($failure)
						{ 
						?>
                        <img src="images/proc.gif" width="28" height="28" alt="After 2 Second page refresh here" title="After 2 Second page refresh here" /><span style="color:#FF0000"><?php  echo $failure;  ?></span>                        
                        <?php
							if(($_SESSION['loginpCount'] >= 5) || ($_SESSION['loginCount'] >= 10)) 
							{ 
							header( "refresh:2;url=index.php" );  
							}
							else 
							{ 
							header( "refresh:5;url=index.php" );  
							} 
					     }                        
if($success)
{
?>
<img src="images/proc.gif" width="28" height="28" alt="After 2 Second page refresh here" title="After 2 Second page refresh here" /><span style="color:#FF0000"><?php  echo $success;  ?></span>
<?php
header( "refresh:2;url=index.php" );  
}                        
  
if(isset($_GET['not']))
{
?>
<img src="images/proc.gif" width="28" height="28" alt="After 2 Second page refresh here" title="After 2 Second page refresh here" /><span style="color:#FF0000"> Access denied.</span>
<?php
header( "refresh:2;url=index.php" );
?>
<?php
}
?>			
			
                <div class="form-group">
                    <label for="email" class="form-label">Email Address</label>
                    <div class="input-with-icon">
                        <i class="fas fa-envelope"></i>
                        <input type="email" name="username" id="username" class="form-control" placeholder="Enter your email" required>
                    </div>
                    <div class="error-message">Please enter a valid email address</div>
                </div>

                <div class="form-group">
                    <label for="password" class="form-label">Password</label>
                    <div class="input-with-icon">
                        <i class="fas fa-lock"></i>
                        <input type="password" name="passwd" id="passwd" class="form-control" placeholder="Enter your password"
                            required>
                    </div>
                    <div class="error-message">Password is required</div>
                </div>

                <button type="submit" class="btn btn-primary" id="loginBtn" name="login">
                    <i class="fas fa-sign-in-alt"></i>
                    Sign In
                </button>
            </form>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.js"></script>
    <script src="js/login.js"></script>
</body>

</html>
