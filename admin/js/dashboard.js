// Dashboard specific functionality
$(document).ready(function () {
    updateDashboardStats();
    renderRecentActivity();
    initializeStatusChart();
});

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

function renderRecentActivity() {
    const tbody = $('#recentActivityTable');
    tbody.empty();

    // Get recent submissions (last 5)
    const recentSubmissions = [...sampleSubmissions]
        .sort((a, b) => new Date(b.submissionDate) - new Date(a.submissionDate))
        .slice(0, 5);

    recentSubmissions.forEach(submission => {
        const statusBadge = getStatusBadge(submission.status);
        const row = `
            <tr>
                <td>${submission.id}</td>
                <td>${submission.title}</td>
                <td>${statusBadge}</td>
                <td>${formatDate(submission.submissionDate)}</td>
            </tr>
        `;
        tbody.append(row);
    });
}

function initializeStatusChart() {
    const ctx = document.getElementById('statusChart').getContext('2d');

    const statusCounts = {
        pending: sampleSubmissions.filter(s => s.status === 'pending').length,
        assigned: sampleSubmissions.filter(s => s.status === 'assigned').length,
        completed: sampleSubmissions.filter(s => s.status === 'completed').length
    };

    const chart = new Chart(ctx, {
        type: 'doughnut',
        data: {
            labels: ['Pending', 'Assigned', 'Completed'],
            datasets: [{
                data: [statusCounts.pending, statusCounts.assigned, statusCounts.completed],
                backgroundColor: [
                    'hsl(45, 93%, 47%)',
                    'hsl(199, 89%, 48%)',
                    'hsl(142, 71%, 45%)'
                ],
                borderWidth: 0
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: {
                    position: 'bottom'
                }
            }
        }
    });
}

if (localStorage.getItem("authenticated") !== "true") {
    window.location.href = "login.html"; // redirect to login page
}