{{-- Staff-only result of the AI-generated photo check (App\Services\AiImageChecker).
     Usage: @include('admin.partials.photo-check', ['report' => $report]) --}}
@php $score = $report->ai_confidence_score; @endphp
@if ($score === null)
    <span class="ov-muted small"><i class="bi bi-shield" aria-hidden="true"></i> Photo not checked for AI</span>
@elseif ($report->is_ai_generated)
    <span class="ov-tag-line is-danger" title="Sightengine score {{ number_format($score, 2) }}: check the photo closely before verifying">
        <i class="bi bi-robot" aria-hidden="true"></i>Photo may be AI-made · {{ (int) round($score * 100) }}%
    </span>
@else
    <span class="ov-muted small" title="Sightengine score {{ number_format($score, 2) }}">
        <i class="bi bi-shield-check" aria-hidden="true"></i> Photo looks real · {{ (int) round($score * 100) }}% AI
    </span>
@endif
