{{-- Extra resident photos (2 to 4) under the main one. Needs $report with 'photos' loaded. --}}
@php($extraPhotos = $report->photos->filter(fn ($photo) => $photo->url))
@if ($extraPhotos->isNotEmpty())
    <div class="d-flex flex-wrap gap-2 mt-2" aria-label="More photos from the resident">
        @foreach ($extraPhotos as $photo)
            <a href="{{ $photo->url }}" target="_blank" rel="noopener" class="d-inline-block">
                <img src="{{ $photo->url }}" width="64" height="64" class="rounded border object-fit-cover"
                    alt="Resident photo {{ $loop->iteration + 1 }} of the hazard" loading="lazy">
            </a>
        @endforeach
    </div>
@endif
