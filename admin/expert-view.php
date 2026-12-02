<?php
ob_start();
require_once("include/class.login.inc.php");
$login = new Login('users');
if($login->isUserLoggedIn() != true) 
{    
header('location:index.php?not');
}

if($_SESSION["usertype"]=='admin'){
header('location:dashboard.php');	
}

$obj_code = new Codelibrary();
$chk_class= $obj_code->call_to_class();


$uid=$_SESSION['ib_uid'];
$s = mysqli_query($obj_code->connection,"SELECT usertype,state FROM df_users WHERE id =$uid "); 
$r = mysqli_fetch_array($s);



$eu = mysqli_query($obj_code->connection,"SELECT usertype,name,id FROM df_users WHERE usertype ='expert' "); 

$reg_pending = mysqli_query($obj_code->connection,"SELECT * FROM df_register WHERE expert='".$uid."' and status=1"); 
$num_pending=mysqli_num_rows($reg_pending);


$reg_experts = mysqli_query($obj_code->connection,"SELECT * FROM df_register WHERE  expert='".$uid."' and status=2"); 
$num_experts=mysqli_num_rows($reg_experts);

$reg_completed = mysqli_query($obj_code->connection,"SELECT * FROM df_register WHERE  expert='".$uid."' and status=3"); 
$num_completed=mysqli_num_rows($reg_completed);


$reg = mysqli_query($obj_code->connection,"SELECT * FROM df_register WHERE  expert='".$uid."'  order by id DESC "); 
$num=mysqli_num_rows($reg);


?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Project Evaluation System - Expert View</title>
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
        <!-- Sidebar (same as dashboard) -->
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
            <!-- Top Navigation (same as dashboard) -->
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
                    <h1 class="mt-4"><i class="fas fa-user-check me-2"></i>My Assignments</h1>
                    <span class="role-badge">Expert Evaluator</span>
                </div>

                <!-- Statistics Cards -->
                <div class="row">
                    <div class="col-xl-3 col-md-6">
                        <div class="stat-card mb-4">
                            <i class="fas fa-clipboard-list"></i>
                            <h3 id="totalAssignments"><?=$num?></h3>
                            <p>Total Assignments</p>
                        </div>
                    </div>
                    <div class="col-xl-3 col-md-6">
                        <div class="stat-card mb-4">
                            <i class="fas fa-hourglass-half"></i>
                            <h3 id="pendingEvaluations"><?=$num_pending?></h3>
                            <p>Pending Evaluations</p>
                        </div>
                    </div>
                    <div class="col-xl-3 col-md-6">
                        <div class="stat-card mb-4">
                            <i class="fas fa-check-circle"></i>
                            <h3 id="completedEvaluations"><?=$num_experts?></h3>
                            <p>Completed Evaluations</p>
                        </div>
                    </div>
                    <div class="col-xl-3 col-md-6">
                        <div class="stat-card mb-4">
                            <i class="fas fa-chart-line"></i>
                            <h3 id="avgScore">0</h3>
                            <p>Average Score</p>
                        </div>
                    </div>
                </div>

                <div class="card mb-4">
                    <div class="card-header">
                        <h5 class="mb-0"><i class="fas fa-list me-2"></i>My Assigned Projects</h5>
                    </div>
                    <div class="card-body">
                        <table id="expertSubmissionsTable" class="table table-hover">
                            <thead>
                                <tr>
                                    <th>Project Target</th>
                                    <th>Submitted By</th>
                                    <th>Submission Date</th>
                                    <th>Status</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
							 <? while($row = mysqli_fetch_array($reg)){ ?>
                                <tr>
                                    <td><?=$row['mcopTarget']?></td>
                                    <td><?=$row['teacherName']?></td>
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
                                    <td class="d-flex flex-column gap-2">                                 
									    <a href="view-submission.php?id=<?=$row['id']?>"
                                            class="btn btn-sm btn-outline-info me-1">
                                            View
                                        </a>
										
										<a href="evaluation.php?id=<?=$row['id']?>" class="btn btn-sm btn-primary">
                                            Start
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
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://cdn.datatables.net/1.13.4/js/jquery.dataTables.min.js"></script>
    <script src="https://cdn.datatables.net/1.13.4/js/dataTables.bootstrap5.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.js"></script>
    <script src="js/main.js"></script>
    <script src="js/expert-view.js"></script>
</body>

</html>