/**
 * Daftar artikel: pagination dan pencarian dengan Fetch API
 * Praktikum 13
 *
 * Semua teks dari server dan pengguna masuk ke DOM lewat textContent,
 * termasuk bagian yang disorot. Skrip ini tidak memakai innerHTML.
 */
(() => {
    const listContainer = document.getElementById('article-list');
    if (!listContainer) {
        return;
    }

    const form = document.getElementById('form-cari');
    const keywordInput = document.getElementById('keyword');
    const clearButton = document.getElementById('btn-hapus-kata');
    const statusElement = document.getElementById('status');
    const paginationContainer = document.getElementById('pagination');

    const DEBOUNCE_MS = 350;
    const SKELETON_COUNT = 10;
    const ICONS = {
        kosong: ['M4 7h16v12H4z', 'M4 7l3-3h10l3 3', 'M9 12h6'],
        gagal: ['M12 4 2.5 20h19z', 'M12 10v4', 'M12 17v.5'],
        kiri: ['M15 5 8 12l7 7'],
        kanan: ['m9 5 7 7-7 7']
    };
    const dateFormat = new Intl.DateTimeFormat('id-ID', { day: 'numeric', month: 'short', year: 'numeric' });

    let debounceTimer = null;
    let activeRequest = null;

    function createElement(tag, className, text) {
        const element = document.createElement(tag);
        if (className) {
            element.className = className;
        }
        if (text !== undefined) {
            element.textContent = text;
        }
        return element;
    }

    function createIcon(name) {
        const namespace = 'http://www.w3.org/2000/svg';
        const svg = document.createElementNS(namespace, 'svg');
        svg.setAttribute('viewBox', '0 0 24 24');
        svg.setAttribute('class', 'katalog-ikon');
        svg.setAttribute('aria-hidden', 'true');
        ICONS[name].forEach((d) => {
            const path = document.createElementNS(namespace, 'path');
            path.setAttribute('d', d);
            svg.append(path);
        });
        return svg;
    }

    /** Menyorot kata kunci dengan elemen mark, tanpa menyusun string HTML. */
    function appendHighlighted(target, text, keyword) {
        const needle = keyword.toLowerCase();
        const haystack = text.toLowerCase();
        // Panjang teks bisa berubah saat diubah ke huruf kecil pada sebagian aksara.
        if (needle === '' || haystack.length !== text.length) {
            target.textContent = text;
            return;
        }
        let start = 0;
        let found = haystack.indexOf(needle);
        while (found !== -1) {
            target.append(text.slice(start, found));
            target.append(createElement('mark', 'katalog-sorot', text.slice(found, found + needle.length)));
            start = found + needle.length;
            found = haystack.indexOf(needle, start);
        }
        target.append(text.slice(start));
    }

    function showSkeleton() {
        const cards = Array.from({ length: SKELETON_COUNT }, () => {
            const card = createElement('div', 'katalog-kartu katalog-kerangka');
            card.setAttribute('aria-hidden', 'true');
            card.append(...Array.from({ length: 4 }, () => document.createElement('span')));
            return card;
        });
        listContainer.replaceChildren(...cards);
        listContainer.setAttribute('aria-busy', 'true');
        statusElement.textContent = 'Memuat artikel...';
    }

    function showMessage(icon, title, description, actionLabel, action) {
        const box = createElement('div', `katalog-pesan katalog-pesan-${icon}`);
        const button = createElement('button', 'katalog-aksi', actionLabel);
        button.type = 'button';
        button.addEventListener('click', action);
        box.append(
            createIcon(icon),
            createElement('h3', '', title),
            createElement('p', '', description),
            button
        );
        listContainer.replaceChildren(box);
        paginationContainer.replaceChildren();
    }

    function createCard(item, keyword) {
        const card = createElement('article', 'katalog-kartu');
        const meta = createElement('p', 'katalog-meta');
        const title = createElement('h3');
        const excerpt = createElement('p', 'katalog-isi', item.isi);

        meta.append(createElement('span', 'katalog-nomor', `No. ${item.id}`));
        const created = new Date(String(item.created_at).replace(' ', 'T'));
        if (!Number.isNaN(created.getTime())) {
            meta.append(createElement('time', '', dateFormat.format(created)));
        }

        appendHighlighted(title, item.judul, keyword);
        card.append(meta, title, excerpt);
        return card;
    }

    /** Tombol hanya dibuat untuk isi yang memang terpotong. */
    function addExpandButton(card) {
        const excerpt = card.querySelector('.katalog-isi');
        if (excerpt.scrollHeight <= excerpt.clientHeight + 1) {
            return;
        }
        const button = createElement('button', 'katalog-buka', 'Baca selengkapnya');
        button.type = 'button';
        button.setAttribute('aria-expanded', 'false');
        button.addEventListener('click', () => {
            const isOpen = excerpt.classList.toggle('terbuka');
            button.setAttribute('aria-expanded', String(isOpen));
            button.textContent = isOpen ? 'Tutup' : 'Baca selengkapnya';
        });
        card.append(button);
    }

    function renderArticles(items, keyword) {
        const cards = items.map((item) => createCard(item, keyword));
        listContainer.replaceChildren(...cards);
        cards.forEach(addExpandButton);
    }

    /** Daftar nomor halaman. Nilai null berarti jeda. */
    function pageNumbers(current, last) {
        const pages = [];
        for (let number = 1; number <= last; number += 1) {
            if (number === 1 || number === last || Math.abs(number - current) <= 1) {
                pages.push(number);
            } else if (pages[pages.length - 1] !== null) {
                pages.push(null);
            }
        }
        return pages;
    }

    function createPageButton(label, page, options = {}) {
        const button = createElement('button', options.className || 'katalog-nomor-halaman', options.icon ? undefined : label);
        button.type = 'button';
        button.disabled = Boolean(options.disabled);
        if (options.icon) {
            button.append(createIcon(options.icon));
        }
        button.setAttribute('aria-label', options.ariaLabel || label);
        button.addEventListener('click', () => loadArticles(page, true));
        return button;
    }

    function renderPagination(info) {
        paginationContainer.replaceChildren();
        if (info.total_pages <= 1) {
            return;
        }

        paginationContainer.append(createPageButton('Sebelumnya', info.current_page - 1, {
            icon: 'kiri', ariaLabel: 'Halaman sebelumnya', disabled: info.current_page <= 1
        }));

        pageNumbers(info.current_page, info.total_pages).forEach((number) => {
            if (number === null) {
                paginationContainer.append(createElement('span', 'katalog-jeda', '...'));
                return;
            }
            const button = createPageButton(String(number), number, { ariaLabel: `Halaman ${number}` });
            if (number === info.current_page) {
                button.setAttribute('aria-current', 'page');
            }
            paginationContainer.append(button);
        });

        paginationContainer.append(createPageButton('Berikutnya', info.current_page + 1, {
            icon: 'kanan', ariaLabel: 'Halaman berikutnya', disabled: info.current_page >= info.total_pages
        }));
    }

    function resetSearch() {
        clearTimeout(debounceTimer);
        keywordInput.value = '';
        clearButton.hidden = true;
        keywordInput.focus();
        loadArticles(1);
    }

    async function loadArticles(page, fromPagination = false) {
        // Batalkan request lama supaya hasilnya tidak menimpa pencarian terbaru.
        if (activeRequest) {
            activeRequest.abort();
        }
        const request = new AbortController();
        activeRequest = request;

        const keyword = keywordInput.value.trim();
        const params = new URLSearchParams({ q: keyword, page: String(page) });
        showSkeleton();

        try {
            const response = await fetch(`${listContainer.dataset.api}?${params}`, {
                headers: { Accept: 'application/json' },
                signal: request.signal
            });
            if (!response.ok) {
                throw new Error(`HTTP ${response.status}`);
            }
            const result = await response.json();
            if (!result.success) {
                throw new Error(result.message || 'Permintaan gagal');
            }

            const info = result.pagination;
            if (result.data.length === 0) {
                statusElement.textContent = '0 artikel ditemukan.';
                if (keyword === '') {
                    showMessage('kosong', 'Belum ada artikel', 'Artikel yang ditambahkan akan muncul di sini.', 'Muat ulang', () => loadArticles(1));
                } else {
                    showMessage('kosong', 'Data tidak ditemukan', `Tidak ada judul yang memuat "${keyword}". Coba kata yang lebih pendek.`, 'Tampilkan semua artikel', resetSearch);
                }
                return;
            }

            renderArticles(result.data, keyword);
            renderPagination(info);
            const first = (info.current_page - 1) * info.per_page + 1;
            const last = first + result.data.length - 1;
            statusElement.textContent = `Menampilkan ${first}-${last} dari ${info.total} artikel`;

            if (fromPagination) {
                const active = paginationContainer.querySelector('[aria-current="page"]');
                if (active) {
                    active.focus({ preventScroll: true });
                }
                statusElement.scrollIntoView({ block: 'start' });
            }
        } catch (error) {
            if (error.name === 'AbortError') {
                return;
            }
            statusElement.textContent = 'Terjadi kesalahan saat mengambil data.';
            showMessage('gagal', 'Data gagal dimuat', 'Server tidak memberi jawaban yang benar. Periksa koneksi, lalu coba lagi.', 'Coba lagi', () => loadArticles(page));
            console.error(error);
        } finally {
            if (activeRequest === request) {
                activeRequest = null;
                listContainer.setAttribute('aria-busy', 'false');
            }
        }
    }

    keywordInput.addEventListener('input', () => {
        clearButton.hidden = keywordInput.value === '';
        clearTimeout(debounceTimer);
        // Kata kunci baru selalu dimulai dari halaman pertama.
        debounceTimer = setTimeout(() => loadArticles(1), DEBOUNCE_MS);
    });

    keywordInput.addEventListener('keydown', (event) => {
        if (event.key === 'Escape' && keywordInput.value !== '') {
            resetSearch();
        }
    });

    form.addEventListener('submit', (event) => {
        event.preventDefault();
        clearTimeout(debounceTimer);
        loadArticles(1);
    });

    clearButton.addEventListener('click', resetSearch);

    // Browser dapat mengisi kembali kata kunci saat halaman dimuat ulang.
    clearButton.hidden = keywordInput.value === '';
    loadArticles(1);
})();
