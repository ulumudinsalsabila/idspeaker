var roleForm = document.getElementById('role-form');
if (roleForm) {
    document.querySelectorAll('.role-btn').forEach(button => {
        button.addEventListener('click', function () {
            document.querySelectorAll('.role-btn').forEach(btn => btn.classList.remove('role-selected'));
            this.classList.add('role-selected');
            var role = this.dataset.role;
            var roleInput = document.getElementById('role') || document.getElementById('role-speaker');
            if (roleInput) roleInput.value = role;
            var submitButton = document.getElementById('submit-btn');
            if (submitButton) { submitButton.disabled = false; submitButton.style.opacity = 1; }
            roleForm.action = '/register/' + role;
        });
    });
    roleForm.addEventListener('submit', function (e) {
        var roleInput = document.getElementById('role') || document.getElementById('role-speaker');
        var role = roleInput ? roleInput.value : '';
        if (!role) e.preventDefault();
    });
}

document.addEventListener('DOMContentLoaded', function () {
    var form = document.getElementById('register-form');
    if (!form) return;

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