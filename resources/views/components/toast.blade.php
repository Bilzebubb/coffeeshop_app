<div class="wadah-toast" id="wadahToast" role="status" aria-live="polite"></div>

<script>
    window.Toast = {
        show(pesan, jenis = 'info', judul = '') {
            const ikon = { sukses: 'bi-check-circle-fill', gagal: 'bi-exclamation-circle-fill', info: 'bi-info-circle-fill' };
            const el = document.createElement('div');
            el.className = 'toast-gerobak ' + jenis;
            el.innerHTML = '<i class="bi ' + (ikon[jenis] || ikon.info) + ' ikon" aria-hidden="true"></i>'
                + '<div><div class="judul-toast"></div><div class="isi-toast"></div></div>'
                + '<button type="button" class="tutup" aria-label="Tutup">&times;</button>';
            // textContent, bukan innerHTML: pesan bisa berisi input pengguna.
            el.querySelector('.judul-toast').textContent = judul;
            el.querySelector('.isi-toast').textContent = pesan;
            el.querySelector('.tutup').addEventListener('click', () => el.remove());
            document.getElementById('wadahToast').appendChild(el);
            setTimeout(() => el.remove(), 6000);
        },
        success(pesan, judul = 'Berhasil') { this.show(pesan, 'sukses', judul); },
        error(pesan, judul = 'Gagal') { this.show(pesan, 'gagal', judul); },
    };

    // Pesan flash dari controller dan error validasi pertama.
    document.addEventListener('DOMContentLoaded', () => {
        @if (session('success'))
            Toast.success(@json(session('success')));
        @endif
        @if (session('error'))
            Toast.error(@json(session('error')));
        @endif
        @if ($errors->any())
            Toast.error(@json($errors->first()), 'Periksa lagi isianmu');
        @endif
    });
</script>
