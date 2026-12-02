// View Submission Page Functionality
let currentSubmission = null;
let currentPhotos = [];
let currentPhotoIndex = 0;

// Sample data structure for demonstration
const sampleSubmissionData = {
    id: 'MCOP6-001',
    submissionDate: '2024-12-01',
    status: 'pending',
    state: 'Maharashtra',
    schoolName: 'Green Valley International School',
    teacherName: 'Dr. Priya Sharma',
    teacherEmail: 'priya.sharma@greenvalley.edu',
    teacherContact: '9876543210',
    schoolEmail: 'info@greenvalley.edu',
    studentCount: '5',
    studentDelegate1: 'Rahul Kumar',
    studentDelegate2: 'Priya Singh',
    mcopTarget: '1',
    videoLink: 'https://drive.google.com/file/d/sample-video-link/view',
    reportFile: {
        name: 'MCOP6_Project_Report_GreenValley.pdf',
        size: '2.5 MB',
        type: 'PDF',
        url: '#'
    },
    photoFiles: [
        {
            name: 'project_photo_1.jpg',
            url: 'https://picsum.photos/400/300?random=1',
            description: 'Team planting trees'
        },
        {
            name: 'project_photo_2.jpg',
            url: 'https://picsum.photos/400/300?random=2',
            description: 'Community awareness session'
        },
        {
            name: 'project_photo_3.jpg',
            url: 'https://picsum.photos/400/300?random=3',
            description: 'Before and after comparison'
        },
        {
            name: 'project_photo_4.jpg',
            url: 'https://picsum.photos/400/300?random=4',
            description: 'Student presentations'
        }
    ],
    evaluation: {
        status: 'pending',
        score: null,
        evaluator: null,
        comments: null
    }
};

// MCOP Target descriptions
const mcopTargets = {
    '1': '1. Restore a local degraded ecosystem (urban forest, wetland, river, marine, or coastal) by engaging all the stakeholders.',
    '2': '2. Reduce the presence of invasive alien species in your city with all the stakeholders.',
    '3': '3. Implement waste management and disposal measures with all the stakeholders in your city.',
    '4': '4. Identify a climate risk in your city and develop a disaster preparedness plan using a nature-based solution.',
    '5': '5. Assess soil health in your city and strategise a plan to improve soil health.',
    '6': '6. Conserve the green and blue spaces in your city by engaging all the stakeholders.',
    '7': '7. Implement a plan in your school\'s municipal area with all the stakeholders to conserve biodiversity.',
    '8': '8. Implement plastic reduction plan for three local businesses in your city.',
    '9': '9. Encourage the population in your city to make sustainable consumption choices and reduce waste generation.',
    '10': '10. Document local and native biodiversity species in your area, and raise awareness about threatened species and their conservation needs.'
};

document.addEventListener('DOMContentLoaded', function () {
    initializePage();
    setupEventListeners();
});

function initializePage() {
    // Get submission ID from URL parameters
    const urlParams = new URLSearchParams(window.location.search);
    const submissionId = urlParams.get('id');

    if (submissionId) {
        loadSubmissionData(submissionId);
    } else {
        showErrorState();
    }
}

function setupEventListeners() {
    // Photo modal events
    document.getElementById('photoModalClose').addEventListener('click', closePhotoModal);
    document.getElementById('prevPhoto').addEventListener('click', showPreviousPhoto);
    document.getElementById('nextPhoto').addEventListener('click', showNextPhoto);

    // Keyboard navigation for photos
    document.addEventListener('keydown', function (e) {
        if (document.getElementById('photoModal').style.display === 'block') {
            if (e.key === 'ArrowLeft') {
                showPreviousPhoto();
            } else if (e.key === 'ArrowRight') {
                showNextPhoto();
            } else if (e.key === 'Escape') {
                closePhotoModal();
            }
        }
    });
}

function loadSubmissionData(submissionId) {
    showLoadingState();

    // Simulate API call delay
    setTimeout(() => {
        // In real implementation, this would be an API call
        // For demo, we're using sample data
        currentSubmission = sampleSubmissionData;
        currentSubmission.id = submissionId;

        if (currentSubmission) {
            displaySubmissionData();
            showSubmissionDetails();
        } else {
            showErrorState();
        }
    }, 1500);
}

function displaySubmissionData() {
    if (!currentSubmission) return;

    // Set basic info
    document.getElementById('submissionId').textContent = currentSubmission.id;
    document.getElementById('submissionDate').textContent = formatDate(currentSubmission.submissionDate);
    document.getElementById('submissionStatus').textContent = currentSubmission.status;
    document.getElementById('submissionStatus').className = `submission-status ${currentSubmission.status}`;

    // School & Contact Information
    document.getElementById('detail-state').textContent = currentSubmission.state;
    document.getElementById('detail-schoolName').textContent = currentSubmission.schoolName;
    document.getElementById('detail-teacherName').textContent = currentSubmission.teacherName;
    document.getElementById('detail-teacherEmail').textContent = currentSubmission.teacherEmail;
    document.getElementById('detail-teacherContact').textContent = currentSubmission.teacherContact;
    document.getElementById('detail-schoolEmail').textContent = currentSubmission.schoolEmail || 'Not provided';

    // Student Team Information
    document.getElementById('detail-studentCount').textContent = currentSubmission.studentCount;
    document.getElementById('detail-studentDelegates').textContent =
        `${currentSubmission.studentDelegate1} and ${currentSubmission.studentDelegate2}`;

    // Project Details
    document.getElementById('detail-mcopTarget').textContent =
        mcopTargets[currentSubmission.mcopTarget] || 'Not specified';

    const videoLink = document.getElementById('videoLinkAnchor');
    if (currentSubmission.videoLink && currentSubmission.videoLink !== '#') {
        videoLink.href = currentSubmission.videoLink;
        videoLink.textContent = 'View Project Video';
    } else {
        videoLink.textContent = 'No video provided';
        videoLink.removeAttribute('href');
    }

    // Project Report
    if (currentSubmission.reportFile) {
        document.getElementById('reportFileName').textContent = currentSubmission.reportFile.name;
        document.getElementById('reportFileSize').textContent = currentSubmission.reportFile.size;
        document.getElementById('reportFileType').textContent = currentSubmission.reportFile.type;
    }

    // Project Photographs
    displayPhotos();

    // Evaluation Section (show only if user is admin/expert)
    if (isAdminUser() || isExpertUser()) {
        displayEvaluationInfo();
        document.getElementById('evaluationSection').style.display = 'block';
    }
}

