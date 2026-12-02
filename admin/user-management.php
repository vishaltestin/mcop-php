<?php
ob_start();
require_once("include/class.login.inc.php");
$login = new Login('users');
if($login->isUserLoggedIn() != true) 
{    
header('location:index.php?not');
}

require_once("include/class.user.php");
$add_link='add-user.php';
$tablename ="users";
$order = "DESC";
$start='0';
$per_page='25';
$this_script = _SCRIPT_NAME;
$chkvalue="";
$cond = '';
$page=1;
$url ='user-management.php?page=';
$title = '';
$createdOn = '';


$obj_user = new Users($tablename);
$chk_class= $obj_user->call_to_class();
if(isset($_GET['page']) && $_GET['page']!='')
{
	$page=$_GET['page'];
}

if($page) 
{
	$start = ($page - 1) * $per_page; 
}

if(isset($_GET['Action']))
{	
	$obj_user->action($tablename);	
}

if(isset($_POST['search']))
{
@extract($_POST);
if($obj_user->is_get_back())
{ 

		if($title)
		{
		$cond .=  " AND ((name like  '%$title%' ))";
		}

		if($createdOn != '')
		{
		$createdOn = date("Y-m-d",strtotime($createdOn));
		$cond .= " AND substr(registerDate,1,10) = '". date("Y-m-d",strtotime($createdOn)) ."'";
		}



$_SESSION['users1'] = $cond;
}
}
if(isset($_POST['reset']))
{
$_SESSION['users1'] = '';	
}


$sqlfinal = $obj_user->get_all_record($order,$start,$per_page, $_SESSION['users1']);
$total = $obj_user->get_total_records($tablename, $_SESSION['users1']);
$sqllist= $obj_user->numRows($sqlfinal);
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Project Evaluation System - User Management</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    <link href="https://cdn.datatables.net/1.13.4/css/dataTables.bootstrap5.min.css" rel="stylesheet">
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
                    <h1 class="mt-4"><i class="fas fa-users me-2"></i>User Management</h1>
                    <div class="d-flex gap-2">
                        <span class="role-badge">System Administrator</span>
                        <a href="add-user.php" class="btn btn-primary" id="addUserBtn">
                            <i class="fas fa-plus me-2"></i>Add New User
                        </a>
                    </div>
                </div>

                <!-- Users Table -->
                <div class="card mb-4">
                    <div class="card-header d-flex justify-content-between align-items-center">
                        <h5 class="mb-0"><i class="fas fa-list me-2"></i>System Users</h5>
                        <div class="action-buttons">
                            <button class="btn btn-outline-primary btn-sm" id="exportBtn">
                                <i class="fas fa-download me-1"></i>Export
                            </button>
                            <button class="btn btn-outline-primary btn-sm" id="refreshBtn">
                                <i class="fas fa-sync-alt me-1"></i>Refresh
                            </button>
                        </div>
                    </div>
                    <div class="card-body">
					
					 <?php 

if($obj_user->notice=="success")

{

?><img src="images/proc.gif" width="28" height="28" alt="After 2 Second page refresh here" title="After 2 Second page refresh here" /> <?php echo $obj_user->msg; ?>

<?

header( "refresh:2;url=user-management.php" );

}

?>
					
					
					
                        <table id="usersTable" class="table table-hover" style="width:100%">
                            <thead>
                                <tr>
                                    <th>User</th>
                                    <th>Email</th>
									<th>Mobile</th>
                                    <th>Role</th>
                                    <th>Status</th>
                                    <th>Last Login</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                              
