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
    initOrmawaInlineEditor();
    initOrmawaStatusToggle();
    initAdminStatusUpdater();
    initAdminNoteModal();
});

function getCsrfToken() {
    const meta = document.querySelector('meta[name="csrf-token"]');
    return meta ? meta.getAttribute('content') : '';
}

function showInlineToast(toastEl, message, isError = false) {
    if (!toastEl) return;
    toastEl.className = isError ? 'alert-error' : 'alert-success';
    toastEl.textContent = message;
    toastEl.style.display = 'flex';
    window.clearTimeout(toastEl._hideTimer);
    toastEl._hideTimer = window.setTimeout(() => {
        toastEl.style.display = 'none';
    }, 4500);
}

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
        if (alertEl.id === 'ormawa-live-toast' || alertEl.id === 'admin-status-toast') {
            return;
        }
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

/**
 * 8. Mode Edit Inline + Chip Editor Interaktif untuk Detail ORMAWA (Admin)
 */
function initOrmawaInlineEditor() {
    const toggleBtn = document.getElementById('btn-toggle-edit-ormawa');
    const cancelBtn = document.getElementById('btn-cancel-edit-ormawa');
    const panel = document.getElementById('ormawa-edit-panel');

    const setOpen = (open) => {
        if (!panel || !toggleBtn) return;
        panel.style.display = open ? 'block' : 'none';
        toggleBtn.setAttribute('aria-expanded', open ? 'true' : 'false');
        toggleBtn.textContent = open ? 'Tutup Mode Edit' : 'Edit Detail ORMAWA';
        if (open) {
            panel.scrollIntoView({ behavior: 'smooth', block: 'start' });
        }
    };

    if (toggleBtn && panel) {
        toggleBtn.addEventListener('click', () => {
            const isOpen = panel.style.display !== 'none';
            setOpen(!isOpen);
        });
    }

    if (cancelBtn) {
        cancelBtn.addEventListener('click', () => setOpen(false));
    }

    // Chip Editor (Divisi & Program Kerja)
    document.querySelectorAll('[data-chip-editor]').forEach((editor) => {
        const hiddenInput = editor.querySelector('[data-chip-hidden]');
        const listEl = editor.querySelector('[data-chip-list]');
        const textInput = editor.querySelector('[data-chip-input]');
        const addBtn = editor.querySelector('[data-chip-add]');

        if (!hiddenInput || !listEl || !textInput || !addBtn) return;

        let items = hiddenInput.value
            .split(',')
            .map((v) => v.trim())
            .filter(Boolean);

        const sync = () => {
            hiddenInput.value = items.join(', ');
            listEl.innerHTML = '';

            if (items.length === 0) {
                const empty = document.createElement('span');
                empty.className = 'muted';
                empty.style.fontSize = '0.82rem';
                empty.textContent = 'Belum ada item. Tambahkan di bawah.';
                listEl.appendChild(empty);
                return;
            }

            items.forEach((item, index) => {
                const chip = document.createElement('span');
                chip.className = 'chip-item';

                const label = document.createElement('span');
                label.textContent = item;

                const removeBtn = document.createElement('button');
                removeBtn.type = 'button';
                removeBtn.className = 'chip-remove';
                removeBtn.setAttribute('aria-label', `Hapus ${item}`);
                removeBtn.innerHTML = '&times;';
                removeBtn.addEventListener('click', () => {
                    items.splice(index, 1);
                    sync();
                });

                chip.appendChild(label);
                chip.appendChild(removeBtn);
                listEl.appendChild(chip);
            });
        };

        const addValue = () => {
            const raw = textInput.value.trim();
            if (!raw) return;

            raw.split(',')
                .map((v) => v.trim())
                .filter(Boolean)
                .forEach((val) => {
                    const exists = items.some((existing) => existing.toLowerCase() === val.toLowerCase());
                    if (!exists) {
                        items.push(val);
                    }
                });

            textInput.value = '';
            sync();
            textInput.focus();
        };

        addBtn.addEventListener('click', addValue);
        textInput.addEventListener('keydown', (event) => {
            if (event.key === 'Enter') {
                event.preventDefault();
                addValue();
            }
        });

        const parentForm = editor.closest('form');
        if (parentForm) {
            parentForm.addEventListener('submit', () => {
                if (textInput.value.trim() !== '') {
                    addValue();
                }
            });
        }

        sync();
    });
}

