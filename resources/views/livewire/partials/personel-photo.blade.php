@php
    $photoUrl = match (true) {
        $image instanceof \Livewire\Features\SupportFileUploads\TemporaryUploadedFile => $image->temporaryUrl(),
        is_string($image) && $image !== '' && \Illuminate\Support\Facades\Storage::disk('public')->exists($image)
            => asset('storage/' . $image),
        default => null,
    };
@endphp

@if ($photoUrl)
    <img src="{{ $photoUrl }}" alt="{{ $photoAlt }}" class="img-thumbnail rounded"
         style="width: 80px; height: 80px; object-fit: cover;"
         onerror="this.hidden = true; this.nextElementSibling.hidden = false;">
@endif
<div @if ($photoUrl) hidden @endif>
    <div class="bg-light border rounded d-inline-flex align-items-center justify-content-center text-muted"
         style="width: 80px; height: 80px;" role="img" aria-label="Foto tidak tersedia">
        <i class="fa fa-user fa-2x" aria-hidden="true"></i>
    </div>
</div>
