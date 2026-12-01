document.addEventListener('DOMContentLoaded', () => {
    document.querySelectorAll('.form-delete').forEach((form) => {
        form.addEventListener('submit', (e) => {
            if (!confirm('Yakin ingin menghapus data pendaftaran ini secara permanen?')) {
                e.preventDefault();
            }
        });
    });

    const fileInput = document.querySelector('input[type="file"][name="file_berkas"]');
    const fileInfo = document.getElementById('file-size-info');
    if (fileInput && fileInfo) {
        fileInput.addEventListener('change', () => {
            const file = fileInput.files[0];
            if (!file) return;
            const sizeMB = (file.size / (1024 * 1024)).toFixed(2);
            fileInfo.textContent = `Berkas dipilih: ${file.name} (${sizeMB} MB)`;
            fileInfo.style.color = file.size > 2 * 1024 * 1024 ? '#ef4444' : '#22c55e';
        });
    }
});
