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

    if(isset($_POST['Submit']))
	{
		
@extract($_POST);
$indate = date('Y-m-d');


$sqls="UPDATE `df_register` SET `score` = '$grandTotals', `comment` = '$evaluatorComments' WHERE `df_register`.`id` =".$_GET['id'];
$results =$obj_code->execute_query($sqls);

$sql="INSERT INTO `df_point`(`reg_id`, `organization_writeup_point`, `organization_evidence_point`, `summary_point`, `target_writeup_point`, `target_evidence_point`, `action_writeup_point`, `action_evidence_point`, `activities_writeup_point`, `activities_evidence_point`, `outcomes_writeup_point`, `outcomes_evidence_point`, `challenges_writeup_point`, `challenges_evidence_point`, `conclusion_point`, `grandTotal`, `evaluatorComments`, `status`, `cdate`) 
VALUES 
('".$_GET['id']."','$organization_writeup_point','$organization_evidence_point','$summary_point','$target_writeup_point','$target_evidence_point','$action_writeup_point','$action_evidence_point','$activities_writeup_point','$activities_evidence_point','$outcomes_writeup_point','$outcomes_evidence_point','$challenges_writeup_point','$challenges_evidence_point','$conclusion_point','$grandTotals','$evaluatorComments','1','$indate')";

$result =$obj_code->execute_query($sql);

header('location:expert-view.php');
	}

