(function () {
    "use strict";

    const app = document.getElementById("artikel-list-app");
    if (!app) return;

    const API       = app.dataset.api;
    const LOGIN     = app.dataset.login === "1";
    const URL_UBAH  = app.dataset.ubah;
    const URL_HAPUS = app.dataset.hapus;
    const CSRF      = app.dataset.csrf;

    const keywordInput        = document.getElementById("keyword");
    const listContainer       = document.getElementById("article-list");
    const paginationContainer = document.getElementById("pagination");
    const statusElement       = document.getElementById("status");

    let currentPage = 1;
    let debounceTimer = null;
    let controller = null;

    async function loadArticles(page = 1) {
        currentPage = page;
        const keyword = keywordInput.value.trim();

        statusElement.textContent = "Memuat data...";

        const params = new URLSearchParams({ q: keyword, page: String(currentPage) });

        if (controller) controller.abort();
        controller = new AbortController();

        try {
            const response = await fetch(`${API}?${params}`, {
                headers: { "Accept": "application/json" },
                signal: controller.signal
            });
            if (!response.ok) {
                throw new Error(`HTTP ${response.status}`);
            }

            const result = await response.json();
            if (!result.success) {
                throw new Error(result.message || "Permintaan gagal");
            }

            currentPage = result.pagination.current_page;
            renderArticles(result.data, result.pagination);
            renderPagination(result.pagination);
            statusElement.textContent = `${result.pagination.total} data ditemukan.`;
        } catch (error) {
            if (error.name === "AbortError") return;
            listContainer.textContent = "Data gagal dimuat.";
            paginationContainer.replaceChildren();
            statusElement.textContent = "Terjadi kesalahan saat mengambil data.";
            console.error(error);
        }
    }

    function sel(teks, kelas) {
        const td = document.createElement("td");
        if (kelas) td.className = kelas;
        td.textContent = teks;
        return td;
    }

    function tombolHapus(item) {
        const form = document.createElement("form");
        form.method = "post";
        form.action = URL_HAPUS;
        form.style.display = "inline";

        const csrf = document.createElement("input");
        csrf.type = "hidden"; csrf.name = "csrf"; csrf.value = CSRF;
        const id = document.createElement("input");
        id.type = "hidden"; id.name = "id"; id.value = String(item.id);

        const btn = document.createElement("button");
        btn.type = "submit";
        btn.className = "btn-small btn-danger";
        btn.textContent = "Hapus";

        form.append(csrf, id, btn);
        form.addEventListener("submit", (e) => {
            if (!confirm("Hapus artikel ini?")) e.preventDefault();
        });
        return form;
    }

    function renderArticles(items, info) {
        listContainer.replaceChildren();

        if (items.length === 0) {
            listContainer.textContent = "Data tidak ditemukan.";
            return;
        }

        const table = document.createElement("table");
        const thead = document.createElement("thead");
        const hr = document.createElement("tr");
        ["No", "Judul", "Kategori", "Status", "Tag", "Dibuat"].concat(LOGIN ? ["Aksi"] : [])
            .forEach((t) => { const th = document.createElement("th"); th.textContent = t; hr.append(th); });
        thead.append(hr);

        const tbody = document.createElement("tbody");
        const mulai = (info.current_page - 1) * info.per_page;

        items.forEach((item, i) => {
            const tr = document.createElement("tr");
            tr.append(sel(String(mulai + i + 1)), sel(item.judul), sel(item.kategori || "-"));

            const tdStatus = document.createElement("td");
            const badge = document.createElement("span");
            badge.className = "badge " + item.status;
            badge.textContent = item.status;
            tdStatus.append(badge);
            tr.append(tdStatus);

            tr.append(sel(item.tag.length ? item.tag.join(", ") : "-"), sel(item.created_at.slice(0, 10)));

            if (LOGIN) {
                const tdAksi = document.createElement("td");
                tdAksi.className = "aksi";
                const ubah = document.createElement("a");
                ubah.className = "btn btn-small";
                ubah.href = `${URL_UBAH}?id=${item.id}`;
                ubah.textContent = "Ubah";
                tdAksi.append(ubah, " ", tombolHapus(item));
                tr.append(tdAksi);
            }
            tbody.append(tr);
        });

        table.append(thead, tbody);
        listContainer.append(table);
    }

    function renderPagination(info) {
        paginationContainer.replaceChildren();

        if (info.total_pages <= 1) return;

        const prev = document.createElement("button");
        prev.type = "button";
        prev.textContent = "Sebelumnya";
        prev.disabled = info.current_page <= 1;
        prev.addEventListener("click", () => loadArticles(info.current_page - 1));

        const label = document.createElement("span");
        label.className = "halaman-info";
        label.textContent = ` Halaman ${info.current_page} dari ${info.total_pages} `;

        const next = document.createElement("button");
        next.type = "button";
        next.textContent = "Berikutnya";
        next.disabled = info.current_page >= info.total_pages;
        next.addEventListener("click", () => loadArticles(info.current_page + 1));

        paginationContainer.append(prev, label, next);
    }

    keywordInput.addEventListener("input", () => {
        clearTimeout(debounceTimer);
        debounceTimer = setTimeout(() => {
            loadArticles(1);            // kata kunci baru selalu dimulai dari halaman pertama
        }, 350);
    });

    loadArticles(1);
})();