/**
 * Skrip Frontend Fetch/AJAX untuk Integrasi REST API Artikel
 * Praktikum 12 - Integrasi API dan Web Dinamis
 *
 * Seluruh rendering data dari server menggunakan document.createElement,
 * textContent, dan replaceChildren (tanpa innerHTML) untuk mencegah XSS.
 */
(() => {
    const container = document.getElementById('daftar-artikel');
    if (!container) {
        return;
    }

    const apiUrl = container.dataset.api || '';
    const isLoggedIn = container.dataset.loggedIn === '1';
    const pesanEl = document.getElementById('pesan-api');
    const form = document.getElementById('form-artikel');
    const formTitle = document.getElementById('form-artikel-title');
    const artikelIdInput = document.getElementById('artikel-id');
    const judulInput = document.getElementById('judul');
    const isiInput = document.getElementById('isi');
    const submitBtn = document.getElementById('btn-simpan-artikel');
    const cancelEditBtn = document.getElementById('btn-batal-edit');
    const refreshBtn = document.getElementById('btn-refresh-artikel');

    /**
     * Mengambil token CSRF dari tag meta di halaman.
     */
    function getCsrfToken() {
        const meta = document.querySelector('meta[name="csrf-token"]');
        return meta ? meta.getAttribute('content') || '' : '';
    }

    /**
     * Menampilkan pesan umpan balik pada elemen aria-live dengan kelas status.
     */
    function showFeedback(message, type) {
        if (!pesanEl) {
            return;
        }
        pesanEl.className = 'api-feedback';
        if (type === 'success') {
            pesanEl.classList.add('alert', 'alert-success');
        } else if (type === 'error') {
            pesanEl.classList.add('alert', 'alert-danger');
        } else if (type === 'info') {
            pesanEl.classList.add('alert', 'alert-info');
        }
        pesanEl.textContent = message;
    }

    /**
     * Mereset form kembali ke mode tambah artikel baru.
     */
    function resetEditMode() {
        if (!form) {
            return;
        }
        form.reset();
        if (artikelIdInput) {
            artikelIdInput.value = '';
        }
        if (formTitle) {
            formTitle.textContent = 'Tambah Artikel Baru';
        }
        if (submitBtn) {
            submitBtn.textContent = 'Simpan Artikel';
        }
        if (cancelEditBtn) {
            cancelEditBtn.hidden = true;
        }
    }

    /**
     * Mengisi form untuk mengubah artikel yang dipilih.
     */
    function enterEditMode(artikel) {
        if (!form || !artikelIdInput || !judulInput || !isiInput) {
            return;
        }
        artikelIdInput.value = String(artikel.id);
        judulInput.value = artikel.judul;
        isiInput.value = artikel.isi;
        if (formTitle) {
            formTitle.textContent = 'Ubah Artikel #' + artikel.id;
        }
        if (submitBtn) {
            submitBtn.textContent = 'Simpan Perubahan';
        }
        if (cancelEditBtn) {
            cancelEditBtn.hidden = false;
        }
        judulInput.focus();
        form.scrollIntoView({ behavior: 'smooth', block: 'nearest' });
    }

    /**
     * Memeriksa response.ok terlebih dahulu, lalu mengurai JSON dan menangani
     * pesan error spesifik untuk status 401, 403, 404, 400, atau 500.
     */
    async function parseWriteResponse(response) {
        if (!response.ok) {
            let serverMsg = '';
            try {
                const errJson = await response.json();
                if (errJson && typeof errJson.message === 'string') {
                    serverMsg = errJson.message;
                }
            } catch (_) {
                serverMsg = '';
            }

            if (response.status === 401) {
                throw new Error(serverMsg || 'Sesi login tidak valid (401). Silakan login terlebih dahulu.');
            }
            if (response.status === 403) {
                throw new Error(serverMsg || 'Akses ditolak atau token CSRF tidak valid (403).');
            }
            if (response.status === 404) {
                throw new Error(serverMsg || 'Data artikel tidak ditemukan (404).');
            }
            throw new Error(serverMsg || `HTTP ${response.status}`);
        }

        const result = await response.json();
        if (!result.success) {
            throw new Error(result.message || 'Operasi gagal diproses.');
        }
        return result;
    }

    /**
     * Membuat elemen kartu artikel secara aman menggunakan createElement dan textContent.
     */
    function buildArticleElement(artikel) {
        const card = document.createElement('article');
        card.className = 'artikel-card';

        const header = document.createElement('div');
        header.className = 'artikel-card-header';

        const judul = document.createElement('h3');
        judul.textContent = artikel.judul;

        const badgeId = document.createElement('span');
        badgeId.className = 'artikel-id';
        badgeId.textContent = '#' + artikel.id;

        header.append(judul, badgeId);

        const isi = document.createElement('p');
        isi.className = 'artikel-isi';
        isi.textContent = artikel.isi;

        card.append(header, isi);

        if (isLoggedIn) {
            const actions = document.createElement('div');
            actions.className = 'artikel-actions';

            const btnEdit = document.createElement('button');
            btnEdit.type = 'button';
            btnEdit.className = 'btn btn-warning btn-sm';
            btnEdit.textContent = 'Ubah';
            btnEdit.addEventListener('click', () => enterEditMode(artikel));

            const btnDelete = document.createElement('button');
            btnDelete.type = 'button';
            btnDelete.className = 'btn btn-danger btn-sm';
            btnDelete.textContent = 'Hapus';
            btnDelete.addEventListener('click', () => handleDeleteArtikel(artikel));

            actions.append(btnEdit, btnDelete);
            card.append(actions);
        }

        return card;
    }

    /**
     * Mengambil daftar artikel dari endpoint GET dan merender state memuat, kosong, atau error.
     */
    async function loadArtikel() {
        container.className = 'artikel-list is-loading';
        container.textContent = 'Memuat data...';

        try {
            const response = await fetch(apiUrl, {
                method: 'GET',
                headers: { 'Accept': 'application/json' }
            });

            if (!response.ok) {
                throw new Error(`HTTP ${response.status}`);
            }

            const result = await response.json();
            if (!result.success) {
                throw new Error(result.message || 'Gagal mengambil data');
            }

            const articles = Array.isArray(result.data) ? result.data : [];
            container.className = 'artikel-list';
            container.replaceChildren();

            if (articles.length === 0) {
                const emptyMsg = document.createElement('p');
                emptyMsg.className = 'api-state api-empty';
                emptyMsg.textContent = 'Belum ada artikel.';
                container.appendChild(emptyMsg);
                return;
            }

            articles.forEach((artikel) => {
                container.appendChild(buildArticleElement(artikel));
            });
        } catch (error) {
            container.className = 'artikel-list';
            container.replaceChildren();
            const errBox = document.createElement('div');
            errBox.className = 'alert alert-danger';
            errBox.textContent = 'Gagal memuat data artikel: ' + error.message;
            container.appendChild(errBox);
            console.error(error);
        }
    }

    /**
     * Menghapus artikel via DELETE setelah konfirmasi pengguna.
     */
    async function handleDeleteArtikel(artikel) {
        const yakin = confirm('Apakah Anda yakin ingin menghapus artikel "' + artikel.judul + '"?');
        if (!yakin) {
            return;
        }

        showFeedback('Menghapus artikel...', 'info');

        try {
            const response = await fetch(apiUrl + '?id=' + encodeURIComponent(artikel.id), {
                method: 'DELETE',
                headers: {
                    'Accept': 'application/json',
                    'X-CSRF-Token': getCsrfToken()
                }
            });

            const result = await parseWriteResponse(response);
            showFeedback(result.message, 'success');

            if (artikelIdInput && artikelIdInput.value === String(artikel.id)) {
                resetEditMode();
            }
            await loadArtikel();
        } catch (error) {
            showFeedback('Gagal menghapus: ' + error.message, 'error');
            console.error(error);
        }
    }

    if (form) {
        form.addEventListener('submit', async (event) => {
            event.preventDefault();

            const editId = artikelIdInput ? artikelIdInput.value.trim() : '';
            const payload = {
                judul: judulInput ? judulInput.value.trim() : '',
                isi: isiInput ? isiInput.value.trim() : ''
            };

            const isEdit = editId !== '';
            const targetUrl = isEdit
                ? apiUrl + '?id=' + encodeURIComponent(editId)
                : apiUrl;
            const method = isEdit ? 'PUT' : 'POST';

            showFeedback(isEdit ? 'Memperbarui artikel...' : 'Mengirim data...', 'info');

            try {
                const response = await fetch(targetUrl, {
                    method,
                    headers: {
                        'Content-Type': 'application/json',
                        'Accept': 'application/json',
                        'X-CSRF-Token': getCsrfToken()
                    },
                    body: JSON.stringify(payload)
                });

                const result = await parseWriteResponse(response);
                showFeedback(result.message, 'success');
                resetEditMode();
                await loadArtikel();
            } catch (error) {
                showFeedback('Gagal: ' + error.message, 'error');
                console.error(error);
            }
        });
    }

    if (cancelEditBtn) {
        cancelEditBtn.addEventListener('click', () => {
            resetEditMode();
            showFeedback('Mode ubah artikel dibatalkan.', 'info');
        });
    }

    if (refreshBtn) {
        refreshBtn.addEventListener('click', () => {
            loadArtikel();
        });
    }

    document.addEventListener('DOMContentLoaded', loadArtikel);
})();
