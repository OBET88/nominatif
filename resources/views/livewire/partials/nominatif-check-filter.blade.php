<details>
    <summary class="small font-weight-bold mb-2">
        {{ $label }}
        <span class="font-weight-normal text-muted">
            {{ $selected ? count($selected) . ' dipilih' : 'Semua' }}
        </span>
    </summary>
    <div class="border rounded p-2" style="max-height: 14rem; overflow-y: auto;">
        @foreach ($options as $option)
            <div class="form-check" wire:key="custom-filter-{{ $model }}-{{ $option->id }}">
                <input id="custom-{{ $model }}-{{ $option->id }}" type="checkbox" class="form-check-input"
                       value="{{ $option->id }}" wire:model.live="{{ $model }}">
                <label class="form-check-label small" for="custom-{{ $model }}-{{ $option->id }}">{{ $option->{$field} }}</label>
            </div>
        @endforeach
    </div>
</details>
