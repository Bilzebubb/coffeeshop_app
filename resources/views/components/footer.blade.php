<footer class="kaki-situs di-toska">
    <div class="container">
        <div class="row g-4">
            <div class="col-lg-4">
                <p class="plang plang-bayang fs-3 mb-2">{{ config('cafe.name') }}</p>
                <p class="mb-0" style="max-width: 32ch;">Kopi dan teh yang diseduh saat dipesan. Pesan langsung dari mejamu.</p>
            </div>
            <div class="col-sm-6 col-lg-4">
                <h2 class="judul-kecil mb-3">Jam Buka</h2>
                <dl>
                    @foreach (config('cafe.hours') as $hari => $jam)
                        <dt>{{ $hari }}</dt><dd>{{ $jam }}</dd>
                    @endforeach
                </dl>
            </div>
            <div class="col-sm-6 col-lg-4">
                <h2 class="judul-kecil mb-3">Alamat</h2>
                <address class="mb-0">
                    {{ config('cafe.address') }}<br>
                    <a href="tel:{{ preg_replace('/[^0-9+]/', '', config('cafe.phone')) }}">{{ config('cafe.phone') }}</a><br>
                    <a href="mailto:{{ config('cafe.email') }}">{{ config('cafe.email') }}</a>
                </address>
            </div>
        </div>
        <hr class="list-pemisah mt-4">
        <p class="mb-0 small">&copy; {{ date('Y') }} {{ config('cafe.name') }}</p>
    </div>
</footer>
