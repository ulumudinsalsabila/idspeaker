document.addEventListener('DOMContentLoaded', function () {
    const form = document.getElementById('quotationForm');
    const generateButton = document.getElementById('btn-generate');

    form.addEventListener('input', function () {
        const isFormValid = form.checkValidity();
        if (isFormValid) {
            generateButton.removeAttribute('disabled');
        } else {
            generateButton.setAttribute('disabled', true);
        }
    });

    if (generateButton) {
        generateButton.addEventListener('click', function (event) {
            event.preventDefault();

            const formData = new FormData(form);
            let client_name = $('input[name=client_name]').val();

            fetch(form.action, {
                method: 'POST',
                body: formData
            })
            .then(response => response.blob())
            .then(blob => {
                const url = window.URL.createObjectURL(blob);
                const a = document.createElement('a');
                a.href = url;
                a.download = 'Lifeguru_Quotation_' + client_name + '.pdf';
                document.body.appendChild(a);
                a.click();
                a.remove();
            })
            .then(() => {
                setTimeout(function() {
                    location.replace('/reservation-detail/' + encryptedEventId);
                }, 1000);
            })
            .catch(error => {
                console.error('Error generating quotation:', error);
            });
        });
    }
});
