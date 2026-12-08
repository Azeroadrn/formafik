/**
 * FormaFIK — Interaksi & Validasi Sisi Klien (Vanilla JavaScript)
 */
document.addEventListener('DOMContentLoaded', () => {
    initDeleteConfirmations();
    initDismissibleAlerts();
    initFileUploadValidators();
    initIpkValidator();
    initCharCounters();
    initAutoFilterSelects();
    initSubmitLoadingState();
});

/**
 * 1. Konfirmasi penghapusan / pembatalan data (.form-delete atau [data-confirm])
 */
function initDeleteConfirmations() {
    document.querySelectorAll('form.form-delete, form[data-confirm]').forEach((form) => {
        form.addEventListener('submit', (event) => {
            const message =
                form.dataset.confirm ||
                'Yakin ingin menghapus data pendaftaran ini secara permanen?';

            if (!window.confirm(message)) {
                event.preventDefault();
            }
        });
    });
}

/**
 * 2. Tombol tutup & auto-dismiss halus pada notifikasi flash (.alert-success / .alert-error)
 */
function initDismissibleAlerts() {
    document.querySelectorAll('.alert-success, .alert-error').forEach((alertEl) => {
        if (alertEl.querySelector('.alert-close')) {
            return;
        }

        const closeBtn = document.createElement('button');
        closeBtn.type = 'button';
        closeBtn.className = 'alert-close';
        closeBtn.setAttribute('aria-label', 'Tutup notifikasi');
        closeBtn.innerHTML = '&times;';

        const dismiss = () => {
            alertEl.classList.add('alert-dismissing');
            window.setTimeout(() => alertEl.remove(), 220);
        };

        closeBtn.addEventListener('click', dismiss);
        alertEl.appendChild(closeBtn);

        // Hanya auto-dismiss pesan sukses agar pesan error tetap terbaca
        if (alertEl.classList.contains('alert-success')) {
            let timer = window.setTimeout(dismiss, 6000);
            alertEl.addEventListener('mouseenter', () => window.clearTimeout(timer));
            alertEl.addEventListener('mouseleave', () => {
                timer = window.setTimeout(dismiss, 3000);
            });
        }
    });
}

/**
 * 3. Validasi ukuran & ekstensi berkas + pratinjau langsung (Gambar / PDF)
 */
function initFileUploadValidators() {
    document.querySelectorAll('input[type="file"][name="file_berkas"]').forEach((input) => {
        const container = input.closest('.upload-box, .form-group, .form-field') || input.parentElement;
        const errorEl =
            container.querySelector('[data-file-error]') ||
            document.getElementById('peringatan-file');
        const infoEl =
            container.querySelector('[data-file-info]') ||
            document.getElementById('info-file') ||
            document.getElementById('file-size-info');
        const previewEl = container.querySelector('[data-file-preview]');

        const maxMb = parseFloat(input.dataset.maxMb || '2');
        const maxBytes = maxMb * 1024 * 1024;
        const allowedExt = (input.dataset.allowedExt || 'pdf,jpg,jpeg,png')
            .split(',')
            .map((ext) => ext.trim().toLowerCase())
            .filter(Boolean);

        let activeObjectUrl = null;

        const clearPreview = () => {
            if (activeObjectUrl) {
                URL.revokeObjectURL(activeObjectUrl);
                activeObjectUrl = null;
            }
            if (previewEl) {
                previewEl.innerHTML = '';
                previewEl.style.display = 'none';
            }
        };

        const validateFile = () => {
            if (errorEl) errorEl.style.display = 'none';
            if (infoEl) infoEl.style.display = 'none';
            clearPreview();

            const file = input.files && input.files[0];
            if (!file) return true;

            const ext = (file.name.split('.').pop() || '').toLowerCase();
            if (allowedExt.length > 0 && !allowedExt.includes(ext)) {
                if (errorEl) {
                    errorEl.textContent = `Format .${ext || '?'} tidak didukung. Gunakan: ${allowedExt.join(', ').toUpperCase()}.`;
                    errorEl.style.display = 'block';
                }
                input.value = '';
                return false;
            }

            if (file.size > maxBytes) {
                const sizeMb = (file.size / (1024 * 1024)).toFixed(2);
                if (errorEl) {
                    errorEl.textContent = `Ukuran berkas (${sizeMb} MB) melebihi batas maksimal ${maxMb} MB.`;
                    errorEl.style.display = 'block';
                }
                input.value = '';
                return false;
            }

            const sizeMb = (file.size / (1024 * 1024)).toFixed(2);
            if (infoEl) {
                infoEl.textContent = `Berkas siap diunggah: ${file.name} (${sizeMb} MB)`;
                infoEl.style.display = 'block';
            }

            if (previewEl) {
                if (file.type.startsWith('image/')) {
                    activeObjectUrl = URL.createObjectURL(file);
                    const img = document.createElement('img');
                    img.src = activeObjectUrl;
                    img.alt = `Pratinjau ${file.name}`;
                    img.className = 'upload-preview-img';
                    previewEl.appendChild(img);
                    previewEl.style.display = 'block';
                } else if (ext === 'pdf') {
                    const chip = document.createElement('div');
                    chip.className = 'upload-preview-pdf';
                    chip.textContent = `PDF: ${file.name} (${sizeMb} MB)`;
                    previewEl.appendChild(chip);
                    previewEl.style.display = 'block';
                }
            }

            return true;
        };

        input.addEventListener('change', validateFile);

        const parentForm = input.closest('form');
        if (parentForm) {
            parentForm.addEventListener('submit', (event) => {
                const file = input.files && input.files[0];
                if (file && !validateFile()) {
                    event.preventDefault();
                }
            });
        }
    });
}

