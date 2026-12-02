<?php
ob_start();
include("include/class.digitalfueled.php");
error_reporting(1);
$digital_fueled = new DigitalFueledClass();

?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>MCOP6 - Project Report Submission</title>
    <meta name="description"
        content="Submit your Model Conference of Parties 6 project report. Join students worldwide in environmental conservation and biodiversity projects.">

    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/@fancyapps/ui@5.0/dist/fancybox/fancybox.css" />
    <link href="assets/vendor/bootstrap/css/bootstrap.min.css" rel="stylesheet">
    <link href="assets/vendor/bootstrap-icons/bootstrap-icons.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <!-- Styles -->
    <link href="assets/css/main.css" rel="stylesheet">
    <link href="assets/css/Mcop5.css" rel="stylesheet">
    <link rel="stylesheet" href="assets/css/project-submission.css">
</head>

<body>
    <!-- Hero Banner -->
    <header class="bg_sec">
        <div class="container" style="padding-top: 10px; padding-bottom: 10px;">
            <div class="header-images d-flex">
                <img src="images/MCOP6_Logo Band_Updated.png" alt="">
            </div>
        </div>
    </header>


    <div class="hero-banner">
        <div class="hero-content">
            <div class="hero-header">
                <h1 class="fadeInUp text-start hero-title"> MODEL<br> CONFERENCE<br> OF PARTIES 6 </h1>
                <p class="project-header-desc">
                    Project
                    Report Submission
                </p>
            </div>

            <div class="hero-deadline">
                <p>Deadline: 12th Dec 2025</p>
            </div>
        </div>
    </div>


    <!-- Add this button near the top of your form -->

    <!-- Add this modal at the bottom of your body -->
    <div id="requirementsModal" class="modal-cus">
        <div class="modal-content-cus">
            <div class="modal-header-cus">
                <h3 class="modal-title-cus">Project Report Requirements</h3>
                <button type="button" class="modal-close-cus" id="modalClose">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <line x1="18" y1="6" x2="6" y2="18"></line>
                        <line x1="6" y1="6" x2="18" y2="18"></line>
                    </svg>
                </button>
            </div>
            <div class="modal-body-cus">
                <div class="requirements-content">
                    <ul class="requirements-list">
                        <li><i class="fa-solid fa-check"></i> Cover Page</li>
                        <li><i class="fa-solid fa-check"></i> Table of Contents</li>
                        <li><i class="fa-solid fa-check"></i> Acronyms</li>
                        <li><i class="fa-solid fa-check"></i> Summary (100 words)</li>
                        <li><i class="fa-solid fa-check"></i> Target Selection & Rationale</li>
                        <li><i class="fa-solid fa-check"></i> About the Area</li>
                        <li><i class="fa-solid fa-check"></i> SMART Action Plan</li>
                        <li><i class="fa-solid fa-check"></i> Activities Undertaken (add images)</li>
                        <li><i class="fa-solid fa-check"></i> Outcomes & Impact</li>
                        <li><i class="fa-solid fa-check"></i> Challenges & Learning</li>
                        <li><i class="fa-solid fa-check"></i> Conclusion & Suggestions</li>
                        <li><i class="fa-solid fa-check"></i> Annexures (images, tables, testimonials)</li>
                    </ul>

                    <p class="requirements-note"><strong>Note:</strong> Only ONE report to be submitted by a school.</p>
                </div>
            </div>
        </div>
    </div>


    <!-- Main Form Container -->
    <main class="container-per">
	
	
        <form id="mcop6-form" class="form-wrapper" novalidate method="post" enctype="multipart/form-data">
		
		
            <div class="intro-mcop-6">
                <p><strong>Dear Educators,</strong></p>
                <p>Thank you for being a part of MCOP6, attending the virtual sessions, and implementing your
                    project!</p>
                <p>Please upload your project report in this form. It must include the following:</p>
            </div>

            <!-- School & Contact Information -->
            <section class="form-section">
                <div class="flex-center-1">
                    <div class="section-header-per">
                        <h3 class="section-title">School & Contact Information</h3>
                        <p class="section-description">Please provide accurate contact details for coordination</p>
                    </div>
                    <div class="requirements-btn-container">
                        <button type="button" id="requirementsBtn" class="requirements-btn">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                <circle cx="12" cy="12" r="10"></circle>
                                <line x1="12" y1="16" x2="12" y2="12"></line>
                                <line x1="12" y1="8" x2="12.01" y2="8"></line>
                            </svg>
                            View Project Requirements
                        </button>
                    </div>
                </div>



                <div class="form-group">
                    <label for="state" class="form-label">State <span class="required">*</span></label>
                    <select id="state" name="state" class="form-select" required>
                        <option value="">Select your state</option>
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
                    <span class="error-message"></span>
                </div>

                <div class="form-group">
                    <label for="schoolName" class="form-label">School Name <span class="required">*</span></label>
                    <input type="text" id="schoolName" name="schoolName" class="form-input"
                        placeholder="Enter school name" maxlength="200" required>
                    <span class="error-message"></span>
                </div>

                <div class="form-row">
                    <div class="form-group">
                        <label for="teacherName" class="form-label">Name of Coordinating Teacher <span
                                class="required">*</span></label>
                        <input type="text" id="teacherName" name="teacherName" class="form-input"
                            placeholder="Enter teacher name" maxlength="100" required>
                        <span class="error-message"></span>
                    </div>

                    <div class="form-group">
                        <label for="teacherEmail" class="form-label">Email of Coordinating Teacher <span
                                class="required">*</span></label>
                        <input type="email" id="teacherEmail" name="teacherEmail" class="form-input"
                            placeholder="teacher@school.edu" maxlength="255" required>
                        <span class="error-message"></span>
                    </div>
                </div>

                <div class="form-row">
                    <div class="form-group">
                        <label for="teacherContact" class="form-label">Contact Number of Coordinating Teacher <span
                                class="required">*</span></label>
                        <input type="tel" id="teacherContact" name="teacherContact" class="form-input"
                            placeholder="10-digit mobile number" pattern="[6-9][0-9]{9}" required>
                        <span class="error-message"></span>
                    </div>

                    <div class="form-group">
                        <label for="schoolEmail" class="form-label">School Email Address <span
                                class="required">*</span></label>
                        <input type="email" id="schoolEmail" name="schoolEmail" class="form-input"
                            placeholder="school@email.com" maxlength="255">
                        <span class="error-message"></span>
                    </div>
                </div>
            </section>

            <!-- Student Team Information -->
            <section class="form-section">
                <div class="section-header-per section-header-accent">
                    <h3 class="section-title">Student Team Information</h3>
                    <p class="section-description">Details about the student team working on this project</p>
                </div>

                <div class="form-group">
                    <label for="studentCount" class="form-label">Number of Students in the Team <span
                            class="required">*</span></label>
                    <select id="studentCount" name="studentCount" class="form-select" required>
                        <option value="">Select number of students</option>
                        <option value="2">2</option>
                        <option value="3">3</option>
                        <option value="4">4</option>
                        <option value="5">5</option>
                        <option value="6">6</option>
                        <option value="7">7</option>
                        <option value="8">8</option>
                        <option value="9">9</option>
                        <option value="10">10</option>
                    </select>
                    <span class="error-message"></span>
                </div>

                <div class="form-group">
                    <label for="studentDelegate1" class="form-label">Names of 2 Student Delegates <span
                            class="required">*</span></label>
                    <input type="text" id="studentDelegate1" name="studentDelegate1" class="form-input"
                        placeholder="First Name" maxlength="500" required>
                    <span class="error-message"></span>
                </div>
                <div class="form-group">
                    <input type="text" id="studentDelegate2" name="studentDelegate2" class="form-input"
                        placeholder="Second Name" maxlength="500" required>
                    <span class="error-message"></span>
                </div>

            </section>

            <!-- Project Details -->
            <section class="form-section">
                <div class="section-header-per">
                    <h3 class="section-title">Project Details</h3>
                    <p class="section-description">Select your MCOP6 target and upload project documentation</p>
                </div>

                <div class="form-group">
                    <label for="mcopTarget" class="form-label">MCOP6 Target <span class="required">*</span></label>
                    <select id="mcopTarget" name="mcopTarget" class="form-select" required>
                        <option value="">Select your project target</option>
                        <option value="Restore a local degraded ecosystem (urban forest, wetland, river, marine, or coastal) by engaging all the stakeholders.">1. Restore a local degraded ecosystem (urban forest, wetland, river, marine, or coastal) by engaging all the stakeholders.</option>
                        <option value="Reduce the presence of invasive alien species in your city with all the stakeholders.">2. Reduce the presence of invasive alien species in your city with all the stakeholders.</option>
                        <option value="Implement waste management and disposal measures with all the stakeholders in your city.">3. Implement waste management and disposal measures with all the stakeholders in your city.</option>
                        <option value="Identify a climate risk in your city and develop a disaster preparedness plan using a nature-based solution.">4. Identify a climate risk in your city and develop a disaster preparedness plan using a nature-based solution.</option>
                        <option value="Assess soil health in your city and strategise a plan to improve soil health.">5. Assess soil health in your city and strategise a plan to improve soil health.</option>
                        <option value="Conserve the green and blue spaces in your city by engaging all the stakeholders.">6. Conserve the green and blue spaces in your city by engaging all the stakeholders.</option>
                        <option value="Implement a plan in your school's municipal area with all the stakeholders to conserve biodiversity.">7. Implement a plan in your school's municipal area with all the stakeholders to conserve biodiversity.</option>
                        <option value="Implement plastic reduction plan for three local businesses in your city.">8. Implement plastic reduction plan for three local businesses in your city.</option>
                        <option value="Encourage the population in your city to make sustainable consumption choices and reduce waste generation.">9. Encourage the population in your city to make sustainable consumption choices and reduce waste generation.</option>
                        <option value="Document local and native biodiversity species in your area, and raise awareness about threatened species and their conservation needs.">10. Document local and native biodiversity species in your area, and raise awareness about threatened species and their conservation needs.</option>
                    </select>
                    <span class="error-message"></span>
                </div>

                <div class="form-group">
                    <label for="videoLink" class="form-label">Video link: Upload Project Video If any
                        <span class="required">*</span></label>
                    <input type="url" id="videoLink" name="videoLink" class="form-input"
                        placeholder="https://drive.google.com/...">
                    <span class="error-message"></span>
                    <small style="font-size: 0.8rem;">Please upload your videos to Google Drive and provide a publicly
                        accessible link.</small>
                </div>

                <!-- Report File Upload -->
                <div class="form-group">
                    <label class="form-label">Upload Project Report <span class="required">*</span></label>
                    <p class="field-description">Accepted formats: PDF, Word (.doc, .docx)</p>
                    <div class="file-upload-area" id="reportUploadArea">
                        <input type="file" id="reportFile" name="reportFile" accept=".pdf,.doc,.docx" class="file-input"
                            required>
                        <label for="reportFile" class="file-upload-label">
                            <svg class="upload-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                stroke-width="2">
                                <path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"></path>
                                <polyline points="17 8 12 3 7 8"></polyline>
                                <line x1="12" y1="3" x2="12" y2="15"></line>
                            </svg>
                            <p class="upload-text">Click to upload or drag and drop</p>
                            <p class="upload-subtext">PDF, DOC, DOCX</p>
                        </label>
                    </div>
                    <div id="reportFileList" class="file-list"></div>
                    <span class="error-message"></span>
                </div>

                <div class="form-group">
    <label class="form-label">Upload Action Plan <span class="required">*</span></label>
    <p class="field-description">Upload your SMART Action Plan (PDF, Word, Excel)</p>
    <div class="file-upload-area" id="actionPlanUploadArea">
        <input type="file" id="actionPlanFile" name="actionPlanFile" accept=".pdf,.doc,.docx,.xls,.xlsx" class="file-input"
            required>
        <label for="actionPlanFile" class="file-upload-label">
            <svg class="upload-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                stroke-width="2">
                <path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"></path>
                <polyline points="17 8 12 3 7 8"></polyline>
                <line x1="12" y1="3" x2="12" y2="15"></line>
            </svg>
            <p class="upload-text">Click to upload or drag and drop</p>
            <p class="upload-subtext">PDF, DOC, DOCX, XLS, XLSX</p>
        </label>
    </div>
    <div id="actionPlanFileList" class="file-list"></div>
    <span class="error-message"></span>
