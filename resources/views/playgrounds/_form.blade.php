@php
    /** @var \App\Models\Playground|null $playground */
@endphp

<div style="display:flex;flex-direction:column;gap:0.75rem;">
    <div>
        <label class="form-label" for="image">Gambar Playground (wajib)</label>
        <input id="image" type="file" name="image" class="form-control" accept="image/jpeg,image/jpg,image/png,image/gif,image/webp" {{ !isset($playground) || !$playground->image ? 'required' : '' }} />
        <p class="text-caption" style="font-size:0.75rem;margin-top:var(--space-2);">Format: JPG, PNG, GIF, WebP. Maks. 4 MB.</p>
        @if(isset($playground) && $playground->image)
            <p style="font-size:0.8rem;margin-top:0.25rem;">Gambar saat ini:</p>
            <img src="{{ Storage::url($playground->image) }}" alt="{{ $playground->name }}" style="max-width:200px;height:auto;border-radius:0.5rem;border:1px solid var(--color-border);" />
        @endif
        @error('image')
            <div class="form-error">{{ $message }}</div>
        @enderror
    </div>
    <div>
        <label class="form-label" for="name">Nama Playground</label>
        <input id="name" type="text" name="name" class="form-control" value="{{ old('name', $playground->name ?? '') }}" required />
        @error('name')
            <div class="form-error">{{ $message }}</div>
        @enderror
    </div>

    <div>
        <label class="form-label" for="description">Deskripsi</label>
        <textarea id="description" name="description" rows="3" class="form-control">{{ old('description', $playground->description ?? '') }}</textarea>
        @error('description')
            <div class="form-error">{{ $message }}</div>
        @enderror
    </div>

    <div>
        <label class="form-label" for="address">Alamat Lengkap</label>
        <textarea id="address" name="address" rows="2" class="form-control" required>{{ old('address', $playground->address ?? '') }}</textarea>
        @error('address')
            <div class="form-error">{{ $message }}</div>
        @enderror
    </div>

    <div style="display:flex;gap:0.75rem;flex-wrap:wrap;">
        <div style="flex:1;min-width:140px;">
            <label class="form-label" for="latitude">Latitude (otomatis dari peta)</label>
            <input id="latitude" type="number" step="0.0000001" name="latitude" class="form-control" value="{{ old('latitude', $playground->latitude ?? '') }}" readonly />
            @error('latitude')
                <div class="form-error">{{ $message }}</div>
            @enderror
        </div>
        <div style="flex:1;min-width:140px;">
            <label class="form-label" for="longitude">Longitude (otomatis dari peta)</label>
            <input id="longitude" type="number" step="0.0000001" name="longitude" class="form-control" value="{{ old('longitude', $playground->longitude ?? '') }}" readonly />
            @error('longitude')
                <div class="form-error">{{ $message }}</div>
            @enderror
        </div>
    </div>

    <div style="display:flex;gap:0.75rem;flex-wrap:wrap;">
        <div style="flex:1;min-width:120px;">
            <label class="form-label" for="price_per_hour">Harga per Jam (Rp)</label>
            <input id="price_per_hour" type="number" min="0" name="price_per_hour" class="form-control" value="{{ old('price_per_hour', $playground->price_per_hour ?? '') }}" required />
            @error('price_per_hour')
                <div class="form-error">{{ $message }}</div>
            @enderror
        </div>
        <div style="flex:1;min-width:120px;">
            <label class="form-label" for="open_time">Jam Buka</label>
            @php
                $openTimeVal = old('open_time', $playground->open_time ?? '');
                if (strlen((string)$openTimeVal) > 5) {
                    $openTimeVal = \Carbon\Carbon::parse($openTimeVal)->format('H:i');
                }
            @endphp
            <input id="open_time" type="time" name="open_time" class="form-control" value="{{ $openTimeVal }}" required />
            @error('open_time')
                <div class="form-error">{{ $message }}</div>
            @enderror
        </div>
        <div style="flex:1;min-width:120px;">
            <label class="form-label" for="close_time">Jam Tutup</label>
            @php
                $closeTimeVal = old('close_time', $playground->close_time ?? '');
                if (strlen((string)$closeTimeVal) > 5) {
                    $closeTimeVal = \Carbon\Carbon::parse($closeTimeVal)->format('H:i');
                }
            @endphp
            <input id="close_time" type="time" name="close_time" class="form-control" value="{{ $closeTimeVal }}" required />
            @error('close_time')
                <div class="form-error">{{ $message }}</div>
            @enderror
        </div>
    </div>

    <div style="display:flex;gap:0.75rem;flex-wrap:wrap;align-items:center;">
        <div style="flex:1;min-width:160px;">
            <label class="form-label" for="type">Jenis Playground</label>
            <input id="type" type="text" name="type" class="form-control" placeholder="Indoor, Outdoor, Toddler, dll." value="{{ old('type', $playground->type ?? '') }}" />
            @error('type')
                <div class="form-error">{{ $message }}</div>
            @enderror
        </div>

        <label style="display:flex;align-items:center;gap:0.35rem;font-size:0.85rem;margin-top:1.4rem;">
            <input type="checkbox" name="is_featured" value="1" {{ old('is_featured', $playground->is_featured ?? false) ? 'checked' : '' }} />
            <span>Jadikan playground highlight</span>
        </label>
    </div>
</div>

