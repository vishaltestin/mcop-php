<?php
ob_start();
require_once("include/class.login.inc.php");
$login = new Login('users');
if($login->isUserLoggedIn() != true) 
{    
header('location:index.php?not');
}
if($_SESSION["usertype"]=='expert'){
header('location:expert-view.php');	
}
$obj_code = new Codelibrary();
$chk_class= $obj_code->call_to_class();
$active='Dashboard';


$uid=$_SESSION['ib_uid'];
$s = mysqli_query($obj_code->connection,"SELECT usertype,state FROM df_users WHERE id =$uid "); 
$r = mysqli_fetch_array($s);



$eu = mysqli_query($obj_code->connection,"SELECT usertype,name,id FROM df_users WHERE usertype ='expert' "); 

$reg_pending = mysqli_query($obj_code->connection,"SELECT * FROM df_register WHERE status=1"); 
$num_pending=mysqli_num_rows($reg_pending);


$reg_experts = mysqli_query($obj_code->connection,"SELECT * FROM df_register WHERE status=2"); 
$num_experts=mysqli_num_rows($reg_experts);

$reg_completed = mysqli_query($obj_code->connection,"SELECT * FROM df_register WHERE status=3"); 
$num_completed=mysqli_num_rows($reg_completed);


$reg = mysqli_query($obj_code->connection,"SELECT * FROM df_register WHERE 1=1 order by id DESC "); 
$num=mysqli_num_rows($reg);

$cond= "";