</div>

                <!-- Photo Files Upload -->
                <div class="form-group">
                    <label class="form-label">Upload Project Photographs <span class="required">*</span></label>
                    <p class="field-description">Upload 4-5 high-resolution photographs as evidence (JPG, PNG, WEBP)</p>
                    <div class="file-upload-area" id="photoUploadArea">
                        <input type="file" id="photoFiles" name="photoFiles[]" accept=".jpg,.jpeg,.png,.webp" multiple
                            class="file-input" required>
                        <label for="photoFiles" class="file-upload-label">
                            <svg class="upload-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                stroke-width="2">
                                <path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"></path>
                                <polyline points="17 8 12 3 7 8"></polyline>
                                <line x1="12" y1="3" x2="12" y2="15"></line>
                            </svg>
                            <p class="upload-text">Click to upload or drag and drop</p>
                            <p class="upload-subtext">JPG, PNG, WEBP (Maximum 5 files)</p>
                        </label>
                    </div>
                    <div id="photoFileList" class="file-list"></div>
                    <span class="error-message"></span>
                </div>
            </section>

            <!-- Submit Button -->
            <div class="form-actions">
                <button type="submit" class="btn-submit" id="submitBtn">
                    <svg class="btn-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <line x1="22" y1="2" x2="11" y2="13"></line>
                        <polygon points="22 2 15 22 11 13 2 9 22 2"></polygon>
                    </svg>
                    Submit Project Report
                </button>
            </div>
        </form>
    </main>

    <!-- Toast Notification -->
    <div id="toast" class="toast">
        <div class="toast-content">
            <svg class="toast-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                <path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"></path>
                <polyline points="22 4 12 14.01 9 11.01"></polyline>
            </svg>
            <div>
                <p class="toast-title" id="toastTitle">Success</p>
                <p class="toast-message" id="toastMessage">Form submitted successfully!</p>
            </div>
        </div>
    </div>




    <footer class="footer">
        <div class="container">
            <div class="row">
                <p class="tagline">Building a future in which humans live in harmony with nature.</p>
                <ul class="auxiliary-nav">
                    <li><a href="https://academy.wwfindia.org/contact-us/" target="_blank">Contact us</a></li>
                    <li><a href="https://academy.wwfindia.org/privacy-policy/" target="_blank">Terms &amp;
                            Conditions</a></li>
                </ul>
                <p class="meta">Photos and graphics © WWF or used with permission. Text available under a <a
                        href="#">Creative Commons licence</a>.</p>
                <p class="meta"></p>
            </div>
        </div>
    </footer>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.7.1/jquery.min.js" integrity="sha512-v2CJ7UaYy4JwqLDIrZUI/4hqeoQieOmAZNXBeQyjo21dadnwR+8ZaIJVT8EE2iyI61OV8e6M8PP2/4hpQINQ/g==" crossorigin="anonymous" referrerpolicy="no-referrer"></script>
    <script src="https://cdn.jsdelivr.net/npm/@fancyapps/ui@5.0/dist/fancybox/fancybox.umd.js"></script>
    <script src="project-submission.js"></script>
</body>

</html>