/**
 * 9. Toggle Cepat Buka/Tutup Rekrutmen ORMAWA via fetch() (Realtime tanpa reload)
 */
function initOrmawaStatusToggle() {
    const btn = document.getElementById('btn-toggle-ormawa-status');
    if (!btn) return;

    const statusChip = document.getElementById('ormawa-status-chip');
    const chipText = statusChip ? statusChip.querySelector('[data-status-chip-text]') : null;
    const factStatus = document.getElementById('fact-status-rekrutmen');
    const editStatusSelect = document.getElementById('edit_status_rekrutmen');
    const toast = document.getElementById('ormawa-live-toast');

    btn.addEventListener('click', async () => {
        const url = btn.dataset.url;
        if (!url || btn.disabled) return;

        const originalLabel = btn.textContent;
        btn.disabled = true;
        btn.textContent = 'Memperbarui...';

        try {
            const response = await fetch(url, {
                method: 'PATCH',
                headers: {
                    'X-CSRF-TOKEN': getCsrfToken(),
                    'Accept': 'application/json',
                    'Content-Type': 'application/json',
                },
                body: JSON.stringify({}),
            });

            if (!response.ok) {
                throw new Error('Gagal memperbarui status rekrutmen.');
            }

            const data = await response.json();
            const isBuka = data.status_rekrutmen === 'Buka';

            btn.dataset.status = data.status_rekrutmen;
            btn.textContent = isBuka ? 'Tutup Rekrutmen' : 'Buka Rekrutmen';

            if (statusChip) {
                statusChip.classList.toggle('is-open', isBuka);
                statusChip.classList.toggle('is-closed', !isBuka);
            }
            if (chipText) {
                chipText.textContent = `Rekrutmen ${data.status_rekrutmen}`;
            }
            if (factStatus) {
                factStatus.textContent = data.status_rekrutmen;
            }
            if (editStatusSelect) {
                editStatusSelect.value = data.status_rekrutmen;
            }

            showInlineToast(toast, data.message || 'Status rekrutmen berhasil diperbarui.');
        } catch (err) {
            btn.textContent = originalLabel;
            showInlineToast(toast, err.message || 'Terjadi kesalahan jaringan.', true);
        } finally {
            btn.disabled = false;
        }
    });
}

/**
 * 10. Update Status Pendaftaran Realtime dari Dropdown Tabel Admin (/admin/pendaftaran)
 */
function getStatusToneClass(status) {
    switch (status) {
        case 'Diterima':
            return 'is-diterima';
        case 'Perlu Revisi':
            return 'is-revisi';
        case 'Ditolak':
            return 'is-ditolak';
        default:
            return 'is-terkirim';
    }
}

function applyStatusTone(selectEl, status) {
    selectEl.classList.remove('is-terkirim', 'is-revisi', 'is-diterima', 'is-ditolak');
    selectEl.classList.add(getStatusToneClass(status));
}

function initAdminStatusUpdater() {
    const toast = document.getElementById('admin-status-toast');

    document.querySelectorAll('select[data-status-select]').forEach((select) => {
        let prevValue = select.value;

        select.addEventListener('change', async () => {
            const url = select.dataset.url;
            const id = select.dataset.id;
            const newStatus = select.value;
            select.disabled = true;

            try {
                const response = await fetch(url, {
                    method: 'PATCH',
                    headers: {
                        'X-CSRF-TOKEN': getCsrfToken(),
                        'Accept': 'application/json',
                        'Content-Type': 'application/json',
                    },
                    body: JSON.stringify({ status_pendaftaran: newStatus }),
                });

                if (!response.ok) {
                    throw new Error('Gagal mengubah status pendaftar.');
                }

                const data = await response.json();
                prevValue = data.status_pendaftaran;
                applyStatusTone(select, data.status_pendaftaran);

                const row = document.querySelector(`[data-pendaftaran-row="${id}"]`);
                const noteBtn = row ? row.querySelector('[data-open-note-modal]') : null;
                if (noteBtn) {
                    noteBtn.dataset.status = data.status_pendaftaran;
                }

                showInlineToast(toast, data.message || 'Status pendaftaran diperbarui.');
            } catch (err) {
                select.value = prevValue;
                applyStatusTone(select, prevValue);
                showInlineToast(toast, err.message || 'Terjadi kesalahan saat menyimpan status.', true);
            } finally {
                select.disabled = false;
            }
        });
    });
}