/**
 * 4. Validasi rentang nilai IPK (0.00 - 4.00) secara langsung
 */
function initIpkValidator() {
    const inputIpk = document.getElementById('ipk');
    const peringatanIpk = document.getElementById('peringatan-ipk');
    if (!inputIpk || !peringatanIpk) return;

    const checkIpk = (allowEmpty) => {
        if (allowEmpty && inputIpk.value.trim() === '') {
            peringatanIpk.style.display = 'none';
            return true;
        }
        const nilai = parseFloat(inputIpk.value);
        const valid = !Number.isNaN(nilai) && nilai >= 0 && nilai <= 4;
        peringatanIpk.style.display = valid ? 'none' : 'block';
        return valid;
    };

    inputIpk.addEventListener('input', () => checkIpk(true));

    const form = inputIpk.closest('form');
    if (form) {
        form.addEventListener('submit', (event) => {
            if (!checkIpk(false)) {
                event.preventDefault();
                inputIpk.focus();
            }
        });
    }
}

/**
 * 5. Penghitung karakter langsung pada kolom alasan bergabung
 */
function initCharCounters() {
    document.querySelectorAll('[data-char-counter]').forEach((field) => {
        const counterId = field.dataset.charCounter;
        const counterEl = document.getElementById(counterId);
        if (!counterEl) return;

        const updateCount = () => {
            const len = field.value.trim().length;
            counterEl.textContent = `${len} karakter`;
        };

        field.addEventListener('input', updateCount);
        updateCount();
    });
}

/**
 * 6. Auto-submit dropdown filter di halaman admin agar penyaringan lebih cepat
 */
function initAutoFilterSelects() {
    document.querySelectorAll('select[data-auto-submit]').forEach((select) => {
        select.addEventListener('change', () => {
            const form = select.closest('form');
            if (form) form.submit();
        });
    });
}

/**
 * 7. Cegah klik ganda saat form sedang dikirim
 */
function initSubmitLoadingState() {
    document.querySelectorAll('form').forEach((form) => {
        form.addEventListener('submit', (event) => {
            if (event.defaultPrevented) return;

            const submitBtn = form.querySelector('button[type="submit"][data-loading-text]');
            if (!submitBtn || submitBtn.disabled) return;

            submitBtn.disabled = true;
            submitBtn.setAttribute('aria-busy', 'true');
            submitBtn.textContent = submitBtn.dataset.loadingText;
        });
    });
}
