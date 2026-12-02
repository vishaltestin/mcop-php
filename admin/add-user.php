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
if($id=='')
{
	if(isset($_POST['submit']))
	{
			//@extract($_POST);
			$obj_user->insert_user($_POST);
			unset($_POST);
			//header("Location:".$redirect_link);		
	}
}
else
{
	if(isset($_POST['submit']))
	{
	 @extract($_POST);
	 	$obj_user->update_user($_POST);
		unset($_POST);
	 	//header("Location:".$redirect_link);
	}
}

$row_edit = $obj_user->getrecordtoedit($id, $tablename);
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Project Evaluation System - Add User</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <link href="css/sidebar.css" rel="stylesheet">
    <link href="css/style.css" rel="stylesheet">
</head>

<body>
    <div class="d-flex" id="wrapper">
        <!-- Sidebar -->
        <div class="bg-white" id="sidebar-wrapper">
            <div class="sidebar-heading text-center py-4">
                <i class="fas fa-project-diagram text-primary me-2"></i>
                <span class="fw-bold">Evaluation System</span>
            </div>
            <div class="list-group list-group-flush my-3">
             <? include("left.php"); ?>
            </div>
        </div>

        <!-- Page Content -->
        <div id="page-content-wrapper">
            <!-- Top Navigation -->
            <nav class="navbar navbar-expand-lg navbar-light bg-white border-bottom">
                <div class="container-fluid">
                    <button class="btn btn-primary" id="menu-toggle">
                        <i class="fas fa-bars"></i>
                    </button>
                    <div class="navbar-nav ms-auto">
                         <div class="nav-item dropdown">
                            <? include("top.php"); ?>
                        </div>
                    </div>
                </div>
            </nav>

            <!-- Main Content -->
            <div class="container-fluid px-4">
                <div class="d-flex justify-content-between align-items-center mt-4 mb-4">
                    <h1 class="mt-4">
                        <i class="fas fa-user-plus me-2" id="page-icon"></i>
                        <span id="page-title">Add New User</span>
                    </h1>
                    <span class="role-badge">System Administrator</span>
                </div>

                <!-- User Form -->
                <div class="card">
                    <div class="card-header">
                        <h5 class="mb-0">
                            <i class="fas fa-user-circle me-2"></i>
                            <span id="form-title">User Information</span>
                        </h5>
                    </div>
                    <div class="card-body">
					
					
					<?php 

if($obj_user->notice=="success")

{

?>



<div class="alert alert-info">

											<button type="button" class="close" data-dismiss="alert">

												<i class="ace-icon fa fa-times"></i>

											</button>

										<img src="images/proc.gif" width="28" height="28" alt="After 2 Second page refresh here" title="After 2 Second page refresh here" />	<strong>Heads up!</strong>



											 <?php echo $obj_user->msg; ?>

											<br />

										</div>

                                        

                                        

                                        

<?php

header( "refresh:2;url=user-management.php" );

}

?>
					
                        <form  action="" method="post" id="register-form" >
                            <input type="hidden" id="userId" name="userId">

                            <div class="row">
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label class="form-label">Name <span class="text-danger">*</span></label>
                                        <input type="text" class="form-control" name="name" id="name" required autocomplete="off" value="<?php echo $row_edit['name'];  ?>">
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label class="form-label">Email Address <span
                                                class="text-danger">*</span></label>
                                        <input type="email" class="form-control" name="email" id="email" required autocomplete="off" value="<?php echo $row_edit['email'];  ?>">
                                    </div>
                                </div>
                            </div>

                            <div class="row">
                                  <div class="col-md-6">
                                    <div class="mb-3">
                                        <label class="form-label">Phone Number</label>
                                        <input type="tel" class="form-control" id="mobile" name="mobile" required autocomplete="off" value="<?php echo $row_edit['mobile'];  ?>">
                                    </div>
                                </div>
								
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label class="form-label">State</label>
<?
$a=$row_edit['state'];
$b = explode(', ' , $a); 
?> 
                                        <select class="form-select" id="state" multiple name="state[]" >
										
                                           <option value="">Select State</option>

<option value="Andaman And Nicobar Islands" <? foreach($b as $val_rcg){if($val_rcg=="Andaman And Nicobar Islands") echo "selected";} ?>>Andaman And Nicobar Islands</option>

<option value="Andhra Pradesh" <? foreach($b as $val_rcg){if($val_rcg=='Andhra Pradesh') echo "selected";} ?> >Andhra Pradesh</option>

<option value="Arunachal Pradesh" <? foreach($b as $val_rcg){if($val_rcg=='Arunachal Pradesh') echo "selected";} ?> >Arunachal Pradesh</option>