/**
 * 11. Modal Status & Catatan Admin di Halaman Data Pendaftar (/admin/pendaftaran)
 */
function initAdminNoteModal() {
    const modal = document.getElementById('modal-catatan-admin');
    const form = document.getElementById('form-catatan-admin');
    const subEl = document.getElementById('modal-catatan-sub');
    const statusSelect = document.getElementById('modal-status-select');
    const catatanText = document.getElementById('modal-catatan-text');
    const toast = document.getElementById('admin-status-toast');

    if (!modal || !form) return;

    let activeRowId = null;

    const closeModal = () => {
        modal.hidden = true;
        activeRowId = null;
    };

    document.querySelectorAll('[data-open-note-modal]').forEach((btn) => {
        btn.addEventListener('click', () => {
            activeRowId = btn.dataset.id;
            form.action = btn.dataset.url;
            if (subEl) {
                subEl.textContent = `${btn.dataset.nama} — ${btn.dataset.ormawa}`;
            }
            if (statusSelect) {
                statusSelect.value = btn.dataset.status || 'Berkas Terkirim';
            }
            if (catatanText) {
                catatanText.value = btn.dataset.catatan || '';
            }
            modal.hidden = false;
            if (catatanText) catatanText.focus();
        });
    });

    modal.querySelectorAll('[data-close-note-modal]').forEach((btn) => {
        btn.addEventListener('click', closeModal);
    });

    modal.addEventListener('click', (event) => {
        if (event.target === modal) {
            closeModal();
        }
    });

    document.addEventListener('keydown', (event) => {
        if (event.key === 'Escape' && !modal.hidden) {
            closeModal();
        }
    });

    form.addEventListener('submit', async (event) => {
        event.preventDefault();
        const submitBtn = form.querySelector('button[type="submit"]');
        const originalText = submitBtn ? submitBtn.textContent : 'Simpan Keputusan';
        if (submitBtn) {
            submitBtn.disabled = true;
            submitBtn.textContent = 'Menyimpan...';
        }

        try {
            const response = await fetch(form.action, {
                method: 'PATCH',
                headers: {
                    'X-CSRF-TOKEN': getCsrfToken(),
                    'Accept': 'application/json',
                    'Content-Type': 'application/json',
                },
                body: JSON.stringify({
                    status_pendaftaran: statusSelect.value,
                    catatan_admin: catatanText.value,
                }),
            });

            if (!response.ok) {
                throw new Error('Gagal menyimpan keputusan dan catatan.');
            }

            const data = await response.json();

            if (activeRowId) {
                const row = document.querySelector(`[data-pendaftaran-row="${activeRowId}"]`);
                if (row) {
                    const rowSelect = row.querySelector('[data-status-select]');
                    if (rowSelect) {
                        rowSelect.value = data.status_pendaftaran;
                        applyStatusTone(rowSelect, data.status_pendaftaran);
                    }
                    const noteBtn = row.querySelector('[data-open-note-modal]');
                    if (noteBtn) {
                        noteBtn.dataset.status = data.status_pendaftaran;
                        noteBtn.dataset.catatan = data.catatan_admin || '';
                        noteBtn.textContent = data.catatan_admin ? 'Edit Catatan' : '+ Catatan';
                    }
                    const noteP = row.querySelector(`[data-row-note="${activeRowId}"]`);
                    if (noteP) {
                        noteP.textContent = data.catatan_admin || '';
                        noteP.style.display = data.catatan_admin ? 'block' : 'none';
                    }
                }
            }

            closeModal();
            showInlineToast(toast, data.message || 'Keputusan & catatan berhasil disimpan.');
        } catch (err) {
            showInlineToast(toast, err.message || 'Terjadi kesalahan saat menyimpan catatan.', true);
        } finally {
            if (submitBtn) {
                submitBtn.disabled = false;
                submitBtn.textContent = originalText;
            }
        }
    });
}
