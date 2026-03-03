document.addEventListener("DOMContentLoaded", function () {
    // update data profile
    const editButton = document.getElementById("edit-profile-button");
    const confirmModal = new bootstrap.Modal(document.getElementById("confirmModal"));
    const confirmSaveButton = document.getElementById("confirmSaveButton");
    const profileForm = document.getElementById("profile-form");
    const photoForm = document.getElementById("photo-form");

    let editMode = false;
    const initialEmail = document.getElementById("email-input").value;

    editButton.addEventListener("click", function (e) {
        e.preventDefault();

        if (!editMode) {
            // Enable edit mode
            toggleEditMode(true);
            editButton.textContent = "Simpan Perubahan";
        } else {
            // Check if the email has changed
            const currentEmail = document.getElementById("email-input").value;
            if (currentEmail !== initialEmail) {
                // Show the confirmation modal if the email has changed
                confirmModal.show();
            } else {
                // Save the profile data directly if the email hasn't changed
                saveProfileData();
            }
        }
    });

    confirmSaveButton.addEventListener("click", function () {
        // Save data if confirmed
        saveProfileData();
        confirmModal.hide();
    });

    function toggleEditMode(enable) {
        const fields = ["fullname", "email", "phone"];
        fields.forEach(field => {
            document.getElementById(`${field}-text`).classList.toggle("display-zero", enable);
            document.getElementById(`${field}-input`).classList.toggle("display-zero", !enable);
        });
        editMode = enable;
    }

    function toggleEditPasswordMode(enable) {
        const fields = ["current-password", "new-password", "confirm-password"];
        fields.forEach(field => {
            document.getElementById(`${field}-input`).classList.toggle("display-zero", !enable);
        });
        editMode = enable;
    }

    function saveProfileData() {
        const token = document.querySelector('input[name="_token"]').value;
        const data = {
            fullname: document.getElementById("fullname-input").value,
            email: document.getElementById("email-input").value,
            phone_number: document.getElementById("phone-input").value,
            current_password: document.getElementById("current-password-input").value,
            new_password: document.getElementById("new-password-input").value,
            new_password_confirmation: document.getElementById("confirm-password-input").value
        };
        
        document.querySelectorAll('.invalid-feedback').forEach(el => el.remove());
        document.querySelectorAll('.is-invalid').forEach(el => el.classList.remove('is-invalid'));
    
        fetch(profileForm.action, {
            method: "POST",
            headers: {
                "Content-Type": "application/json",
                "X-CSRF-TOKEN": token, // Include CSRF token here
                "X-Requested-With": "XMLHttpRequest"
            },
            body: JSON.stringify(data)
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                // Update display with new values and exit edit mode
                document.getElementById("fullname-text").textContent = data.fullname;
                document.getElementById("email-text").textContent = data.email;
                document.getElementById("phone-text").textContent = data.phone_number;
                toggleEditMode(false);
                editButton.textContent = "Ubah Profil";
                $('#current-password-form-row').addClass('display-zero');
                $('#password-form-row').addClass('display-zero');
                $('#confirm-password-row').addClass('display-zero');
                $('.link-update-password').css('display', 'table-row');
                $('#current-password-input').val('');
                $('#new-password-input').val('');
                $('#confirm-password-input').val('');

                showMessage('Perubahan profil berhasil disimpan.', 'success');
            } else {
                for (const [field, messages] of Object.entries(data.errors)) {
                    const input = profileForm.querySelector(`[name="${field}"]`);
                    input.classList.add('is-invalid');

                    const errorDiv = document.createElement('div');
                    errorDiv.classList.add('invalid-feedback');
                    errorDiv.textContent = messages[0]; // Show first error message
                    input.after(errorDiv);
                }
            }
        })
        .catch(error => {
            console.error("Error:", error);
            showMessage("Terjadi kesalahan pada sistem. Silakan coba beberapa saat lagi.", 'danger');
        });
    }
   
    // update password
    const updatePasswordLink = document.getElementById("update-password-link");

    updatePasswordLink.addEventListener("click", function () {
        $('#current-password-form-row').removeClass('display-zero');
        $('#password-form-row').removeClass('display-zero');
        $('#confirm-password-row').removeClass('display-zero');
        $('.link-update-password').css('display', 'none');
        toggleEditPasswordMode(true);
        editButton.textContent = "Simpan Perubahan";
    });

    // update photo profile
    const editPhotoOverlay = document.getElementById("edit-photo-overlay");
    const photoUploadInput = document.getElementById("photo-upload-input");
    const profileImage = document.getElementById("profile-image");

    // Open file input dialog when clicking "Edit Photo" overlay
    editPhotoOverlay.addEventListener("click", function () {
        photoUploadInput.click();
    });

    // Handle file selection and upload
    photoUploadInput.addEventListener("change", function () {
        if (this.files && this.files[0]) {
            const formData = new FormData(photoForm);
        
            fetch(photoForm.action, {
                method: "POST",
                headers: {
                    "X-CSRF-TOKEN": document.querySelector('input[name="_token"]').value,
                    "X-Requested-With": "XMLHttpRequest"
                },
                body: formData
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    // Update profile image on page with new path
                    profileImage.src = data.user_img_url;
                    showMessage("Foto profil berhasil diperbarui.", "success");
                } else {
                    showMessage("Gagal memperbarui foto profil.", "danger");
                }
            })
            .catch(error => {
                console.error("Error:", error);
                showMessage("Terjadi kesalahan pada sistem.", "danger");
            });
        }
    });
});