<option value="Assam" <? foreach($b as $val_rcg){if($val_rcg=='Assam') echo "selected";} ?> >Assam</option>

<option value="Bihar" <? foreach($b as $val_rcg){if($val_rcg=='Bihar') echo "selected";} ?> >Bihar</option>

<option value="Chandigarh" <? foreach($b as $val_rcg){if($val_rcg=='Chandigarh') echo "selected";} ?> >Chandigarh</option>

<option value="Chhattisgarh" <? foreach($b as $val_rcg){if($val_rcg=='Chhattisgarh') echo "selected";} ?> >Chhattisgarh</option>

<option value="Dadra And Nagar Haveli" <? foreach($b as $val_rcg){if($val_rcg=='Dadra And Nagar Haveli') echo "selected";} ?> >Dadra And Nagar Haveli</option>

<option value="Daman And Diu" <? foreach($b as $val_rcg){if($val_rcg=='Daman And Diu') echo "selected";} ?> >Daman And Diu</option>

<option value="Delhi" <? foreach($b as $val_rcg){if($val_rcg=='Delhi') echo "selected";} ?> >Delhi</option>

<option value="Goa" <? foreach($b as $val_rcg){if($val_rcg=='Goa') echo "selected";} ?> >Goa</option>

<option value="Gujarat" <? foreach($b as $val_rcg){if($val_rcg=='Gujarat') echo "selected";} ?> >Gujarat</option>

<option value="Haryana" <? foreach($b as $val_rcg){if($val_rcg=='Haryana') echo "selected";} ?> >Haryana</option>

<option value="Himachal Pradesh" <? foreach($b as $val_rcg){if($val_rcg=='Himachal Pradesh') echo "selected";} ?> >Himachal Pradesh</option>

<option value="Jammu And Kashmir" <? foreach($b as $val_rcg){if($val_rcg=='Jammu And Kashmir') echo "selected";} ?> >Jammu And Kashmir</option>

<option value="Jharkhand" <? foreach($b as $val_rcg){if($val_rcg=='Jharkhand') echo "selected";} ?> >Jharkhand</option>

<option value="Karnataka" <? foreach($b as $val_rcg){if($val_rcg=='Karnataka') echo "selected";} ?> >Karnataka</option>

<option value="Kerala" <? foreach($b as $val_rcg){if($val_rcg=='Kerala') echo "selected";} ?> >Kerala</option>

<option value="Ladakh"  <? foreach($b as $val_rcg){if($val_rcg=='Ladakh') echo "selected";} ?>  >Ladakh</option>

<option value="Lakshadweep" <? foreach($b as $val_rcg){if($val_rcg=='Lakshadweep') echo "selected";} ?> >Lakshadweep</option>

<option value="Madhya Pradesh" <? foreach($b as $val_rcg){if($val_rcg=='Madhya Pradesh') echo "selected";} ?> >Madhya Pradesh</option>

<option value="Maharashtra" <? foreach($b as $val_rcg){if($val_rcg=='Maharashtra') echo "selected";} ?> >Maharashtra</option>

<option value="Manipur" <? foreach($b as $val_rcg){if($val_rcg=='Manipur') echo "selected";} ?> >Manipur</option>

<option value="Meghalaya" <? foreach($b as $val_rcg){if($val_rcg=='Meghalaya') echo "selected";} ?> >Meghalaya</option>

<option value="Mizoram" <? foreach($b as $val_rcg){if($val_rcg=='Mizoram') echo "selected";} ?> >Mizoram</option>

<option value="Nagaland" <? foreach($b as $val_rcg){if($val_rcg=='Nagaland') echo "selected";} ?> >Nagaland</option>

<option value="Odisha" <? foreach($b as $val_rcg){if($val_rcg=='Odisha') echo "selected";} ?> >Odisha</option>

<option value="Pondicherry" <? foreach($b as $val_rcg){if($val_rcg=='Pondicherry') echo "selected";} ?> >Pondicherry</option>

<option value="Punjab" <? foreach($b as $val_rcg){if($val_rcg=='Punjab') echo "selected";} ?> >Punjab</option>

<option value="Rajasthan" <? foreach($b as $val_rcg){if($val_rcg=='Rajasthan') echo "selected";} ?> >Rajasthan</option>

<option value="Sikkim" <? foreach($b as $val_rcg){if($val_rcg=='Sikkim') echo "selected";} ?> >Sikkim</option>

<option value="Tamil Nadu" <? foreach($b as $val_rcg){if($val_rcg=='Tamil Nadu') echo "selected";} ?> >Tamil Nadu</option>

<option value="Telangana" <? foreach($b as $val_rcg){if($val_rcg=='Telangana') echo "selected";} ?> >Telangana</option>

