document.querySelectorAll('.role-btn').forEach(button => {
    button.addEventListener('click', function () {
        // Hapus class role-selected dari semua tombol
        document.querySelectorAll('.role-btn').forEach(btn => btn.classList.remove('role-selected'));

        // Tambahkan class role-selected pada tombol yang diklik
        this.classList.add('role-selected');

        // Set role pada input tersembunyi
        const role = this.dataset.role;
        document.getElementById('role').value = role;

        // Aktifkan tombol "Lanjut"
        const submitButton = document.getElementById('submit-btn');
        submitButton.disabled = false;
        submitButton.style.opacity = 1;

        // Ganti action form berdasarkan role yang dipilih
        const form = document.getElementById('role-form');
        form.action = `/register/${role}`;
    });
});

// Disable tombol "Lanjut" ketika role belum dipilih
document.getElementById('role-form').addEventListener('submit', function (e) {
    const role = document.getElementById('role').value;
    if (!role) {
        e.preventDefault();
    }
});

document.addEventListener('DOMContentLoaded', function () {
    const form = document.getElementById('register-form');

    form.addEventListener('submit', function (e) {
        e.preventDefault(); // Prevent default form submission

        // Clear any previous errors
        document.querySelectorAll('.invalid-feedback').forEach(el => el.remove());
        document.querySelectorAll('.is-invalid').forEach(el => el.classList.remove('is-invalid'));

        // Collect form data
        const formData = new FormData(form);

        // AJAX request
        fetch(form.action, {
            method: 'POST',
            body: formData,
            headers: {
                'X-Requested-With': 'XMLHttpRequest', // To recognize it as AJAX
            }
        })
        .then(response => response.json())
        .then(data => {
            if (data.errors) {
                // Handle and display validation errors
                for (const [field, messages] of Object.entries(data.errors)) {
                    const input = form.querySelector(`[name="${field}"]`);
                    input.classList.add('is-invalid');

                    const errorDiv = document.createElement('div');
                    errorDiv.classList.add('invalid-feedback');
                    errorDiv.textContent = messages[0]; // Show first error message
                    input.after(errorDiv);
                }
            } else if (data.redirect) {
                // Redirect to the specified URL on successful registration
                window.location.href = data.redirect;
            }
        })
        .catch(error => console.error('Error:', error));
    });
});

$(document).ready(function() {
    $(document).on('click', '.tab-link', function(e) {
        e.preventDefault();
        var tabID = $(this).data('tab');

        if ($(this).hasClass('active')) {
            $('#' + tabID).fadeIn(300);
            $('.tab-link').removeClass('active');
        } else {
            $('.tab-link').removeClass('active');
            $(this).addClass('active');
            $('.tab-pane').fadeOut(300);
            $('#' + tabID).delay(300).fadeIn(400);
        }
    });
});