<?php
if($sqllist != 0)
{
$i=1;
while($rs=mysqli_fetch_array($sqlfinal))
{ 
@extract($rs);
?>
							  <tr>
                                    <td><?=ucfirst($name)?></td>
                                    <td><?=$email?></td>
									 <td><?=$mobile?></td>
                                    <td>
                                       
<? if($usertype=='admin'){?><span class="badge bg-dark">Administrator</span><? } ?>

<? if($usertype=='expert'){?><span class="badge bg-primary">Expert Evaluator</span><? } ?>
										
<? if($usertype=='submitter'){?><span class="badge bg-success">Project Submitter</span><? } ?>
										
										
										
										
										
                                    </td>
                                    <td>
									
									
									<? if($status=='1'){?>
                                        <span class="status-indicator status-active"></span>
                                        <span class="badge bg-success">Active</span>
										
									<? } ?>	
									<? if($status=='0'){?>
										<span class="status-indicator status-pending"></span>
                                        <span class="badge bg-warning">Pending</span>
										
										<? } ?>	
									<? if($status=='2'){?>
										
										 <span class="status-indicator status-inactive"></span>
                                        <span class="badge bg-danger">Inactive</span>
										<? } ?>	
										
                                    </td>
                                    <td><?=date_convert($registerDate)?></td>
                                    <td>
                                        <div class="action-buttons">
                                          

    										  <a href="add-user.php?id=<?php echo md5($rs['id']); ?>"
                                                class="btn btn-outline-primary btn-sm">
                                                <i class="fas fa-edit"></i>
                                            </a>
											
											
                                           <!-- <button class="btn btn-outline-primary btn-sm delete-btn"
                                                data-user="Emily Chen">
                                                <i class="fas fa-times"></i>
                                            </button>-->
											
											
                                         
											
											
                                        </div>
                                    </td>
                                </tr>
                              
<?
$i++;
}
}
?>  
							
							</tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://cdn.datatables.net/1.13.4/js/jquery.dataTables.min.js"></script>
    <script src="https://cdn.datatables.net/1.13.4/js/dataTables.bootstrap5.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script>
        $(document).ready(function () {
            // Initialize DataTable
            var table = $('#usersTable').DataTable({
                "pageLength": 10,
                "lengthMenu": [10, 25, 50, 100],
                "language": {
                    "search": "Search users:",
                    "lengthMenu": "Show _MENU_ entries",
                    "info": "Showing _START_ to _END_ of _TOTAL_ users",
                    "infoEmpty": "No users available",
                    "infoFiltered": "(filtered from _MAX_ total users)"
                },
                "columnDefs": [
                    { "orderable": false, "targets": [5] } // Disable sorting for actions column
                ]
            });

            // Refresh button
            $('#refreshBtn').on('click', function () {
                table.ajax.reload();
                Swal.fire({
                    icon: 'success',
                    title: 'Refreshed',
                    text: 'User list has been refreshed',
                    timer: 1500,
                    showConfirmButton: false
                });
            });

            // Export button
            $('#exportBtn').on('click', function () {
                Swal.fire({
                    title: 'Export Users',
                    text: 'Choose export format',
                    icon: 'question',
                    showCancelButton: true,
                    confirmButtonText: 'CSV',
                    cancelButtonText: 'Excel',
                    showDenyButton: true,
                    denyButtonText: 'PDF'
                }).then((result) => {
                    if (result.isConfirmed) {
                        // CSV export logic
                        Swal.fire('Exported!', 'Users exported as CSV', 'success');
                    } else if (result.isDenied) {
                        // PDF export logic
                        Swal.fire('Exported!', 'Users exported as PDF', 'success');
                    } else if (result.dismiss === Swal.DismissReason.cancel) {
                        // Excel export logic
                        Swal.fire('Exported!', 'Users exported as Excel', 'success');
                    }
                });
            });

            // Reset password button
            $('.reset-password-btn').on('click', function () {
                const userName = $(this).data('user');
                Swal.fire({
                    title: 'Reset Password?',
                    text: `Reset password for ${userName}? They will receive an email with instructions.`,
                    icon: 'question',
                    showCancelButton: true,
                    confirmButtonText: 'Yes, reset it!',
                    cancelButtonText: 'Cancel'
                }).then((result) => {
                    if (result.isConfirmed) {
                        Swal.fire('Password Reset!', `Password reset email sent to ${userName}`, 'success');
                    }
                });
            });

            // Activate/Deactivate buttons
            $('.activate-btn, .deactivate-btn').on('click', function () {
                const userName = $(this).data('user');
                const isActivate = $(this).hasClass('activate-btn');
                const action = isActivate ? 'activate' : 'deactivate';

                Swal.fire({
                    title: `${isActivate ? 'Activate' : 'Deactivate'} User?`,
                    text: `Are you sure you want to ${action} ${userName}?`,
                    icon: 'warning',
                    showCancelButton: true,
                    confirmButtonText: `Yes, ${action} it!`,
                    cancelButtonText: 'Cancel'
                }).then((result) => {
                    if (result.isConfirmed) {
                        Swal.fire(
                            `${isActivate ? 'Activated' : 'Deactivated'}!`,
                            `${userName} has been ${action}d successfully.`,
                            'success'
                        );
                    }
                });
            });

            // Delete button
            $('.delete-btn').on('click', function () {
                const userName = $(this).data('user');
                Swal.fire({
                    title: 'Delete User?',
                    text: `Are you sure you want to delete ${userName}? This action cannot be undone.`,
                    icon: 'warning',
                    showCancelButton: true,
                    confirmButtonColor: '#d33',
                    cancelButtonColor: '#3085d6',
                    confirmButtonText: 'Yes, delete it!',
                    cancelButtonText: 'Cancel'
                }).then((result) => {
                    if (result.isConfirmed) {
                        Swal.fire('Deleted!', `${userName} has been deleted.`, 'success');
                    }
                });
            });
        });
    </script>
</body>

</html>