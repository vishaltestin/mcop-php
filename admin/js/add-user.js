// Check if we're in edit mode (URL parameter)
const urlParams = new URLSearchParams(window.location.search);
const editMode = urlParams.get('edit');
const userId = urlParams.get('id');

$(document).ready(function () {
    // Initialize page based on mode
    if (editMode && userId) {
        initializeEditMode(userId);
    }

    // Form submission
    $('#userForm').on('submit', function (e) {
        e.preventDefault();
        saveUser();
    });


    // Delete button
    $('#deleteBtn').on('click', function () {
        deleteUser();
    });

    // Reset password button
    $('#resetPasswordBtn').on('click', function () {
        showResetPasswordModal();
    });

    // Confirm reset password
    $('#confirmResetBtn').on('click', function () {
        resetPassword();
    });
});

function initializeEditMode(userId) {
    // Update page titles
    $('#page-icon').removeClass('fa-user-plus').addClass('fa-user-edit');
    $('#page-title').text('Edit User');
    $('#form-title').text('Edit User Information');
    $('#submit-text').text('Update User');

    // Show delete button and reset password section
    $('#deleteBtn').show();
    $('#passwordSection').hide();
    $('#resetPasswordSection').show();

    // Load user data (in real app, this would be an API call)
    loadUserData(userId);
}

function loadUserData(userId) {
    // Mock user data - in real app, fetch from API
    const userData = {
        id: userId,
        firstName: 'Sarah',
        lastName: 'Johnson',
        email: 'sarah.johnson@example.com',
        phone: '+1-555-0123',
        role: 'expert',
        status: 'active',
        department: 'Engineering',
        specialization: 'Sustainable Development, Urban Planning'
    };

    // Populate form fields
    $('#userId').val(userData.id);
    $('#firstName').val(userData.firstName);
    $('#lastName').val(userData.lastName);
    $('#email').val(userData.email);
    $('#phone').val(userData.phone);
    $('#role').val(userData.role);
    $('#status').val(userData.status);
    $('#department').val(userData.department);
    $('#specialization').val(userData.specialization);

    // Set name for reset password modal
    $('#resetUserName').text(userData.firstName + ' ' + userData.lastName);
}

function saveUser() {
    const formData = {
        id: $('#userId').val(),
        firstName: $('#firstName').val(),
        lastName: $('#lastName').val(),
        email: $('#email').val(),
        phone: $('#phone').val(),
        role: $('#role').val(),
        status: $('#status').val(),
        department: $('#department').val(),
        specialization: $('#specialization').val()
    };

    // Add password only for new users
    if (!formData.id) {
        formData.password = $('#password').val();
    }

    // Validate passwords match for new users
    if (!formData.id && $('#password').val() !== $('#confirmPassword').val()) {
        Swal.fire({
            icon: 'error',
            title: 'Password Mismatch',
            text: 'Passwords do not match. Please try again.'
        });
        return;
    }

    // Simulate API call
    Swal.fire({
        title: 'Saving...',
        text: 'Please wait',
        allowOutsideClick: false,
        didOpen: () => {
            Swal.showLoading();
        }
    });

    setTimeout(() => {
        Swal.fire({
            icon: 'success',
            title: formData.id ? 'User Updated' : 'User Created',
            text: formData.id ? 'User information has been updated successfully.' : 'New user has been created successfully.',
            confirmButtonText: 'OK'
        }).then(() => {
            window.location.href = 'user-management.html';
        });
    }, 1500);
}

function deleteUser() {
    const userName = $('#firstName').val() + ' ' + $('#lastName').val();

    Swal.fire({
        title: 'Delete User?',
        text: `Are you sure you want to delete ${userName}? This action cannot be undone.`,
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#d33',
        cancelButtonColor: '#3085d6',
        confirmButtonText: 'Yes, delete it!',
        cancelButtonText: 'Cancel'
    }).then((result) => {
        if (result.isConfirmed) {
            // Simulate API call
            Swal.fire({
                title: 'Deleting...',
                text: 'Please wait',
                allowOutsideClick: false,
                didOpen: () => {
                    Swal.showLoading();
                }
            });

            setTimeout(() => {
                Swal.fire({
                    icon: 'success',
                    title: 'User Deleted',
                    text: 'User has been deleted successfully.',
                    confirmButtonText: 'OK'
                }).then(() => {
                    window.location.href = 'user-management.html';
                });
            }, 1500);
        }
    });
}

function showResetPasswordModal() {
    $('#resetPasswordModal').modal('show');
}

function resetPassword() {
    const newPassword = $('#newPassword').val();
    const confirmNewPassword = $('#confirmNewPassword').val();

    if (!newPassword || !confirmNewPassword) {
        Swal.fire({
            icon: 'error',
            title: 'Missing Information',
            text: 'Please fill in both password fields.'
        });
        return;
    }

    if (newPassword !== confirmNewPassword) {
        Swal.fire({
            icon: 'error',
            title: 'Password Mismatch',
            text: 'Passwords do not match. Please try again.'
        });
        return;
    }

    // Simulate API call
    Swal.fire({
        title: 'Resetting Password...',
        text: 'Please wait',
        allowOutsideClick: false,
        didOpen: () => {
            Swal.showLoading();
        }
    });

    setTimeout(() => {
        $('#resetPasswordModal').modal('hide');
        Swal.fire({
            icon: 'success',
            title: 'Password Reset',
            text: 'Password has been reset successfully.',
            confirmButtonText: 'OK'
        });
    }, 1500);
}


$(document).ready(function () {
    $('#state').SumoSelect({
        placeholder: 'Select State',
        selectAll: true,
        search: true,
        searchText: 'Search...',
        okCancelInMulti: true
    });
});
