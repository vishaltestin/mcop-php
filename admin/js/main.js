// Common functionality and utilities
$(document).ready(function () {
    // Toggle sidebar
    $("#menu-toggle").click(function (e) {
        e.preventDefault();
        $("#wrapper").toggleClass("toggled");
    });

    // Initialize tooltips
    $('[data-bs-toggle="tooltip"]').tooltip();
});

const sampleSubmissions = [
    {
        state: 'CA',
        target: 'Youth Programs',
        submittedBy: 'Alex Johnson',
        email: 'alex.johnson@example.com',
        submissionDate: '2024-06-10',
        status: 'pending',
        assignedExpert: null,
        finalScore: null,
        evaluation: null
    },
    {
        state: 'TX',
        target: 'Community Health',
        submittedBy: 'Robert Chen',
        email: 'robert.chen@example.com',
        submissionDate: '2024-06-08',
        status: 'assigned',
        assignedExpert: 'Dr. Emily Wilson',
        finalScore: null,
        evaluation: null
    },
    {
        state: 'NY',
        target: 'Education',
        submittedBy: 'Maria Garcia',
        email: 'maria.garcia@example.com',
        submissionDate: '2024-06-12',
        status: 'assigned',
        assignedExpert: 'Dr. Sarah Johnson',
        finalScore: null,
        evaluation: null
    },
    {
        state: 'FL',
        target: 'Public Safety',
        submittedBy: 'James Wilson',
        email: 'james.wilson@example.com',
        submissionDate: '2024-06-05',
        status: 'completed',
        assignedExpert: 'Dr. Michael Brown',
        finalScore: 87,
        evaluation: {
            scores: {
                section1: 8,
                section2: 9,
                section3: 7,
                section5: 9,
                section6: 18,
                section7: 13,
                section8: 12,
                section9: 9
            },
            comments: 'Excellent project with strong community engagement and measurable outcomes.'
        }
    }
];


const rubric = [
    {
        id: 1,
        title: 'Organization & Presentation',
        criteria: 'Structure, clarity, and visual appeal',
        description: 'Report is well-organized and visually coherent. Includes: cover page (title, target, team/school details, date, logo), table of contents (logical, page numbers), list of acronyms (accurate). Layout and design enhance readability and professionalism.',
        writeupPoints: 7,
        evidencePoints: 3,
        totalPoints: 10,
        evidenceFormats: 'PDF'
    },
    {
        id: 2,
        title: 'Summary (100 words)',
        criteria: 'Clarity & impact',
        description: 'Concise summary of objectives, activities, outcomes, and overall impact in ≤100 words. Should give a clear snapshot of the project\'s purpose and achievements.',
        writeupPoints: 10,
        evidencePoints: 0,
        totalPoints: 10,
        evidenceFormats: null
    },
    {
        id: 3,
        title: 'Target Selection, Rationale and Problem Identification',
        criteria: 'Relevance & local connection',
        description: 'Clearly identifies chosen target (1–10) as well as a relevant issue being faced by the local community. Justifies its selection based on local environmental challenges, biodiversity priorities, and stakeholder needs. Demonstrates local relevance and alignment with MCOP goals.',
        writeupPoints: 7,
        evidencePoints: 3,
        totalPoints: 10,
        evidenceFormats: 'JPEG, PNG, links, PPT, PDF, Word Doc'
    },
    {
        id: 5,
        title: 'SMART Action Plan',
        criteria: 'Planning quality, stakeholder engagement & feasibility',
        description: 'Lists Specific, Measurable, Achievable, Relevant, Time-bound actions. Clearly identifies stakeholders, roles, timelines, and resources. Demonstrates feasibility and alignment with the target.',
        writeupPoints: 5,
        evidencePoints: 5,
        totalPoints: 10,
        evidenceFormats: 'Excel sheet, PPT, PDF, Word Doc'
    },
    {
        id: 6,
        title: 'Activities Undertaken',
        criteria: 'Implementation, stakeholder collaboration, and innovation',
        description: 'Describes the actions executed and the participation of multiple stakeholders (e.g. schools, local government, NGOs, businesses, citizens). Highlights creativity, teamwork, and innovation in methods used.',
        writeupPoints: 8,
        evidencePoints: 12,
        totalPoints: 20,
        evidenceFormats: 'JPEG, PNG, links, PPT, PDF, Word Doc, Excel sheet'
    },
    {
        id: 7,
        title: 'Outcomes & Impact',
        criteria: 'Measurable change, sustainability, and biodiversity impact',
        description: 'Provides quantitative and qualitative evidence of environmental and social outcomes. Explains how biodiversity or ecosystem health improved. Discusses sustainability and continuation of impact beyond project duration.',
        writeupPoints: 8,
        evidencePoints: 7,
        totalPoints: 15,
        evidenceFormats: 'JPEG, PNG, links, PPT, PDF, Word Doc, Excel sheet'
    },
    {
        id: 8,
        title: 'Challenges & Learning',
        criteria: 'Reflection, problem-solving & adaptability',
        description: 'Discusses challenges faced, how they were addressed, and what was learned. Demonstrates adaptability, collaboration, and commitment to continuous improvement.',
        writeupPoints: 9,
        evidencePoints: 6,
        totalPoints: 15,
        evidenceFormats: 'JPEG, PNG, links, PPT, PDF, Word Doc, Excel sheet'
    },
    {
        id: 9,
        title: 'Conclusion & Suggestions',
        criteria: 'Synthesis, future vision, and scalability',
        description: 'Summarizes main achievements and proposes actionable ideas for scaling, replicating, or sustaining efforts. Reflects creative foresight and realistic planning for next steps.',
        writeupPoints: 10,
        evidencePoints: 0,
        totalPoints: 10,
        evidenceFormats: null
    }
];

// Utility functions
function getStatusBadge(status) {
    const statusConfig = {
        pending: { class: 'bg-warning', text: 'Pending' },
        assigned: { class: 'bg-info', text: 'Assigned' },
        completed: { class: 'bg-success', text: 'Completed' }
    };

    const config = statusConfig[status] || { class: 'bg-secondary', text: status };
    return `<span class="badge ${config.class} status-badge">${config.text}</span>`;
}

function formatDate(dateString) {
    const options = { year: 'numeric', month: 'long', day: 'numeric' };
    return new Date(dateString).toLocaleDateString(undefined, options);
}

// const logoutBtn = document.getElementById('logOutBtn');
// logoutBtn.addEventListener('click', function (e) {
//     localStorage.removeItem("authenticated");
//     window.location.href = "login.html";
// });