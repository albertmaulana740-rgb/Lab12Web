const app = document.getElementById('app-artikel');
const API_URL = app ? app.dataset.api : '';
const csrfToken = app ? app.dataset.csrf : '';
const isLogin = app ? app.dataset.login === '1' : false;

const container = document.getElementById('daftar-artikel');
const form = document.getElementById('form-artikel');
const pesan = document.getElementById('pesan-api');

/* ---------- Helper request ---------- */
async function apiRequest(url, options = {}) {
    const response = await fetch(url, options);
    let result = null;
    try {
        result = await response.json();
    } catch (e) {
        throw new Error(`Respons bukan JSON (HTTP ${response.status})`);
    }
    if (!response.ok || !result.success) {
        throw new Error(result.message || `HTTP ${response.status}`);
    }
    return result;
}

function jsonOptions(method, payload) {
    return {
        method,
        headers: {
            'Content-Type': 'application/json',
            'X-CSRF-Token': csrfToken
        },
        body: payload ? JSON.stringify(payload) : undefined
    };
}

/* ---------- GET: tampilkan daftar ---------- */
async function loadArtikel() {
    container.textContent = 'Memuat data...';            // loading state
    try {
        const result = await apiRequest(API_URL);
        container.replaceChildren();

        if (result.data.length === 0) {                  // empty state
            container.textContent = 'Belum ada artikel.';
            return;
        }

        result.data.forEach((artikel) => {
            const item = document.createElement('article');
            const judul = document.createElement('h3');
            const isi = document.createElement('p');
            judul.textContent = artikel.judul;           // textContent => aman dari XSS
            isi.textContent = artikel.isi;
            item.append(judul, isi);

            if (isLogin) {
                const btnEdit = document.createElement('button');
                btnEdit.type = 'button';
                btnEdit.textContent = 'Edit';
                btnEdit.addEventListener('click', () => mulaiEdit(artikel));

                const btnHapus = document.createElement('button');
                btnHapus.type = 'button';
                btnHapus.className = 'danger';
                btnHapus.textContent = 'Hapus';
                btnHapus.addEventListener('click', () => hapusArtikel(artikel.id));

                item.append(btnEdit, ' ', btnHapus);
            }
            container.appendChild(item);
        });
    } catch (error) {                                    // error state
        container.textContent = 'Gagal memuat data: ' + error.message;
        console.error(error);
    }
}

/* ---------- POST / PUT ---------- */
function mulaiEdit(artikel) {
    document.getElementById('artikel-id').value = artikel.id;
    document.getElementById('judul').value = artikel.judul;
    document.getElementById('isi').value = artikel.isi;
    document.getElementById('btn-simpan').textContent = 'Update Artikel';
    document.getElementById('btn-batal').hidden = false;
    form.scrollIntoView({ behavior: 'smooth' });
}

function resetForm() {
    form.reset();
    document.getElementById('artikel-id').value = '';
    document.getElementById('btn-simpan').textContent = 'Simpan Artikel';
    document.getElementById('btn-batal').hidden = true;
}

if (form) {
    form.addEventListener('submit', async (event) => {
        event.preventDefault();

        const id = document.getElementById('artikel-id').value;
        const payload = {
            judul: document.getElementById('judul').value.trim(),
            isi: document.getElementById('isi').value.trim()
        };

        pesan.textContent = 'Mengirim data...';
        try {
            const result = id
                ? await apiRequest(`${API_URL}?id=${encodeURIComponent(id)}`, jsonOptions('PUT', payload))
                : await apiRequest(API_URL, jsonOptions('POST', payload));

            pesan.textContent = result.message;
            resetForm();
            await loadArtikel();
        } catch (error) {
            pesan.textContent = 'Gagal: ' + error.message;
        }
    });

    document.getElementById('btn-batal').addEventListener('click', resetForm);
}

/* ---------- DELETE ---------- */
async function hapusArtikel(id) {
    if (!confirm('Yakin ingin menghapus artikel ini?')) return;
    pesan.textContent = 'Menghapus...';
    try {
        const result = await apiRequest(
            `${API_URL}?id=${encodeURIComponent(id)}`,
            jsonOptions('DELETE')
        );
        pesan.textContent = result.message;
        await loadArtikel();
    } catch (error) {
        pesan.textContent = 'Gagal: ' + error.message;
    }
}

document.addEventListener('DOMContentLoaded', loadArtikel);