<option value="Tripura" <? foreach($b as $val_rcg){if($val_rcg=='Tripura') echo "selected";} ?> >Tripura</option>

<option value="Uttar Pradesh" <? foreach($b as $val_rcg){if($val_rcg=='Uttar Pradesh') echo "selected";} ?> >Uttar Pradesh</option>

<option value="Uttarakhand" <? foreach($b as $val_rcg){if($val_rcg=='Uttarakhand') echo "selected";} ?> >Uttarakhand</option>

<option value="West Bengal" <? foreach($b as $val_rcg){if($val_rcg=='West Bengal') echo "selected";} ?> >West Bengal</option>
                                        </select>
                                    </div>
                                </div>
                            </div>

                            <div class="row">
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label class="form-label">Role <span class="text-danger">*</span></label>
                                        <select class="form-select" id="usertype" name="usertype" required>
                                            <option value="">Select Role</option>
                                            <option value="admin"  <?php if('admin'==$row_edit['usertype']){ echo "selected"; } ?>>Administrator</option>
                                            <option value="expert" <?php if('expert'==$row_edit['usertype']){ echo "selected"; } ?>>Expert Evaluator</option>
                                            <option value="submitter" <?php if('submitter'==$row_edit['usertype']){ echo "selected"; } ?>>Project Submitter</option>
                                        </select>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label class="form-label">Status <span class="text-danger">*</span></label>
                                        <select class="form-select" id="status" name="status" required>
                                            <option value="1" <?php if(1==$row_edit['status']){ echo "selected"; } ?>>Active</option>
                                            <option value="0" <?php if(0==$row_edit['status']){ echo "selected"; } ?>>Inactive</option>
                                            <option value="2" <?php if(2==$row_edit['status']){ echo "selected"; } ?>>Pending</option>
                                        </select>
                                    </div>
                                </div>
                            </div>

                            <div class="mb-3">
                                <label class="form-label">Department/Organization</label>
                                <input type="text" class="form-control" id="organization" name="organization" autocomplete="off" value="<?php echo $row_edit['organization'];  ?>">
                            </div>

                            <div class="mb-3">
                                <label class="form-label">Specialization/Expertise</label>
                                <textarea class="form-control" id="expertise" name="expertise" rows="3"
                                    placeholder="For expert evaluators, list areas of expertise..."><?php echo $row_edit['expertise'];  ?></textarea>
                            </div>

                            <!-- Password Section (only show for new users) -->
                            <div id="passwordSection">
                                <div class="row">
                                    <div class="col-md-6">
                                        <div class="mb-3">
                                            <label class="form-label">Password <span
                                                    class="text-danger">*</span></label>
                                            <input type="password" class="form-control" name="password" id="password"  required autocomplete="off">
                                            <div class="form-text">Minimum 8 characters with uppercase, lowercase, and
                                                number</div>
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="mb-3">
                                            <label class="form-label">Confirm Password <span
                                                    class="text-danger">*</span></label>
                                            <input type="password" class="form-control" name="c_password" id="c_password" required autocomplete="off">
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- Reset Password Section (only show for existing users) -->
                            <div id="resetPasswordSection" style="display: none;">
                                <div class="alert alert-info">
                                    <i class="fas fa-info-circle me-2"></i>
                                    To reset this user's password, use the button below.
                                </div>
                                <button type="button" class="btn btn-outline-warning" id="resetPasswordBtn">
                                    <i class="fas fa-key me-2"></i>Reset Password
                                </button>
                            </div>

                            <div class="d-flex justify-content-between mt-5">
                                <div class="action-buttons">
								
								<input type="hidden" name="id" id="id" value="<?php echo $id; ?>" />
								
								
                                    <button type="button" class="btn btn-outline-danger me-2" id="deleteBtn"
                                        style="display: none;">
                                        <i class="fas fa-trash me-2"></i>Delete User
                                    </button>
                                    <button type="submit" class="btn btn-primary" name="submit">
                                        <i class="fas fa-save me-2"></i>
                                        <span id="submit-text">Create User</span>
                                    </button>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Reset Password Modal -->
    <div class="modal fade" id="resetPasswordModal" tabindex="-1">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title"><i class="fas fa-key me-2"></i>Reset Password</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <p>Are you sure you want to reset the password for <strong id="resetUserName"></strong>?</p>
                    <div class="mb-3">
                        <label class="form-label">New Password</label>
                        <input type="password" class="form-control" id="newPassword" placeholder="Enter new password">
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Confirm New Password</label>
                        <input type="password" class="form-control" id="confirmNewPassword"
                            placeholder="Confirm new password">
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="button" class="btn btn-primary" id="confirmResetBtn">Reset Password</button>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

</body>

</html>