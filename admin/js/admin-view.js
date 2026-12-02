$(document).ready(function () {
    initializeDataTables();
    updateDashboardStats();
    setupEventListeners();
});

function initializeDataTables() {
    $('#submissionsTable').DataTable({
        pageLength: 10,
        responsive: true,
        dom: '<"row"<"col-sm-12 col-md-6"l><"col-sm-12 col-md-6"f>>rt<"row"<"col-sm-12 col-md-5"i><"col-sm-12 col-md-7"p>>'
    });
}

function updateDashboardStats() {
    const totalSubmissions = sampleSubmissions.length;
    const pendingSubmissions = sampleSubmissions.filter(s => s.status === 'pending').length;
    const assignedSubmissions = sampleSubmissions.filter(s => s.status === 'assigned').length;
    const completedSubmissions = sampleSubmissions.filter(s => s.status === 'completed').length;

    $('#totalSubmissions').text(totalSubmissions);
    $('#pendingSubmissions').text(pendingSubmissions);
    $('#assignedSubmissions').text(assignedSubmissions);
    $('#completedSubmissions').text(completedSubmissions);
}

// function getAdminActions(submission) {
//     let actions = '<div class="action-buttons">';

//     if (submission.status === 'pending') {
//         actions += `<button class="btn btn-sm btn-primary assign-btn" data-id="${submission.id}" data-target="${submission.target}">
//             <i class="fas fa-user-plus"></i> Assign
//         </button>`;
//     } else if (submission.status === 'assigned') {
//         actions += `<button class="btn btn-sm btn-outline-primary reassign-btn" data-id="${submission.id}" data-target="${submission.target}">
//             <i class="fas fa-sync"></i> Reassign
//         </button>`;
//     }

//     // Always show view button
//     actions += `<button class="btn btn-sm btn-outline-info view-submission-btn ms-1" data-id="${submission.id}">
//         <i class="fas fa-eye"></i> View
//     </button>`;

//     actions += '</div>';
//     return actions;
// }

// function getExpertActions(submission) {
//     let actions = '<div class="action-buttons">';

//     if (submission.status === 'completed') {
//         actions += `<button class="btn btn-sm btn-outline-info view-submission-btn" data-id="${submission.id}">
//             <i class="fas fa-eye"></i> View
//         </button>`;
//     } else {
//         // Check if there's a draft
//         const hasDraft = localStorage.getItem(`draft_${submission.id}`) !== null;
//         const buttonText = hasDraft ? 'Continue' : (submission.status === 'assigned' ? 'Start' : 'Evaluate');
//         const buttonIcon = hasDraft ? 'fa-edit' : 'fa-play';

//         actions += `<a href="evaluation.html?projectId=${submission.id}" class="btn btn-sm btn-primary evaluate-btn">
//             <i class="fas ${buttonIcon}"></i> ${buttonText}
//         </a>`;

//         // Also add view button for experts to see submission details
//         actions += `<button class="btn btn-sm btn-outline-secondary view-submission-btn ms-1" data-id="${submission.id}">
//             <i class="fas fa-eye"></i> View
//         </button>`;
//     }

//     actions += '</div>';
//     return actions;
// }

function setupEventListeners() {
    // Filter functionality
    $('#stateFilter, #statusFilter').change(applyFilters);
    $('#resetFilters').click(resetFilters);

    // Assign expert
    $(document).on('click', '.assign-btn, .reassign-btn', function () {
        // const projectId = $(this).data('id');
        const projectTarget = $(this).data('target');
        // $('#assignProjectId').val(projectId);
        const projectId = $(this).data('id');
        $('#assignProjectTarget').val(projectTarget);
        $('#assignProjectId').val(projectId);
        $('#assignModal').modal('show');
    });

    $('#confirmAssign').click(function () {
        const projectId = $('#assignProjectId').val();
        const expert = $('#assignExpertSelect').val();
        const target=$('#assignProjectTarget').val();
		
        if (expert) {
            const expertName = $('#assignExpertSelect option:selected').text();		





        var dataString = 'projectId='+ projectId + '&expertName=' + expertName + '&expert=' + expert;
		$.ajax({
            url: 'https://academy.wwfindia.org/mcop6/admin/asssign.php', // Replace with your server-side script URL
            type: 'POST',
            data: dataString,           
            success: function (response) {
                console.log('Assign successful:', response);
			}
		
		});








			
            assignExpertToProject(projectId, expertName, expert);
            $('#assignModal').modal('hide');
            toastr.success(`Expert assigned to project Target - ${target}`);
        } else {
            toastr.error('Please select an expert');
        }
    });

    // Generate expert link
    $('#generateLinkBtn').click(function () {
        const expert = $('#expertSelect').val();
        const email = $('#expertEmail').val();

        if (expert && email) {
            const expertName = $('#expertSelect option:selected').text();
            const link = generateExpertLink(expert, email);
            $('#expertLink').val(link);
            $('#generatedLink').show();
            toastr.success(`Link generated for ${expertName}`);
        } else {
            toastr.error('Please select an expert and enter their email');
        }
    });

    $('#copyLinkBtn').click(function () {
        const linkInput = $('#expertLink');
        linkInput.select();
        document.execCommand('copy');
        toastr.info('Link copied to clipboard');
    });

    // View submission button - ADD THIS
    // setupViewButtons();
}

