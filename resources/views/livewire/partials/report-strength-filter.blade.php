<div class="mb-3">
    <div class="font-weight-bold mb-2">Jenis kekuatan yang dihitung</div>
    @foreach ($strengthOptions as $value => $label)
        <div class="form-check form-check-inline">
            <input class="form-check-input" type="checkbox"
                   id="strength-{{ $value }}"
                   value="{{ $value }}"
                   wire:model.live="strengthTypes">
            <label class="form-check-label" for="strength-{{ $value }}">{{ $label }}</label>
        </div>
    @endforeach
    <small class="text-muted d-block mt-2">Sedang dihitung: {{ $filterLabel }}.</small>
    @if ($unclassifiedCount > 0)
        <small class="text-warning d-block">{{ $unclassifiedCount }} personel aktif belum punya jenis kekuatan, jadi tidak masuk hitungan.</small>
    @endif
</div>