function displayPhotos() {
    const photosGrid = document.getElementById('photosGrid');
    photosGrid.innerHTML = '';

    currentPhotos = currentSubmission.photoFiles || [];

    if (currentPhotos.length === 0) {
        photosGrid.innerHTML = '<p class="no-photos">No photos uploaded</p>';
        return;
    }

    currentPhotos.forEach((photo, index) => {
        const photoItem = document.createElement('div');
        photoItem.className = 'photo-item';
        photoItem.innerHTML = `
            <img src="${photo.url}" alt="${photo.description}" loading="lazy" data-fancybox="gallery" />
            <div class="photo-overlay">
                ${photo.description}
            </div>
        `;

        photoItem.addEventListener('click', () => openPhotoModal(index));
        photosGrid.appendChild(photoItem);
    });
}

function displayEvaluationInfo() {
    if (!currentSubmission.evaluation) return;

    const evalStatus = document.getElementById('evaluationStatus');
    evalStatus.textContent = currentSubmission.evaluation.status;
    evalStatus.className = `status-badge ${currentSubmission.evaluation.status}`;

    document.getElementById('evaluationScore').textContent =
        currentSubmission.evaluation.score ? `${currentSubmission.evaluation.score}/100` : '- / 100';

    document.getElementById('evaluatorName').textContent =
        currentSubmission.evaluation.evaluator || 'Not assigned';

    document.getElementById('evaluationComments').textContent =
        currentSubmission.evaluation.comments || 'No comments yet';
}

function openPhotoModal(index) {
    currentPhotoIndex = index;
    const photo = currentPhotos[currentPhotoIndex];

    document.getElementById('modalPhoto').src = photo.url;
    document.getElementById('modalPhoto').alt = photo.description;
    document.getElementById('photoModalTitle').textContent = photo.description;
    updatePhotoCounter();

    document.getElementById('photoModal').style.display = 'block';
}

function closePhotoModal() {
    document.getElementById('photoModal').style.display = 'none';
}

function showPreviousPhoto() {
    if (currentPhotoIndex > 0) {
        currentPhotoIndex--;
        const photo = currentPhotos[currentPhotoIndex];
        document.getElementById('modalPhoto').src = photo.url;
        document.getElementById('modalPhoto').alt = photo.description;
        document.getElementById('photoModalTitle').textContent = photo.description;
        updatePhotoCounter();
    }
}

function showNextPhoto() {
    if (currentPhotoIndex < currentPhotos.length - 1) {
        currentPhotoIndex++;
        const photo = currentPhotos[currentPhotoIndex];
        document.getElementById('modalPhoto').src = photo.url;
        document.getElementById('modalPhoto').alt = photo.description;
        document.getElementById('photoModalTitle').textContent = photo.description;
        updatePhotoCounter();
    }
}

function updatePhotoCounter() {
    document.getElementById('photoCounter').textContent =
        `${currentPhotoIndex + 1} of ${currentPhotos.length}`;

    // Enable/disable navigation buttons
    document.getElementById('prevPhoto').disabled = currentPhotoIndex === 0;
    document.getElementById('nextPhoto').disabled = currentPhotoIndex === currentPhotos.length - 1;
}

function showLoadingState() {
    document.getElementById('loadingState').style.display = 'block';
    document.getElementById('submissionDetails').style.display = 'none';
    document.getElementById('errorState').style.display = 'none';
}

function showSubmissionDetails() {
    document.getElementById('loadingState').style.display = 'none';
    document.getElementById('submissionDetails').style.display = 'block';
    document.getElementById('errorState').style.display = 'none';
}

function showErrorState() {
    document.getElementById('loadingState').style.display = 'none';
    document.getElementById('submissionDetails').style.display = 'none';
    document.getElementById('errorState').style.display = 'block';
}

function downloadSubmission() {
    // In real implementation, this would generate and download a PDF
    alert('Download functionality would generate a PDF report here.');
}

function downloadFile(fileType) {
    if (fileType === 'report' && currentSubmission.reportFile) {
        // Simulate file download
        const link = document.createElement('a');
        link.href = currentSubmission.reportFile.url;
        link.download = currentSubmission.reportFile.name;
        link.click();
    }
}

function viewFile(fileType) {
    if (fileType === 'report' && currentSubmission.reportFile) {
        // Open report in new tab
        window.open(currentSubmission.reportFile.url, '_blank');
    }
}

function goBack() {
    window.history.back();
}

function formatDate(dateString) {
    const options = { year: 'numeric', month: 'long', day: 'numeric' };
    return new Date(dateString).toLocaleDateString('en-US', options);
}

// User role check functions (would be based on actual authentication)
function isAdminUser() {
    // Check if current user is admin
    return localStorage.getItem('userRole') === 'admin';
}

function isExpertUser() {
    // Check if current user is expert
    return localStorage.getItem('userRole') === 'expert';
}

// Initialize Fancybox for image gallery
Fancybox.bind("[data-fancybox]", {
    // Custom options
});