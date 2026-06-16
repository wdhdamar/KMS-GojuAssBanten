@php
    $fieldName = $name ?? 'no_hp';
    $fieldValue = $value ?? '';
    $fieldLabel = $label ?? 'No HP';
@endphp

<div class="mb-3">
    <label class="form-label" for="{{ $fieldName }}">{{ $fieldLabel }}</label>
    <input type="text"
           id="{{ $fieldName }}"
           name="{{ $fieldName }}"
           class="form-control @error($fieldName) is-invalid @enderror"
           value="{{ $fieldValue }}"
           maxlength="15"
           inputmode="tel"
           data-phone-input
           autocomplete="tel"
           placeholder="08123456789 atau +628123456789">
    <div class="form-text">Hanya angka 0-9. Tanda + hanya boleh di awal nomor.</div>
    @error($fieldName)
        <div class="invalid-feedback">{{ $message }}</div>
    @enderror
</div>