?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Project Evaluation System - Evaluate Project</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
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
                    <h1 class="mt-4"><i class="fas fa-clipboard-check me-2"></i>Evaluate Project</h1>
                    <span class="role-badge">Expert Evaluator</span>
                </div>

                <div id="evaluationForm">
				
				 <form id="form" name="form" method="post" enctype="multipart/form-data">
				 
                    <div class="card">
                        <div class="card-header d-flex justify-content-between align-items-center">
                            <h4 class="mb-0"><i class="fas fa-clipboard-check"></i>Evaluate Project: <span
                                    id="projectTitle">Sample Project Title</span></h4>
                            <span class="badge bg-light text-dark">ID: <span id="projectId">12345</span></span>
                        </div>
                        <div class="card-body">
                            <div class="alert alert-info">
                                <i class="fas fa-info-circle me-2"></i>
                                Please evaluate this project based on the rubric criteria below. Provide scores and
                                comments for each section.
                            </div>

                            <div id="rubricSections">
                                <!-- Section 1 -->
                                <div class="evaluation-section">
                                    <h5>1. Organization & Presentation</h5>
                                    <p class="text-muted"><strong>Criteria: Structure, clarity, and visual appeal</strong></p>
                                    <p>Report is well-organized and visually coherent. Includes: cover page (title, target, team/school details, date, logo), table of contents (logical, page numbers), list of acronyms (accurate). Layout and design enhance readability and professionalism.</p>
                                    <div class="row g-3 align-items-center">
                                        <div class="col-md-4">
                                            <label class="form-label">Write-up Points (0-7)</label>
                                            <input type="number" class="form-control score-input writeup-score" name="organization_writeup_point" id="organization_writeup_point" data-section="1" min="0" max="7" value="0">
                                        </div>
                                        <div class="col-md-4">
                                            <label class="form-label">Evidence Points (0-3)</label>
                                            <input type="number" class="form-control score-input evidence-score" name="organization_evidence_point" id="organization_evidence_point" data-section="1" min="0" max="3" value="0">
                                        </div>
                                        <div class="col-md-4">
                                            <div class="section-score-card">
                                                <h6 class="card-title">Section Total</h6>
                                                <h4 class="card-text section-total" data-section="1">0</h4>
                                                <small class="text-muted">/ 10</small>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="mt-2"><small class="text-muted"><strong>Evidence Formats:</strong> PDF</small></div>
                                </div>

                                <!-- Section 2 -->
                                <div class="evaluation-section">
                                    <h5>2. Summary (100 words)</h5>
                                    <p class="text-muted"><strong>Criteria: Clarity & impact</strong></p>
                                    <p>Concise summary of objectives, activities, outcomes, and overall impact in ≤100 words. Should give a clear snapshot of the project's purpose and achievements.</p>
                                    <div class="row g-3 align-items-center">
                                        <div class="col-md-8">
                                            <label class="form-label">Points (0-10)</label>
                                            <input type="number" class="form-control score-input writeup-score"  name="summary_point" id="summary_point" data-section="2" min="0" max="10" value="0">
                                        </div>
                                        <div class="col-md-4">
                                            <div class="section-score-card">
                                                <h6 class="card-title">Section Total</h6>
                                                <h4 class="card-text section-total" data-section="2">0</h4>
                                                <small class="text-muted">/ 10</small>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <!-- Section 3 -->
                                <div class="evaluation-section">
                                    <h5>3. Target Selection, Rationale and Problem Identification</h5>
                                    <p class="text-muted"><strong>Criteria: Relevance & local connection</strong></p>
                                    <p>Clearly identifies chosen target (1–10) as well as a relevant issue being faced by the local community. Justifies its selection based on local environmental challenges, biodiversity priorities, and stakeholder needs. Demonstrates local relevance and alignment with MCOP goals.</p>
                                    <div class="row g-3 align-items-center">
                                        <div class="col-md-4">
                                            <label class="form-label">Write-up Points (0-7)</label>
                                            <input type="number" class="form-control score-input writeup-score"  name="target_writeup_point" id="target_writeup_point" data-section="3" min="0" max="7" value="0">
                                        </div>
                                        <div class="col-md-4">
                                            <label class="form-label">Evidence Points (0-3)</label>
                                            <input type="number" class="form-control score-input evidence-score" name="target_evidence_point" id="target_evidence_point" data-section="3" min="0" max="3" value="0">
                                        </div>
                                        <div class="col-md-4">
                                            <div class="section-score-card">
                                                <h6 class="card-title">Section Total</h6>
                                                <h4 class="card-text section-total" data-section="3">0</h4>
                                                <small class="text-muted">/ 10</small>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="mt-2"><small class="text-muted"><strong>Evidence Formats:</strong> JPEG, PNG, links, PPT, PDF, Word Doc</small></div>
                                </div>

                                <!-- Section 5 -->
                                <div class="evaluation-section">
                                    <h5>5. SMART Action Plan</h5>
                                    <p class="text-muted"><strong>Criteria: Planning quality, stakeholder engagement & feasibility</strong></p>
                                    <p>Lists Specific, Measurable, Achievable, Relevant, Time-bound actions. Clearly identifies stakeholders, roles, timelines, and resources. Demonstrates feasibility and alignment with the target.</p>
                                    <div class="row g-3 align-items-center">
                                        <div class="col-md-4">
                                            <label class="form-label">Write-up Points (0-5)</label>
                                            <input type="number" class="form-control score-input writeup-score"  name="action_writeup_point" id="action_writeup_point"  data-section="5" min="0" max="5" value="0">
                                        </div>
                                        <div class="col-md-4">
                                            <label class="form-label">Evidence Points (0-5)</label>
                                            <input type="number" class="form-control score-input evidence-score"  name="action_evidence_point" id="action_evidence_point" data-section="5" min="0" max="5" value="0">
                                        </div>
                                        <div class="col-md-4">
                                            <div class="section-score-card">
                                                <h6 class="card-title">Section Total</h6>
                                                <h4 class="card-text section-total" data-section="5">0</h4>
                                                <small class="text-muted">/ 10</small>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="mt-2"><small class="text-muted"><strong>Evidence Formats:</strong> Excel sheet, PPT, PDF, Word Doc</small></div>
                                </div>

                                <!-- Section 6 -->
                                <div class="evaluation-section">
                                    <h5>6. Activities Undertaken</h5>
                                    <p class="text-muted"><strong>Criteria: Implementation, stakeholder collaboration, and innovation</strong></p>
                                    <p>Describes the actions executed and the participation of multiple stakeholders (e.g. schools, local government, NGOs, businesses, citizens). Highlights creativity, teamwork, and innovation in methods used.</p>
                                    <div class="row g-3 align-items-center">
                                        <div class="col-md-4">
                                            <label class="form-label">Write-up Points (0-8)</label>
                                            <input type="number" class="form-control score-input writeup-score" name="activities_writeup_point" id="activities_writeup_point" data-section="6" min="0" max="8" value="0">
                                        </div>
                                        <div class="col-md-4">
                                            <label class="form-label">Evidence Points (0-12)</label>
                                            <input type="number" class="form-control score-input evidence-score" name="activities_evidence_point" id="activities_evidence_point" data-section="6" min="0" max="12" value="0">
                                        </div>
                                        <div class="col-md-4">
                                            <div class="section-score-card">
                                                <h6 class="card-title">Section Total</h6>
                                                <h4 class="card-text section-total" data-section="6">0</h4>
                                                <small class="text-muted">/ 20</small>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="mt-2"><small class="text-muted"><strong>Evidence Formats:</strong> JPEG, PNG, links, PPT, PDF, Word Doc, Excel sheet</small></div>
                                </div>

                                <!-- Section 7 -->
                                <div class="evaluation-section">
                                    <h5>7. Outcomes & Impact</h5>
                                    <p class="text-muted"><strong>Criteria: Measurable change, sustainability, and biodiversity impact</strong></p>
                                    <p>Provides quantitative and qualitative evidence of environmental and social outcomes. Explains how biodiversity or ecosystem health improved. Discusses sustainability and continuation of impact beyond project duration.</p>
                                    <div class="row g-3 align-items-center">
                                        <div class="col-md-4">
                                            <label class="form-label">Write-up Points (0-8)</label>
                                            <input type="number" class="form-control score-input writeup-score"  name="outcomes_writeup_point" id="outcomes_writeup_point" data-section="7" min="0" max="8" value="0">
                                        </div>
                                        <div class="col-md-4">
                                            <label class="form-label">Evidence Points (0-7)</label>
                                            <input type="number" class="form-control score-input evidence-score"  name="outcomes_evidence_point" id="outcomes_evidence_point"  data-section="7" min="0" max="7" value="0">
                                        </div>
                                        <div class="col-md-4">
                                            <div class="section-score-card">
                                                <h6 class="card-title">Section Total</h6>
                                                <h4 class="card-text section-total" data-section="7">0</h4>
                                                <small class="text-muted">/ 15</small>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="mt-2"><small class="text-muted"><strong>Evidence Formats:</strong> JPEG, PNG, links, PPT, PDF, Word Doc, Excel sheet</small></div>
                                </div>

                                <!-- Section 8 -->
                                <div class="evaluation-section">
                                    <h5>8. Challenges & Learning</h5>
                                    <p class="text-muted"><strong>Criteria: Reflection, problem-solving & adaptability</strong></p>
                                    <p>Discusses challenges faced, how they were addressed, and what was learned. Demonstrates adaptability, collaboration, and commitment to continuous improvement.</p>
                                    <div class="row g-3 align-items-center">
                                        <div class="col-md-4">
                                            <label class="form-label">Write-up Points (0-9)</label>
                                            <input type="number" class="form-control score-input writeup-score" name="challenges_writeup_point" id="challenges_writeup_point" data-section="8" min="0" max="9" value="0">
                                        </div>
                                        <div class="col-md-4">
                                            <label class="form-label">Evidence Points (0-6)</label>
                                            <input type="number" class="form-control score-input evidence-score" name="challenges_evidence_point" id="challenges_evidence_point" data-section="8" min="0" max="6" value="0">
                                        </div>
                                        <div class="col-md-4">
                                            <div class="section-score-card">
                                                <h6 class="card-title">Section Total</h6>
                                                <h4 class="card-text section-total" data-section="8">0</h4>
                                                <small class="text-muted">/ 15</small>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="mt-2"><small class="text-muted"><strong>Evidence Formats:</strong> JPEG, PNG, links, PPT, PDF, Word Doc, Excel sheet</small></div>
                                </div>

                                <!-- Section 9 -->
                                <div class="evaluation-section">
                                    <h5>9. Conclusion & Suggestions</h5>
                                    <p class="text-muted"><strong>Criteria: Synthesis, future vision, and scalability</strong></p>
                                    <p>Summarizes main achievements and proposes actionable ideas for scaling, replicating, or sustaining efforts. Reflects creative foresight and realistic planning for next steps.</p>
                                    <div class="row g-3 align-items-center">
                                        <div class="col-md-8">
                                            <label class="form-label">Points (0-10)</label>
                                            <input type="number" class="form-control score-input writeup-score" name="conclusion_point" id="conclusion_point"  data-section="9" min="0" max="10" value="0">
                                        </div>
                                        <div class="col-md-4">
                                            <div class="section-score-card">
                                                <h6 class="card-title">Section Total</h6>
                                                <h4 class="card-text section-total" data-section="9">0</h4>
                                                <small class="text-muted">/ 10</small>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                            </div>

                            <div class="card total-score-card mt-4">
                                <div class="card-body text-center">
                                    <h5 class="card-title">Total Project Score</h5>
                                    <h2 class="display-4 fw-bold" id="grandTotal">0</h2>
                                    <input type="hidden" name="grandTotals" id="grandTotalVal">
                                    <p class="card-text">out of 100 points</p>
                                    <div class="progress mt-3" style="height: 8px;">
                                        <div id="scoreProgress" class="progress-bar" role="progressbar" style="width: 0%"></div>
                                    </div>
                                </div>
                            </div>

                            <div class="mt-4">
                                <h5><i class="fas fa-comment me-2"></i>Evaluator Comments</h5>
                                <textarea id="evaluatorComments" class="form-control" rows="4" name="evaluatorComments" placeholder="Provide detailed feedback and comments for the project..."></textarea>
                                <div class="form-text">Your comments will be shared with the project submitter.</div>
                            </div>

                            <div class="d-flex justify-content-end gap-2 mt-4">
                                <a href="expert-view.php" class="btn btn-secondary"><i class="fas fa-times"></i>Cancel</a>
                                <button id="submitEvaluation" class="btn btn-success" type="submit" name="Submit"><i class="fas fa-check"></i>Submit Evaluation</button>
                            </div>
                        </div>
                    </div>
					
					</form>
                </div>
            </div>
        </div>

    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.js"></script>
    <script src="js/main.js"></script>
    <script src="js/evaluation.js"></script>
</body>

</html>