if(isset($_POST['ExportExcel']))
{
@extract($_POST);

if($state!='')
{
$cond .= " and state ='".$state."'"; 
}

if($status!='')
{
$cond .= " and status ='".$status."'"; 
}

$sql = "SELECT `state`, `schoolName`, `teacherName`, `teacherEmail`, `teacherContact`, `schoolEmail`, `studentCount`, `studentDelegate1`, `studentDelegate2`, `mcopTarget`, `videoLink`, `reportFile`, `actionPlanFile`, `score`, `expert_name`, `comment`, `assign_date`, `cdate` FROM df_register WHERE 1=1 $cond order by id DESC";


$query = mysqli_query($obj_code->connection,$sql);



$csv_output.='State'."\t";
$csv_output.='SchoolName'."\t"; 
$csv_output.='TeacherName'."\t";	
$csv_output.='TeacherEmail'."\t";
$csv_output.='TeacherContact'."\t";
$csv_output.='SchoolEmail'."\t";
$csv_output.='StudentCount'."\t";
$csv_output.='StudentDelegate 1'."\t";	
$csv_output.='StudentDelegate 2'."\t";
$csv_output.='McopTarget'."\t";
$csv_output.='VideoLink'."\t"; 
$csv_output.='ReportFile'."\t";	
$csv_output.='ActionPlanFile'."\t";
$csv_output.='Score'."\t";
$csv_output.='Expert Name'."\t";
$csv_output.='Comment'."\t";
$csv_output.='Assign Date'."\t";	
$csv_output.='Date'."\t";			

while($row = mysqli_fetch_row($query)){
			
				$line = '';
				
				foreach($row as $value) {
					if ((!isset($value)) OR ($value == "")) {
					
						$value = "\t"; 
						
											
					} else {
						$value = str_replace('"', '""', $value);
						$value = '"' . $value . '"' . "\t"; 
						
						
					}
					$line .= $value;
				}
				
				$data .= trim($line)."\n";
				
			}
			$data = str_replace("\r","",$data);
				



            header("Content-Type: application/vnd.ms-excel");
			header("Content-Disposition: attachment; filename=Registration.xls");
			header("Pragma: no-cache");
			header("Expires: 0");
			print $csv_output."\n".$data;		
			
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Project Evaluation System - Administrative View</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    <link href="https://cdn.datatables.net/1.13.4/css/dataTables.bootstrap5.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.css" rel="stylesheet">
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
                    <h1 class="mt-4"><i class="fas fa-cogs me-2"></i>All Registration</h1>
                    <span class="text-muted"><i class="fas fa-circle text-success me-2"
                            style="font-size: 8px;"></i>Online</span>
                </div>

                <!-- Statistics Cards -->
                <div class="row">
                    <div class="col-xl-3 col-md-6">
                        <div class="stat-card mb-4">
                            <i class="fas fa-file-alt"></i>
                            <h3 id="totalSubmissions1"><?=$num?></h3>
                            <p>Total Submissions</p>
                        </div>
                    </div>
                    <div class="col-xl-3 col-md-6">
                        <div class="stat-card mb-4">
                            <i class="fas fa-user-clock"></i>
                            <h3 id="pendingSubmissions1"><?=$num_pending?></h3>
                            <p>Pending Review</p>
                        </div>
                    </div>
                    <div class="col-xl-3 col-md-6">
                        <div class="stat-card mb-4">
                            <i class="fas fa-user-check"></i>
                            <h3 id="assignedSubmissions1"><?=$num_experts?></h3>
                            <p>Assigned to Experts</p>
                        </div>
                    </div>
                    <div class="col-xl-3 col-md-6">
                        <div class="stat-card mb-4">
                            <i class="fas fa-check-double"></i>
                            <h3 id="completedSubmissions1"><?=$num_completed?></h3>
                            <p>Evaluations Completed</p>
                        </div>
                    </div>
                </div>

                <!-- Filters -->
                <div class="card filter-card mb-4">
                    <div class="card-body">
                        <h5 class="card-title"><i class="fas fa-filter me-2"></i>Filter Submissions</h5>
                        <div class="row g-3">
                           
 <form  action="" method="post" id="form" >
						   <div class="col-md-3">
                                <label class="form-label">State</label>
                                <select id="stateFilter" name="state" class="form-select">
                                    <option value="">All States</option>
                                    <option value="Andhra Pradesh">Andhra Pradesh</option>
                                    <option value="Arunachal Pradesh">Arunachal Pradesh</option>
                                    <option value="Assam">Assam</option>
                                    <option value="Bihar">Bihar</option>
                                    <option value="Chhattisgarh">Chhattisgarh</option>
                                    <option value="Goa">Goa</option>
                                    <option value="Gujarat">Gujarat</option>
                                    <option value="Haryana">Haryana</option>
                                    <option value="Himachal Pradesh">Himachal Pradesh</option>
                                    <option value="Jharkhand">Jharkhand</option>
                                    <option value="Karnataka">Karnataka</option>
                                    <option value="Kerala">Kerala</option>
                                    <option value="Madhya Pradesh">Madhya Pradesh</option>
                                    <option value="Maharashtra">Maharashtra</option>
                                    <option value="Manipur">Manipur</option>
                                    <option value="Meghalaya">Meghalaya</option>
                                    <option value="Mizoram">Mizoram</option>
                                    <option value="Nagaland">Nagaland</option>
                                    <option value="Odisha">Odisha</option>
                                    <option value="Punjab">Punjab</option>
                                    <option value="Rajasthan">Rajasthan</option>
                                    <option value="Sikkim">Sikkim</option>
                                    <option value="Tamil Nadu">Tamil Nadu</option>
                                    <option value="Telangana">Telangana</option>
                                    <option value="Tripura">Tripura</option>
                                    <option value="Uttar Pradesh">Uttar Pradesh</option>
                                    <option value="Uttarakhand">Uttarakhand</option>
                                    <option value="West Bengal">West Bengal</option>
                                    <option value="Andaman and Nicobar Islands">Andaman and Nicobar Islands</option>
                                    <option value="Chandigarh">Chandigarh</option>
                                    <option value="Dadra and Nagar Haveli and Daman and Diu">Dadra and Nagar Haveli and Daman and Diu</option>
                                    <option value="Delhi">Delhi</option>
                                    <option value="Jammu and Kashmir">Jammu and Kashmir</option>
                                    <option value="Ladakh">Ladakh</option>
                                    <option value="Lakshadweep">Lakshadweep</option>
                                    <option value="Puducherry">Puducherry</option>
                                </select>
                            </div>
                            <div class="col-md-3">
                                <label class="form-label">Status</label>
                                <select id="statusFilter" name="status" class="form-select">
                                    <option value="">All Statuses</option>
                                    <option value="1">Pending</option>
                                    <option value="2">Assigned</option>
                                    <option value="3">Completed</option>
                                    <option value="0">Reject</option>
                                </select>
                            </div>
                           
                            <div class="col-md-3">
                                <label class="form-label">Export</label>
                                <button id="exportDataBtnx" class="btn btn-success w-100" type="submit" name="ExportExcel">
                                    <i class="fas fa-file-export me-2"></i>Export Filtered Data
                                </button>
                            </div>
							</form>
                        </div>
                    </div>
                </div>


                <!-- Submissions Table -->
                <div class="card mb-4">
                    <div class="card-header d-flex justify-content-between align-items-center">
                        <h5 class="mb-0"><i class="fas fa-list me-2"></i>All Submissions</h5>
                        <span class="badge bg-primary" id="submissionCount"><?=$num?> submissions</span>
                    </div>
                    <div class="card-body">
                        <table id="submissionsTablex" class="table table-hover">
                            <thead>
                                <tr>
                                    <th>State</th>
                                    <th>School</th>
                                    <th>Submitted By</th>
                                    <th>Email</th>
                                    <th>Submission Date</th>
                                    <th>Status</th>
                                    <th>Assigned Expert</th>
                                    <th>Assigned Date</th>
                                    <th>Final Score</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>

                                <? while($row = mysqli_fetch_array($reg)){ ?>


                                <tr>
                                    <td><?=$row['state']?></td>
                                    <td><?=$row['schoolName']?></td>
                                    <td><?=$row['teacherName']?></td>
                                    <td><?=$row['teacherEmail']?></td>
                                    <td><?=$row['cdate']?></td>
                                    <td>


                                        <? if($row['status']==1){?> <span class="badge bg-warning">Pending</span>
                                        <? } ?>

                                        <? if($row['status']==3){?> <span class="badge bg-success">Completed</span>
                                        <? } ?>

                                        <? if($row['status']==2){?> <span class="badge bg-info">Assigned</span>
                                        <? } ?>

                                        <? if($row['status']==0){?> <span class="badge bg-warning">Reject</span>
                                        <? } ?>

                                    </td>
                                    <td><?=$row['expert_name']?></td>
                                    <td><?=$row['assign_date']?></td>
                                    <td><?=$row['score']?></td>
                                    <td class="d-flex flex-column gap-2">


                                        <? if($row['status']==1){?>
                                        <a href="#" class="btn btn-sm btn-primary assign-btn" data-id="<?=$row['id']?>"
                                            data-target="<?=$row['mcopTarget']?>">
                                            <i class="fas fa-user-plus"></i> Assign Project
                                        </a>
                                        <? } ?>
                                        <? if($row['status']==2){?> <a href="#"
                                            class="btn btn-sm btn-outline-primary reassign-btn"
                                            data-id="<?=$row['id']?>" data-target="<?=$row['mcopTarget']?>">
                                            <i class="fas fa-sync"></i> Reassign
                                        </a>
                                        <? } ?>

                                        <a href="view-submission.php?id=<?=$row['id']?>"
                                            class="btn btn-sm btn-outline-info ms-1">
                                            <i class="fas fa-eye"></i> View Details
                                        </a>
                                    </td>
                                </tr>


                                <? } ?>

                            </tbody>
                        </table>
                    </div>
                </div>


            </div>
        </div>
    </div>

    <!-- Assign Expert Modal -->
    <div class="modal fade" id="assignModal" tabindex="-1">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title"><i class="fas fa-user-plus me-2"></i>Assign Expert</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>

                <form id="assignForm" method="post" enctype="multipart/form-data">
                    <div class="modal-body">
                        <div class="mb-3">
                            <input type="text" id="assignProjectId" class="form-control" readonly hidden>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Project Target</label>
                            <input type="text" id="assignProjectTarget" class="form-control" readonly>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Select Expert</label>
                            <select id="assignExpertSelect" class="form-select" required>
                                <option value="">Choose an expert...</option>

                                <? while($euser = mysqli_fetch_array($eu)){?>
                                <option value="<?=$euser['id']?>"><?=$euser['name']?></option>
                                <? } ?>

                            </select>
                            <input type="hidden" name="action" id="assignProjectId">
                        </div>

                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                        <button type="button" id="confirmAssign" class="btn btn-primary">Assign Expert</button>
                    </div>

                </form>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://cdn.datatables.net/1.13.4/js/jquery.dataTables.min.js"></script>
    <script src="https://cdn.datatables.net/1.13.4/js/dataTables.bootstrap5.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.js"></script>
    <!-- Add jsPDF library to your head section -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf/2.5.1/jspdf.umd.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf-autotable/3.5.28/jspdf.plugin.autotable.min.js"></script>
    <script src="js/main.js"></script>
    <script src="js/admin-view.js"></script>
</body>

</html>