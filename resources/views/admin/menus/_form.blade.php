{{-- Dipakai oleh create & edit. Butuh: $menu, $action, $method ('POST' / 'PUT'). --}}
<form action="{{ $action }}" method="POST" enctype="multipart/form-data" class="panel panel-tepi di-kertas">
    @csrf
    @method($method)

    <div>
        <div class="row g-3">
            <div class="col-md-8">
                <label for="name" class="label">Nama Menu *</label>
                <input type="text" id="name" name="name" value="{{ old('name', $menu->name) }}"
                       class="isian @error('name') is-invalid @enderror" required maxlength="255">
                @error('name') <div class="pesan-salah">{{ $message }}</div> @enderror
            </div>

            <div class="col-md-4">
                <label for="category" class="label">Kategori *</label>
                <select id="category" name="category" class="isian @error('category') is-invalid @enderror" required>
                    @foreach (App\Models\Menu::CATEGORIES as $value => $label)
                        <option value="{{ $value }}" @selected(old('category', $menu->category) === $value)>{{ $label }}</option>
                    @endforeach
                </select>
                @error('category') <div class="pesan-salah">{{ $message }}</div> @enderror
            </div>

            <div class="col-md-4">
                <label for="price" class="label">Harga (Rp) *</label>
                <input type="number" id="price" name="price" value="{{ old('price', $menu->price) }}" min="0" step="500"
                       class="isian @error('price') is-invalid @enderror" required>
                @error('price') <div class="pesan-salah">{{ $message }}</div> @enderror
            </div>

            <div class="col-md-4">
                <label for="member_price" class="label">Harga Member (Rp)</label>
                <input type="number" id="member_price" name="member_price" value="{{ old('member_price', $menu->member_price) }}" min="0" step="500"
                       class="isian @error('member_price') is-invalid @enderror">
                <div class="bantuan">Kosongkan jika sama dengan harga biasa.</div>
                @error('member_price') <div class="pesan-salah">{{ $message }}</div> @enderror
            </div>

            <div class="col-md-4">
                <label for="calories" class="label">Kalori</label>
                <input type="number" id="calories" name="calories" value="{{ old('calories', $menu->calories) }}" min="0"
                       class="isian @error('calories') is-invalid @enderror">
                @error('calories') <div class="pesan-salah">{{ $message }}</div> @enderror
            </div>

            <div class="col-md-4">
                <label for="preparation_time" class="label">Waktu Penyajian (menit)</label>
                <input type="number" id="preparation_time" name="preparation_time" value="{{ old('preparation_time', $menu->preparation_time) }}" min="0"
                       class="isian @error('preparation_time') is-invalid @enderror">
                @error('preparation_time') <div class="pesan-salah">{{ $message }}</div> @enderror
            </div>

            <div class="col-12">
                <label for="description" class="label">Deskripsi</label>
                <textarea id="description" name="description" rows="3"
                          class="isian @error('description') is-invalid @enderror">{{ old('description', $menu->description) }}</textarea>
                @error('description') <div class="pesan-salah">{{ $message }}</div> @enderror
            </div>

            <div class="col-md-8">
                <label for="image" class="label">Foto</label>
                <input type="file" id="image" name="image" accept="image/jpeg,image/png,image/webp"
                       class="isian @error('image') is-invalid @enderror">
                <div class="bantuan">JPG, PNG, atau WEBP, maks. 2 MB.{{ $menu->exists ? ' Kosongkan jika tidak ingin mengganti foto.' : '' }}</div>
                @error('image') <div class="pesan-salah">{{ $message }}</div> @enderror
            </div>

            @if ($menu->image_url)
                <div class="col-md-4">
                    <span class="label d-block">Foto Saat Ini</span>
                    <img src="{{ $menu->image_url }}" alt="{{ $menu->name }}" style="width: 100px; height: 100px; object-fit: cover; border-radius: var(--sudut-kecil); border: var(--garis);">
                </div>
            @endif

            <div class="col-12 d-flex flex-wrap gap-4">
                @foreach (['is_featured' => 'Andalan (tampil di beranda)', 'is_popular' => 'Favorit', 'is_new' => 'Baru'] as $field => $label)
                    <label class="centang">
                        <input type="checkbox" name="{{ $field }}" value="1" @checked(old($field, $menu->$field))> {{ $label }}
                    </label>
                @endforeach
            </div>
        </div>
    </div>

    <div class="d-flex gap-2 mt-4">
        <button type="submit" class="tombol"><i class="bi bi-check-lg" aria-hidden="true"></i> Simpan</button>
        <a href="{{ route('admin.menus.index') }}" class="tombol tombol-garis">Batal</a>
    </div>
</form>
