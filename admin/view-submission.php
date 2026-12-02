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

$reg = mysqli_query($obj_code->connection,"SELECT * FROM df_register WHERE id=".$_GET['id']); 
$num=mysqli_num_rows($reg);
$row = mysqli_fetch_array($reg);



$img = mysqli_query($obj_code->connection,"SELECT * FROM df_image WHERE u_id=".$_GET['id']); 
$num_img=mysqli_num_rows($img);

?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>View Project Submission - MCOP6</title>
    <meta name="description" content="View detailed project submission for MCOP6">

    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/@fancyapps/ui@5.0/dist/fancybox/fancybox.css" />
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    <link href="https://cdn.datatables.net/1.13.4/css/dataTables.bootstrap5.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.css" rel="stylesheet">

    <!-- Styles -->
    <link href="css/sidebar.css" rel="stylesheet">
    <link href="css/style.css" rel="stylesheet">
    <link rel="stylesheet" href="css/view-submission.css">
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
                    <h1 class="mt-4"><i class="fas fa-file-alt me-2"></i>Project Submission Details</h1>
                    <span class="text-muted"><i class="fas fa-circle text-success me-2"
                            style="font-size: 8px;"></i>Online</span>
                </div>

                <!-- Submission Header -->
                <div class="card mb-4">
                    <div class="card-body">
                        <div class="submission-header">
                            <div class="submission-meta">
                                <span class="submission-id">Submission ID: <strong><?=$row['id']?></strong></span>


                                <span class="submission-date">Submitted on: <strong><?=$row['cdate']?></strong></span>



                                <? if($row['status']==1){?> <span class="badge bg-warning">Pending Review</span>
                                <? } ?>

                                <? if($row['status']==3){?> <span class="badge bg-success">Completed Review</span>
                                <? } ?>

                                <? if($row['status']==2){?> <span class="badge bg-info">Assigned Review</span>
                                <? } ?>

                                <? if($row['status']==0){?> <span class="badge bg-warning">Reject Review</span>
                                <? } ?>






                            </div>
                            <div class="submission-actions">
                                <button class="btn btn-primary" onclick="downloadSubmission()">
                                    <i class="fas fa-download"></i> Download PDF
                                </button>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Submission Details -->
                <div id="submissionDetails" class="submission-details">

                    <!-- School & Contact Information -->
                    <section class="detail-section">
                        <div class="section-header-per">
                            <h3 class="section-title">
                                <i class="fas fa-school"></i>
                                School & Contact Information
                            </h3>
                        </div>

                        <div class="detail-grid">
                            <div class="detail-item">
                                <label>State</label>
                                <p><?=$row['state']?></p>
                            </div>
                            <div class="detail-item">
                                <label>School Name</label>
                                <p><?=$row['schoolName']?></p>
                            </div>
                            <div class="detail-item">
                                <label>Coordinating Teacher</label>
                                <p><?=$row['teacherName']?></p>
                            </div>
                            <div class="detail-item">
                                <label>Teacher Email</label>
                                <p><?=$row['teacherEmail']?></p>
                            </div>
                            <div class="detail-item">
                                <label>Teacher Contact</label>
                                <p><?=$row['teacherContact']?></p>
                            </div>
                            <div class="detail-item">
                                <label>School Email</label>
                                <p><?=$row['schoolEmail']?></p>
                            </div>
                        </div>
                    </section>

                    <!-- Student Team Information -->
                    <section class="detail-section">
                        <div class="section-header-per section-header-accent">
                            <h3 class="section-title">
                                <i class="fas fa-users"></i>
                                Student Team Information
                            </h3>
                        </div>

                        <div class="detail-grid">
                            <div class="detail-item">
                                <label>Number of Students</label>
                                <p><?=$row['studentCount']?></p>
                            </div>
                            <div class="detail-item full-width">
                                <label>Student Delegates</label>
                                <p><?=$row['studentDelegate1']?> and <?=$row['studentDelegate2']?></p>
                            </div>
                        </div>
                    </section>

                    <!-- Project Details -->
                    <section class="detail-section">
                        <div class="section-header-per">
                            <h3 class="section-title">
                                <i class="fas fa-project-diagram"></i>
                                Project Details
                            </h3>
                        </div>

                        <div class="detail-grid">
                            <div class="detail-item full-width">
                                <label>MCOP6 Target</label>
                                <p><?=$row['mcopTarget']?></p>
                            </div>
                            <div class="detail-item full-width">
                                <label>Video Link</label>
                                <p>
                                    <a href="<?=$row['videoLink']?>" target="_blank" id="videoLinkAnchor">View Project
                                        Video</a>
                                </p>
                            </div>
                        </div>
                    </section>

                    <!-- Project Report -->
                    <section class="detail-section">
                        <div class="section-header-per section-header-accent">
                            <h3 class="section-title">
                                <i class="fas fa-file-doc"></i>
                                Project Report
                            </h3>
                        </div>

                        <div class="file-preview-container">
                            <div class="file-preview">
                                <div class="file-icon">
                                    <i class="fas fa-file-doc"></i>
                                </div>
                                <div class="file-info">
                                    <h4><?=$row['reportFile']?></h4>
                                    <p class="file-type"> Document</p>
                                </div>
                                <div class="file-actions">
                                    <a href="../document/<?=$row['reportFile']?>" download>
                                        <button class="btn btn-outline">
                                            <i class="fas fa-download"></i> Download
                                        </button>
                                    </a>

                                    <a href="../document/<?=$row['reportFile']?>" target="_blank">
                                        <button class="btn btn-primary">
                                            <i class="fas fa-eye"></i> View
                                        </button>
                                    </a>
                                </div>
                            </div>
                        </div>
                    </section>

                    <!-- Action Plan File -->
                    <section class="detail-section">
                        <div class="section-header-per">
                            <h3 class="section-title">
                                <i class="fas fa-tasks"></i>
                                Action Plan
                            </h3>
                        </div>

                        <div class="file-preview-container">
                            <div class="file-preview">
                                <div class="file-icon">
                                    <i class="fas fa-file-chart-line"></i>
                                </div>
                                <div class="file-info">
                                    <h4><?=$row['actionPlanFile']?></h4>
                                    <p class="file-type">Document</p>
                                </div>
                                <div class="file-actions">
								 <a href="../document/<?=$row['actionPlanFile']?>" download>
                                    <button class="btn btn-outline">
                                        <i class="fas fa-download"></i> Download
                                    </button>
									</a>
									 <a href="../document/<?=$row['actionPlanFile']?>" target="_blank">
                                    <button class="btn btn-primary">
                                        <i class="fas fa-eye"></i> View
                                    </button>
									</a>
                                </div>
                            </div>
                        </div>
                    </section>

                    <!-- Project Photographs -->
                    <section class="detail-section">
                        <div class="section-header-per">
                            <h3 class="section-title">
                                <i class="fas fa-images"></i>
                                Project Photographs
                            </h3>
                        </div>

                        <div class="photos-grid">

                            <? while($row_img = mysqli_fetch_array($img)){?>
                            <div class="photo-item">
                                <img src="../image/<?=$row_img['image']?>" alt="" loading="lazy"
                                    data-fancybox="gallery" />
                                <div class="photo-overlay">

                                </div>
                            </div>
                            <? } ?>


                        </div>
                    </section>

                    <!-- Evaluation Status (for admin/expert view) -->
                    <section class="detail-section evaluation-section">
                        <div class="section-header-per">
                            <h3 class="section-title">
                                <i class="fas fa-clipboard-check"></i>
                                Evaluation Status
                            </h3>
                        </div>

                        <div class="evaluation-details">
                            <div class="evaluation-status">
                                <label>Current Status:</label>



                                <? if($row['status']==1){?> <span class="badge bg-warning">Pending </span>
                                <? } ?>

                                <? if($row['status']==3){?> <span class="badge bg-success">Completed </span>
                                <? } ?>

                                <? if($row['status']==2){?> <span class="badge bg-info">Assigned </span>
                                <? } ?>

                                <? if($row['status']==0){?> <span class="badge bg-warning">Reject </span>
                                <? } ?>


                            </div>
                            <div class="evaluation-score">
                                <label>Score:</label>
                                <span class="score-display">- <?=$row['score']?>/ 100</span>
                            </div>
                            <div class="evaluator-info">
                                <label>Assigned Evaluator:</label>
                                <span>
                                    <? if($row['expert']==""){?>Not assigned
                                    <? }else{?> <?=$row['expert_name']?>
                                    <? } ?>
                                </span>
                            </div>
                            <div class="evaluation-comments">
                                <label>Evaluator Comments:</label>
                                <p>
                                    <? if($row['comment']==""){?>No comments yet
                                    <? }else{?> <?=$row['comment']?>
                                    <? } ?>
                                </p>
                            </div>
                        </div>
                    </section>
                </div>
            </div>
        </div>
    </div>

    <!-- Photo Modal -->
    <div id="photoModal" class="photo-modal" style="display: none;">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="photoModalTitle">Team planting trees</h5>
                <button type="button" class="close" id="photoModalClose">&times;</button>
            </div>
            <div class="modal-body">
                <img id="modalPhoto" src="https://picsum.photos/400/300?random=1" alt="Team planting trees" />
                <div class="photo-navigation">
                    <button id="prevPhoto" disabled>
                        <i class="fas fa-chevron-left"></i>
                    </button>
                    <span id="photoCounter">1 of 4</span>
                    <button id="nextPhoto">
                        <i class="fas fa-chevron-right"></i>
                    </button>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://cdn.datatables.net/1.13.4/js/jquery.dataTables.min.js"></script>
    <script src="https://cdn.datatables.net/1.13.4/js/dataTables.bootstrap5.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/@fancyapps/ui@5.0/dist/fancybox/fancybox.umd.js"></script>
    <script src="js/main.js"></script>
    <script>
    // Simple JavaScript functions for basic interactivity
    function downloadSubmission() {
        alert('Downloading PDF report...');
    }

    function downloadFile(fileType) {
        if (fileType === 'report') {
            alert('Downloading project report...');
        }
    }

    function viewFile(fileType) {
        if (fileType === 'report') {
            window.open('#', '_blank');
        }
    }

    // Initialize Fancybox for image gallery
    Fancybox.bind("[data-fancybox]", {
        // Custom options
    });
    </script>
</body>

</html>