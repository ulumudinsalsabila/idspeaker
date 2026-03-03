document.getElementById('paymentProof').addEventListener('change', function(event) {
    const fileInput = event.target;
    const previewImage = document.getElementById('previewImage');

    if (fileInput.files && fileInput.files[0]) {
        const reader = new FileReader();

        reader.onload = function(e) {
            previewImage.src = e.target.result;
            previewImage.style.display = 'block';
        };

        reader.readAsDataURL(fileInput.files[0]);
        $('#submit-upload').removeAttr('disabled');
    } else {
        previewImage.src = '';
        previewImage.style.display = 'none';
        $('#submit-upload').attr('disabled', true);
    }
});

function displayFileName() {
    const input = document.getElementById('paymentProof');
    const fileName = input.files[0]?.name || 'Belum ada file yang dipilih';
    document.getElementById('fileName').textContent = fileName;
}

function copyToClipboard(text) {
    // Buat elemen input sementara untuk menyalin teks
    const tempInput = document.createElement('input');
    tempInput.value = text; // Masukkan teks yang akan disalin
    document.body.appendChild(tempInput);
    tempInput.select(); // Pilih teks di input
    document.execCommand('copy'); // Salin teks ke clipboard
    document.body.removeChild(tempInput); // Hapus elemen sementara
    
    // Tampilkan notifikasi
    showMessage('Nomor rekening berhasil disalin!', 'info');
}