function applyFilters() {
    const state = $('#stateFilter').val();
    const status = $('#statusFilter').val();

    toastr.info(`Filters applied: State=${state || 'All'}, Status=${status || 'All'}`);
}

function resetFilters() {
    $('#stateFilter, #statusFilter').val('');
    toastr.info('Filters reset');
}

function assignExpertToProject(projectId, expertName, expert) {
    const submission = sampleSubmissions.find(sub => sub.id === projectId);
    if (submission) {
        submission.assignedExpert = expertName;
        submission.status = 'assigned';
        renderSubmissionsTable();
        updateDashboardStats();
		 var dataString = 'projectId='+ projectId + '&expertName=' + expertName + '&expert=' + expert;
		$.ajax({
            url: 'asssign.php', // Replace with your server-side script URL
            type: 'POST',
            data: dataString,           
            success: function (response) {
                console.log('Assign successful:', response);
			}
		
		});
		
    }
}

function generateExpertLink(expertId, email) {
    return `https://evaluation-system.com/expert-access?expert=${expertId}&email=${encodeURIComponent(email)}`;
}

// function viewEvaluation(projectId) {
//     const submission = sampleSubmissions.find(sub => sub.id === projectId);
//     if (submission && submission.evaluation) {
//         const details = $('#evaluationDetails');
//         details.empty();

//         let scoresHtml = '<div class="row"><div class="col-md-6"><h6>Section Scores</h6><ul class="list-group">';

//         rubric.forEach(section => {
//             const score = submission.evaluation.scores[`section${section.id}`] || 0;
//             scoresHtml += `
//                 <li class="list-group-item d-flex justify-content-between align-items-center">
//                     ${section.id}. ${section.title}
//                     <span class="badge bg-primary rounded-pill">${score}/${section.totalPoints}</span>
//                 </li>
//             `;
//         });

//         scoresHtml += `</ul></div><div class="col-md-6"><h6>Final Score</h6>
//             <div class="card total-score-card">
//                 <div class="card-body text-center">
//                     <h2 class="display-4 fw-bold">${submission.finalScore}</h2>
//                     <p class="card-text">out of 100 points</p>
//                 </div>
//             </div>`;

//         if (submission.evaluation.comments) {
//             scoresHtml += `<div class="mt-3"><h6>Evaluator Comments</h6>
//                 <div class="card"><div class="card-body">${submission.evaluation.comments}</div></div></div>`;
//         }

//         scoresHtml += '</div></div>';
//         details.html(scoresHtml);

//         $('#viewEvaluationModal').modal('show');
//     } else {
//         toastr.error('No evaluation data available for this project');
//     }
// }


document.getElementById('exportDataBtn').addEventListener('click', function () {
    exportFilteredData();
});

function exportFilteredData() {


    // Get filtered data based on current filters
    const filteredData = getFilteredSubmissions();

    if (filteredData.length === 0) {
        toastr.warning('No data to export with current filters');
        return;
    }

    exportToCSV(filteredData);
}

function getFilteredSubmissions() {
    // Return submissions filtered by current UI filters
    const stateFilter = document.getElementById('stateFilter').value;
    const statusFilter = document.getElementById('statusFilter').value;

    return sampleSubmissions.filter(submission => {
        return (!stateFilter || submission.state === stateFilter) &&
            (!statusFilter || submission.status === statusFilter);
    });
}

function exportToCSV(data) {
    const headers = ['Project ID', 'Project Title', 'State', 'Target', 'Submitted By', 'Status', 'Assigned Expert', 'Final Score'];
    const csvContent = [
        headers.join(','),
        ...data.map(row => [
            row.id,
            `"${row.title}"`,
            row.state,
            row.target,
            `"${row.submittedBy}"`,
            row.status,
            `"${row.assignedExpert || ''}"`,
            row.finalScore || ''
        ].join(','))
    ].join('\n');

    downloadFile(csvContent, 'submissions.csv', 'text/csv');
    toastr.success('Data exported as CSV successfully');
}


function downloadFile(content, filename, mimeType) {
    const blob = new Blob([content], { type: mimeType });
    const link = document.createElement('a');
    const url = URL.createObjectURL(blob);
    link.setAttribute('href', url);
    link.setAttribute('download', filename);
    link.style.visibility = 'hidden';
    document.body.appendChild(link);
    link.click();
    document.body.removeChild(link);
}