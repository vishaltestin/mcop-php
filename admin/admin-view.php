<?php
ob_start();
require_once("include/class.login.inc.php");
$login = new Login('users');
if($login->isUserLoggedIn() != true) 
{    
header('location:index.php?not');
}

$obj_code = new Codelibrary();
$chk_class= $obj_code->call_to_class();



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
                    <h1 class="mt-4"><i class="fas fa-cogs me-2"></i>Administrative View</h1>
                    <span class="text-muted"><i class="fas fa-circle text-success me-2"
                            style="font-size: 8px;"></i>Online</span>
                </div>

                <!-- Statistics Cards -->
                <div class="row">
                    <div class="col-xl-3 col-md-6">
                        <div class="stat-card mb-4">
                            <i class="fas fa-file-alt"></i>
                            <h3 id="totalSubmissions">0</h3>
                            <p>Total Submissions</p>
                        </div>
                    </div>
                    <div class="col-xl-3 col-md-6">
                        <div class="stat-card mb-4">
                            <i class="fas fa-user-clock"></i>
                            <h3 id="pendingSubmissions">0</h3>
                            <p>Pending Review</p>
                        </div>
                    </div>
                    <div class="col-xl-3 col-md-6">
                        <div class="stat-card mb-4">
                            <i class="fas fa-user-check"></i>
                            <h3 id="assignedSubmissions">0</h3>
                            <p>Assigned to Experts</p>
                        </div>
                    </div>
                    <div class="col-xl-3 col-md-6">
                        <div class="stat-card mb-4">
                            <i class="fas fa-check-double"></i>
                            <h3 id="completedSubmissions">0</h3>
                            <p>Evaluations Completed</p>
                        </div>
                    </div>
                </div>

                <!-- Filters -->
                <div class="card filter-card mb-4">
                    <div class="card-body">
                        <h5 class="card-title"><i class="fas fa-filter me-2"></i>Filter Submissions</h5>
                        <div class="row g-3">
                            <div class="col-md-3">
                                <label class="form-label">State</label>
                                <select id="stateFilter" class="form-select">
                                    <option value="">All States</option>
                                    <option value="CA">California</option>
                                    <option value="NY">New York</option>
                                    <option value="TX">Texas</option>
                                    <option value="FL">Florida</option>
                                </select>
                            </div>
                            <div class="col-md-3">
                                <label class="form-label">Target</label>
                                <select id="targetFilter" class="form-select">
                                    <option value="">All Targets</option>
                                    <option value="urban">Urban Development</option>
                                    <option value="rural">Rural Development</option>
                                    <option value="coastal">Coastal Areas</option>
                                    <option value="mountain">Mountain Regions</option>
                                </select>
                            </div>
                            <div class="col-md-3">
                                <label class="form-label">Status</label>
                                <select id="statusFilter" class="form-select">
                                    <option value="">All Statuses</option>
                                    <option value="pending">Pending</option>
                                    <option value="assigned">Assigned</option>
                                    <option value="completed">Completed</option>
                                </select>
                            </div>
                            <div class="col-md-3 d-flex align-items-end">
                                <button id="resetFilters" class="btn btn-outline-secondary w-100">
                                    <i class="fas fa-redo"></i>Reset Filters
                                </button>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Submissions Table -->
                <div class="card mb-4">
                    <div class="card-header d-flex justify-content-between align-items-center">
                        <h5 class="mb-0"><i class="fas fa-list me-2"></i>All Submissions</h5>
                        <span class="badge bg-primary" id="submissionCount">0 submissions</span>
                    </div>
                    <div class="card-body">
                        <table id="submissionsTable" class="table table-hover">
                            <thead>
                                <tr>
                                    <th>Project ID</th>
                                    <th>Project Title</th>
                                    <th>State</th>
                                    <th>Target</th>
                                    <th>Submitted By</th>
                                    <th>Status</th>
                                    <th>Assigned Expert</th>
                                    <th>Final Score</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                <!-- Will be populated by JavaScript -->
                            </tbody>
                        </table>
                    </div>
                </div>

                <!-- Generate Expert Links -->
                <div class="card">
                    <div class="card-header">
                        <h5 class="mb-0"><i class="fas fa-link me-2"></i>Generate Expert Links</h5>
                    </div>
                    <div class="card-body">
                        <p class="card-text">Create evaluation links for experts. They will need to log in with their
                            email to access assigned submissions.</p>

                        <div class="row g-3">
                            <div class="col-md-6">
                                <label class="form-label">Select Expert</label>
                                <select id="expertSelect" class="form-select">
                                    <option value="">Choose an expert...</option>
                                    <option value="expert1">Dr. Emily Wilson</option>
                                    <option value="expert2">Dr. Michael Brown</option>
                                    <option value="expert3">Dr. Jennifer Lee</option>
                                    <option value="expert4">Dr. Robert Davis</option>
                                </select>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Expert Email</label>
                                <input type="email" id="expertEmail" class="form-control"
                                    placeholder="expert@example.com">
                            </div>
                        </div>

                        <div class="mt-3">
                            <button id="generateLinkBtn" class="btn btn-primary">
                                <i class="fas fa-plus me-2"></i>Generate Expert Link
                            </button>
                        </div>

                        <div id="generatedLink" class="mt-3" style="display: none;">
                            <label class="form-label">Generated Link</label>
                            <div class="input-group">
                                <input type="text" id="expertLink" class="form-control expert-link" readonly>
                                <button id="copyLinkBtn" class="btn btn-outline-secondary" type="button">
                                    <i class="fas fa-copy"></i>
                                </button>
                            </div>
                            <small class="form-text text-muted">Share this link with the expert. They will need to log
                                in with the provided email.</small>
                        </div>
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
                <div class="modal-body">
                    <form id="assignForm">
                        <div class="mb-3">
                            <label class="form-label">Project ID</label>
                            <input type="text" id="assignProjectId" class="form-control" readonly>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Project Title</label>
                            <input type="text" id="assignProjectTitle" class="form-control" readonly>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Select Expert</label>
                            <select id="assignExpertSelect" class="form-select" required>
                                <option value="">Choose an expert...</option>
                                <option value="expert1">Dr. Emily Wilson</option>
                                <option value="expert2">Dr. Michael Brown</option>
                                <option value="expert3">Dr. Jennifer Lee</option>
                                <option value="expert4">Dr. Robert Davis</option>
                            </select>
                        </div>
                    </form>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="button" id="confirmAssign" class="btn btn-primary">Assign Expert</button>
                </div>
            </div>
        </div>
    </div>

    <!-- View Evaluation Modal -->
    <div class="modal fade" id="viewEvaluationModal" tabindex="-1">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title"><i class="fas fa-clipboard-check me-2"></i>Evaluation Details</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div id="evaluationDetails">
                        <!-- Will be populated by JavaScript -->
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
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
    <script src="js/admin-view.js"></script>
</body>

</html>