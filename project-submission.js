// Form validation and handling
(function () {
    'use strict';

    // File storage
    let reportFiles = [];
    let photoFiles = [];
    let actionPlanFiles = [];

    // Get form and elements
    const form = document.getElementById('mcop6-form');
    const submitBtn = document.getElementById('submitBtn');

    // File inputs
    const reportFileInput = document.getElementById('reportFile');
    const photoFilesInput = document.getElementById('photoFiles');

    // File lists
    const reportFileList = document.getElementById('reportFileList');
    const photoFileList = document.getElementById('photoFileList');

    //Area
    const photoUploadArea = document.getElementById('photoUploadArea');
    const reportUploadArea = document.getElementById('reportUploadArea');

    const actionPlanFileInput = document.getElementById('actionPlanFile');
    const actionPlanFileList = document.getElementById('actionPlanFileList');
    const actionPlanUploadArea = document.getElementById('actionPlanUploadArea');

    // Validation rules
    const validationRules = {
        state: {
            required: true,
            message: 'Please select a state'
        },
        schoolName: {
            required: true,
            minLength: 1,
            maxLength: 200,
            message: 'School name is required (max 200 characters)'
        },
        teacherName: {
            required: true,
            minLength: 1,
            maxLength: 100,
            message: 'Teacher name is required (max 100 characters)'
        },
        teacherEmail: {
            required: true,
            email: true,
            maxLength: 255,
            message: 'Please enter a valid email address'
        },
        teacherContact: {
            required: true,
            pattern: /^[6-9]\d{9}$/,
            message: 'Please enter a valid 10-digit Indian mobile number'
        },
        schoolEmail: {
            required: true,
            email: true,
            maxLength: 255,
            message: 'Please enter a valid email address'
        },
        studentCount: {
            required: true,
            message: 'Please select number of students'
        },
        studentDelegate1: {
            required: true,
            minLength: 1,
            maxLength: 500,
            message: 'First Student name is required (max 500 characters)'
        },
        studentDelegate2: {
            required: true,
            minLength: 1,
            maxLength: 500,
            message: 'Second Student name is required (max 500 characters)'
        },
        videoLink: {
            url: true,
            message: "Please enter a valid Google Drive / Google Docs link"
        },
        mcopTarget: {
            required: true,
            message: 'Please select an MCOP6 target'
        }
    };

    // Validate single field
    function validateField(fieldName, value) {
        const rules = validationRules[fieldName];
        if (!rules) return { valid: true };

        value = value.trim();

        // Required check
        if (rules.required && !value) {
            return { valid: false, message: rules.message };
        }

        // Skip other validations if field is optional and empty
        if (!rules.required && !value) {
            return { valid: true };
        }

        // Email validation
        if (rules.email) {
            const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
            if (!emailRegex.test(value)) {
                return { valid: false, message: rules.message };
            }
        }

        // Pattern validation
        if (rules.pattern && !rules.pattern.test(value)) {
            return { valid: false, message: rules.message };
        }

        // Length validation
        if (rules.minLength && value.length < rules.minLength) {
            return { valid: false, message: rules.message };
        }

        if (rules.maxLength && value.length > rules.maxLength) {
            return { valid: false, message: rules.message };
        }
        if (rules.url) {
            const urlRegex = /^(https?:\/\/)?([\w.-]+)\.[a-z]{2,}\/.+$/i;
            if (!urlRegex.test(value)) {
                return { valid: false, message: rules.message };
            }
        }


        return { valid: true };
    }

    // Show error for field
    function showError(fieldName, message) {
        const field = document.getElementById(fieldName);
        const errorSpan = field.parentElement.querySelector('.error-message');

        field.classList.add('error');
        if (errorSpan) {
            errorSpan.textContent = message;
            errorSpan.classList.add('show');
        }
    }

    // Clear error for field
    function clearError(fieldName) {
        const field = document.getElementById(fieldName);
        const errorSpan = field.parentElement.querySelector('.error-message');

        field.classList.remove('error');
        if (errorSpan) {
            errorSpan.textContent = '';
            errorSpan.classList.remove('show');
        }
    }

    // Add real-time validation
    Object.keys(validationRules).forEach(fieldName => {
        const field = document.getElementById(fieldName);
        if (field) {
            field.addEventListener('blur', function () {
                const validation = validateField(fieldName, this.value);
                if (!validation.valid) {
                    showError(fieldName, validation.message);
                } else {
                    clearError(fieldName);
                }
            });

            field.addEventListener('input', function () {
                if (field.classList.contains('error')) {
                    clearError(fieldName);
                }
            });
        }
    });

    // File upload handling
    function formatFileSize(bytes) {
        return (bytes / 1024).toFixed(2) + ' KB';
    }

    function getFileIcon(fileName) {
        const imageExts = ['jpg', 'jpeg', 'png', 'gif', 'webp'];
        const ext = fileName.split('.').pop().toLowerCase();

        if (imageExts.includes(ext)) {
            return `<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                <rect x="3" y="3" width="18" height="18" rx="2" ry="2"></rect>
                <circle cx="8.5" cy="8.5" r="1.5"></circle>
                <polyline points="21 15 16 10 5 21"></polyline>
            </svg>`;
        }

        return `<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
            <path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"></path>
            <polyline points="14 2 14 8 20 8"></polyline>
        </svg>`;
    }

    function createFileItem(file, index, onRemove, isImage = false) {
        const div = document.createElement('div');
        div.className = 'file-item';

        // Create object URL for preview
        const objectUrl = URL.createObjectURL(file);

        div.innerHTML = `
        <div class="file-preview">
            <div class="file-icon">${getFileIcon(file.name)}</div>
            <div class="file-details">
                <p class="file-name">${file.name}</p>
                <p class="file-size">${formatFileSize(file.size)}</p>
            </div>
        </div>
        <div class="file-actions">
            <button type="button" class="file-view" ${isImage ? `data-fancybox="gallery" data-src="${objectUrl}"` : `data-url="${objectUrl}" data-filename="${file.name}"`} >
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                    <path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"></path>
                    <circle cx="12" cy="12" r="3"></circle>
                </svg>
            </button>
            <button type="button" class="file-remove" data-index="${index}">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                    <line x1="18" y1="6" x2="6" y2="18"></line>
                    <line x1="6" y1="6" x2="18" y2="18"></line>
                </svg>
            </button>
        </div>
    `;

        // Add event listeners
        const removeBtn = div.querySelector('.file-remove');
        removeBtn.addEventListener('click', function () {
            URL.revokeObjectURL(objectUrl); // Clean up object URL
            onRemove(index);
        });

        // Add view functionality for non-image files
        if (!isImage) {
            const viewBtn = div.querySelector('.file-view');
            viewBtn.addEventListener('click', function () {
                const url = this.getAttribute('data-url');
                const filename = this.getAttribute('data-filename');
                previewFile(url, filename);
            });
        }

        return div;
    }

    function previewFile(url, filename) {
        // For PDF files
        if (filename.toLowerCase().endsWith('.pdf')) {
            Fancybox.show([{
                src: url,
                type: 'iframe',
                preload: false,
                iframe: {
                    preload: false
                }
            }]);
        }
        // For Word documents - show download option
        else if (filename.toLowerCase().match(/\.(doc|docx)$/)) {
            Fancybox.show([{
                src: `
                <div class="text-center p-5">
                    <div class="mb-4">
                        <svg width="64" height="64" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                            <path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"></path>
                            <polyline points="14 2 14 8 20 8"></polyline>
                            <path d="M16 13H8"></path>
                            <path d="M16 17H8"></path>
                            <path d="M10 9H8"></path>
                        </svg>
                    </div>
                    <h4>Word Document</h4>
                    <p class="text-muted mb-4">${filename}</p>
                    <a href="${url}" download="${filename}" class="btn btn-primary">
                        <i class="bi bi-download me-2"></i>Download File
                    </a>
                </div>
            `,
                type: 'html'
            }]);
        }
    }

    reportFileInput.addEventListener('change', function (e) {
        reportUploadArea.classList.remove('error');
        document.querySelector('#reportUploadArea ~ .error-message').classList.remove('show');
        const files = Array.from(e.target.files);
        reportFiles = files;

        reportFileList.innerHTML = '';
        clearError('reportFile');

        files.forEach((file, index) => {
            const fileItem = createFileItem(file, index, (idx) => {
                reportFiles = [];
                reportFileInput.value = '';
                reportFileList.innerHTML = '';
            }, false);
            reportFileList.appendChild(fileItem);
        });
    });

    // Photo files upload
    photoFilesInput.addEventListener('change', function (e) {
        photoUploadArea.classList.remove('error');
        document.querySelector('#photoUploadArea ~ .error-message').classList.remove('show');
        const files = Array.from(e.target.files);

        if (files.length > 5) {
            showToast('Error', 'Maximum 5 photographs allowed', true);
            return;
        }

        photoFiles = files;
        photoFileList.innerHTML = '';
        clearError('photoFiles');

        files.forEach((file, index) => {
            const fileItem = createFileItem(file, index, (idx) => {
                photoFiles.splice(idx, 1);

                // Update file input
                const dt = new DataTransfer();
                photoFiles.forEach(f => dt.items.add(f));
                photoFilesInput.files = dt.files;

                // Refresh display
                photoFileList.innerHTML = '';
                photoFiles.forEach((file, newIndex) => {
                    const item = createFileItem(file, newIndex, (i) => {
                        photoFiles.splice(i, 1);
                        const newDt = new DataTransfer();
                        photoFiles.forEach(f => newDt.items.add(f));
                        photoFilesInput.files = newDt.files;
                        photoFileList.removeChild(item);

                        if (photoFiles.length === 0) {
                            clearError('photoFiles');
                        }
                    }, true);
                    photoFileList.appendChild(item);
                });

                if (photoFiles.length === 0) {
                    clearError('photoFiles');
                }
            }, true); // true for images
            photoFileList.appendChild(fileItem);
        });
    });

    actionPlanFileInput.addEventListener('change', function (e) {
        actionPlanUploadArea.classList.remove('error');
        document.querySelector('#actionPlanUploadArea ~ .error-message').classList.remove('show');
        const files = Array.from(e.target.files);
        actionPlanFiles = files;

        actionPlanFileList.innerHTML = '';
        clearError('actionPlanFile');

        files.forEach((file, index) => {
            const fileItem = createFileItem(file, index, (idx) => {
                actionPlanFiles = [];
                actionPlanFileInput.value = '';
                actionPlanFileList.innerHTML = '';
            }, false);
            actionPlanFileList.appendChild(fileItem);
        });
    });

    // // Validate file uploads
    // function validateFiles() {
    //     let isValid = true;
    //     // Clear previous errors
    //     photoUploadArea.classList.remove('error');
    //     reportUploadArea.classList.remove('error');

    //     // Validate report file
    //     if (reportFiles.length === 0) {
    //         isValid = false;
    //         reportUploadArea.classList.add('error');
    //         const errorSpan = reportUploadArea.parentElement.querySelector('.error-message');
    //         if (errorSpan) {
    //             errorSpan.textContent = 'Project report is required';
    //             errorSpan.classList.add('show');
    //         }
    //     }

    //     // Validate photo files
    //     if (photoFiles.length < 4 || photoFiles.length > 5) {
    //         isValid = false;
    //         photoUploadArea.classList.add('error');
    //         const errorSpan = photoUploadArea.parentElement.querySelector('.error-message');
    //         if (errorSpan) {
    //             errorSpan.textContent = 'Please upload 4-5 photographs';
    //             errorSpan.classList.add('show');
    //         }
    //     }

    //     return isValid;
    // }

    function validateFiles() {
        let isValid = true;
        // Clear previous errors
        photoUploadArea.classList.remove('error');
        reportUploadArea.classList.remove('error');
        actionPlanUploadArea.classList.remove('error');

        // Validate report file
        if (reportFiles.length === 0) {
            isValid = false;
            reportUploadArea.classList.add('error');
            const errorSpan = reportUploadArea.parentElement.querySelector('.error-message');
            if (errorSpan) {
                errorSpan.textContent = 'Project report is required';
                errorSpan.classList.add('show');
            }
        }

        // Validate action plan file
        if (actionPlanFiles.length === 0) {
            isValid = false;
            actionPlanUploadArea.classList.add('error');
            const errorSpan = actionPlanUploadArea.parentElement.querySelector('.error-message');
            if (errorSpan) {
                errorSpan.textContent = 'Action plan is required';
                errorSpan.classList.add('show');
            }
        }

        // Validate photo files
        if (photoFiles.length < 4 || photoFiles.length > 5) {
            isValid = false;
            photoUploadArea.classList.add('error');
            const errorSpan = photoUploadArea.parentElement.querySelector('.error-message');
            if (errorSpan) {
                errorSpan.textContent = 'Please upload 4-5 photographs';
                errorSpan.classList.add('show');
            }
        }

        return isValid;
    }

    // Show toast notification
    function showToast(title, message, isError = false) {
        const toast = document.getElementById('toast');
        const toastTitle = document.getElementById('toastTitle');
        const toastMessage = document.getElementById('toastMessage');

        toastTitle.textContent = title;
        toastMessage.textContent = message;

        if (isError) {
            toast.classList.add('error');
        } else {
            toast.classList.remove('error');
        }

        toast.classList.add('show');

        setTimeout(() => {
            toast.classList.remove('show');
        }, 5000);
    }

    // Form submission
    form.addEventListener('submit', function (e) {
        e.preventDefault();

        let isValid = true;

        // Validate all fields
        Object.keys(validationRules).forEach(fieldName => {
            const field = document.getElementById(fieldName);
            if (field) {
                const validation = validateField(fieldName, field.value);
                if (!validation.valid) {
                    showError(fieldName, validation.message);
                    isValid = false;
                } else {
                    clearError(fieldName);
                }
            }
        });

        // Validate files
        if (!validateFiles()) {
            isValid = false;
        }

        if (!isValid) {
            showToast('Validation Error', 'Please fix all errors before submitting', true);
            // Scroll to first error
            const firstError = document.querySelector('.error');
            if (firstError) {
                firstError.scrollIntoView({ behavior: 'smooth', block: 'center' });
            }
            return;
        }

        // Simulate form submission
        submitBtn.disabled = true;
        submitBtn.innerHTML = `
        <svg class="btn-icon btn-loading" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
            <circle cx="12" cy="12" r="10"></circle>
        </svg>
        Submitting...
    `;

        // Collect form data
        const formData = new FormData(form);

        // Log form data (in production, send to server)
        console.log('Form Data:');
        for (let [key, value] of formData.entries()) {
            console.log(`${key}: ${value}`);
        }
        console.log('Report Files:', reportFiles);
        console.log('Photo Files:', photoFiles);

        // AJAX call
        var formDatas = new FormData(form);

        alert('Submitting your project report. Please wait...');
        $.ajax({
            url: 'upload.php', // Replace with your server-side script URL
            type: 'POST',
            data: formDatas,
            contentType: false, // Important: Tells jQuery not to set content-type header
            processData: false, // Important: Tells jQuery not to process the data
            success: function (response) {
                console.log('Upload successful:', response);

                // Re-enable submit button
                submitBtn.disabled = false;
                submitBtn.innerHTML = `
                <svg class="btn-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                    <line x1="22" y1="2" x2="11" y2="13"></line>
                    <polygon points="22 2 15 22 11 13 2 9 22 2"></polygon>
                </svg>
                Submit Project Report
            `;

                showToast(
                    'Success',
                    'Project report submitted successfully! You will receive a confirmation email shortly.'
                );

                // Reset form
                form.reset();
                reportFiles = [];
                photoFiles = [];
                reportFileList.innerHTML = '';
                photoFileList.innerHTML = '';
                actionPlanFiles = [];
                actionPlanFileList.innerHTML = '';

                // Scroll to top
                window.scrollTo({ top: 0, behavior: 'smooth' });

                var newURL = "thank-you.php";
                $(location).attr('href', newURL);

            },
            error: function (xhr, status, error) {
                console.error('Upload failed:', error);

                // Re-enable submit button on error too
                submitBtn.disabled = false;
                submitBtn.innerHTML = `
                <svg class="btn-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                    <line x1="22" y1="2" x2="11" y2="13"></line>
                    <polygon points="22 2 15 22 11 13 2 9 22 2"></polygon>
                </svg>
                Submit Project Report
            `;

                showToast('Error', 'Submission failed. Please try again.', true);
            }
        });
    });
})();


// Requirements Modal Functionality
const requirementsBtn = document.getElementById('requirementsBtn');
const requirementsModal = document.getElementById('requirementsModal');
const modalClose = document.getElementById('modalClose');

// Open modal
requirementsBtn.addEventListener('click', function () {
    requirementsModal.classList.add('show');
    document.body.style.overflow = 'hidden';
});

// Close modal
modalClose.addEventListener('click', function () {
    requirementsModal.classList.remove('show');
    document.body.style.overflow = '';
});

// Close modal when clicking outside
requirementsModal.addEventListener('click', function (e) {
    if (e.target === requirementsModal) {
        requirementsModal.classList.remove('show');
        document.body.style.overflow = '';
    }
});

// Close modal with Escape key
document.addEventListener('keydown', function (e) {
    if (e.key === 'Escape' && requirementsModal.classList.contains('show')) {
        requirementsModal.classList.remove('show');
        document.body.style.overflow = '';
    }
});

Fancybox.bind("[data-fancybox]", {
    // Your custom options
    Thumbs: false,
    Toolbar: {
        display: {
            left: [],
            middle: [],
            right: ["close"],
        },
    },
});