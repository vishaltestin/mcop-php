// Expert view specific functionality
$(document).ready(function () {
    initializeDataTables();
});

function initializeDataTables() {
    $('#expertSubmissionsTable').DataTable({
        pageLength: 10,
        responsive: true,
        dom: '<"row"<"col-sm-12 col-md-6"l><"col-sm-12 col-md-6"f>>rt<"row"<"col-sm-12 col-md-5"i><"col-sm-12 col-md-7"p>>'
    });
}

function getExpertActions(submission) {
    let actions = '<div class="action-buttons">';

    if (submission.status === 'completed') {
        actions += `<button class="btn btn-sm btn-outline-info view-eval-btn" data-id="${submission.id}">
            <i class="fas fa-eye"></i> View
        </button>`;
    } else {
        // Check if there's a draft
        const hasDraft = localStorage.getItem(`draft_${submission.id}`) !== null;
        const buttonText = hasDraft ? 'Continue' : (submission.status === 'assigned' ? 'Start' : 'Evaluate');
        const buttonIcon = hasDraft ? 'fa-edit' : 'fa-play';

        actions += `<a href="evaluation.php?projectId=${submission.id}" class="btn btn-sm btn-primary evaluate-btn">
            <i class="fas ${buttonIcon}"></i> ${buttonText}
        </a>`;
    }

    actions += '</div>';
    return actions;
}

function updateExpertStats(expertSubmissions) {
    const totalAssignments = expertSubmissions.length;
    const pendingEvaluations = expertSubmissions.filter(s => s.status === 'assigned').length;
    const completedEvaluations = expertSubmissions.filter(s => s.status === 'completed').length;

    let avgScore = 0;
    if (completedEvaluations > 0) {
        const totalScore = expertSubmissions
            .filter(s => s.status === 'completed')
            .reduce((sum, s) => sum + s.finalScore, 0);
        avgScore = Math.round(totalScore / completedEvaluations);
    }

    $('#totalAssignments').text(totalAssignments);
    $('#pendingEvaluations').text(pendingEvaluations);
    $('#completedEvaluations').text(completedEvaluations);
    $('#avgScore').text(avgScore);
}


