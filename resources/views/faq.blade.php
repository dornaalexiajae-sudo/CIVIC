<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>FAQ — CivicPatrol Panabo</title>
    <meta name="description" content="Answers about reporting hazards in Panabo City, tracking repairs with your CP- code, privacy, and staff sign-in.">

    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Bootstrap Icons -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">

    <!-- App CSS (Vite) -->
    @vite(['resources/css/app.css', 'resources/js/app.js', 'resources/js/components.js'])
    @vite('resources/css/pages/faq.css')
    <x-pwa-head />
    <x-orion-tag />
</head>

<body class="d-flex flex-column min-vh-100">
    <!-- NAVBAR -->
    <x-navbar />

    @php
        $labels = \App\Models\Report::STATUS_LABELS;
        $cats = \App\Models\Report::CATEGORIES;
        // Every answer here is checked against the app: StoreReportRequest (what a report needs),
        // MapController::NEARBY_RADIUS_M (150 m), PrunePersonalData (30 days), Admin\AccountController
        // (admins set staff passwords). Change the code, change the answer.
        $topics = [
            'reporting' => ['Reporting a hazard', 'bi-geo-alt', [
                ['need-account', 'Do I need an account to report?',
                    'No. Anyone can report without signing up. Pin the spot on the map, pick the hazard, add a photo and send.'],
                ['what-to-report', 'What can I report?',
                    'Hazards on public streets and property: ' . implode(', ', array_map('lcfirst', array_values($cats))) . '. Pick the closest one and the City sends it to the right crew.'],
                ['what-i-need', 'What do I need to send a report?',
                    'A pin on the map inside Panabo City, one photo (JPG, PNG or WebP, up to 10 MB) and a short description of at least 10 characters. Your name and phone number are optional.'],
                ['already-reported', 'What if someone already reported it?',
                    'When you pin the spot, the form shows any open report within 150 m. If it is the same hazard, follow that report instead of filing it again.'],
                ['urgent', 'What if it is urgent?',
                    'Tick “urgent”, or choose storm, flood or landslide damage, and the report goes to the top of every staff and crew list. If someone is in danger right now, call the CDRRMO hotline first, then report it here.'],
                ['outside-panabo', 'Can I report a hazard outside Panabo City?',
                    'No. The form only accepts locations inside Panabo City, so the right City crew can reach it.'],
            ]],
            'tracking' => ['Tracking a repair', 'bi-ticket-perforated', [
                ['how-track', 'How do I track my report?',
                    'After you send it you get a reference code that starts with CP-, like CP-AB12CD34. Type it on the :track page to see every step.'],
                ['lost-code', 'I lost my code. What now?',
                    'Reports sent from your phone are saved on the report page under “Your recent reports”. Open reports also show on the :map.'],
                ['statuses', 'What do the statuses mean?',
                    $labels['pending'] . ': the City got it. ' . $labels['in_review'] . ': staff confirmed the hazard. ' . $labels['in_progress'] . ': a crew was sent. ' . $labels['resolved'] . ': the repair is done and checked.'],
                ['text-updates', 'Can I get updates by text?',
                    'Yes. Tick “Text me when the status changes” and add a Philippine mobile number. You get a text each time your report moves. No app needed.'],
                ['fixed-means', 'When does a report say Fixed?',
                    'Only after a City admin checks the crew’s after-repair photo. If the repair isn’t right, the job goes back to the crew.'],
                ['not-accepted', 'Why does my report say ' . $labels['rejected'] . '?',
                    'The City could not act on it, for example it is outside Panabo or not a public hazard. The tracker shows the reason they gave.'],
            ]],
            'privacy' => ['Your privacy', 'bi-shield-lock', [
                ['name-shown', 'Will my name or number be shown?',
                    'No. Your name and phone number never appear on the tracker or the public map. Only City staff can see them, to contact you if needed.'],
                ['photo-data', 'What happens to my photo?',
                    'It is re-saved without the hidden GPS and camera details phones attach to photos. The photo itself shows on your tracker.'],
                ['how-long', 'How long do you keep my details?',
                    'Your name and phone number are erased 30 days after the report is closed.'],
            ]],
            'staff' => ['Staff sign-in', 'bi-person-badge', [
                ['who-signs-in', 'Who can sign in to the staff portals?',
                    'City admins and barangay officials use the office sign-in. Field repair crews use the crew sign-in. Residents never need to sign in. See the :portal.'],
                ['forgot-password', 'I forgot my password.',
                    'Tap "Forgot?" on any sign-in page, or go to :forgot. Enter your account email and we will send you a link to set a new password. The link works for 60 minutes and can only be used once.'],
            ]],
        ];
        $links = [
            ':track' => '<a href="' . route('track.page') . '" class="s-link">Track a report</a>',
            ':map' => '<a href="' . route('map.page') . '" class="s-link">hazard map</a>',
            ':portal' => '<a href="' . url('/portal') . '" class="s-link">staff portal page</a>',
            ':forgot' => '<a href="' . route('password.request') . '" class="s-link">Forgot password</a>',
        ];
        $count = array_sum(array_map(fn ($t) => count($t[2]), $topics));
    @endphp

    {{-- Search first: most visitors arrive with one question. --}}
    <x-page-hero id="faqTitle">
        <x-slot:title>Questions, <span>answered</span></x-slot:title>
        <x-slot:lead>Reporting, tracking, privacy and staff sign-in. Type a word to find your answer.</x-slot:lead>

        <div class="p-field" role="search">
            <span class="p-field-icon" aria-hidden="true"><i class="bi bi-search"></i></span>
            <label for="faqSearch" class="visually-hidden">Search the questions</label>
            <input type="search" id="faqSearch" class="p-field-input" placeholder="Try “code”, “photo” or “text”" autocomplete="off" data-faq-search>
        </div>
        <p class="fq-count" data-faq-count aria-live="polite">{{ $count }} questions</p>
    </x-page-hero>

    <main class="p-main fq-main flex-grow-1">
        <div class="container fq-layout">
            <nav class="fq-topics" aria-label="Topics">
                <button type="button" class="fq-topic" data-topic="all" aria-pressed="true">
                    <i class="bi bi-grid" aria-hidden="true"></i><span>All topics</span><small>{{ $count }}</small>
                </button>
                @foreach ($topics as $key => [$title, $icon, $items])
                    <button type="button" class="fq-topic" data-topic="{{ $key }}" aria-pressed="false">
                        <i class="bi {{ $icon }}" aria-hidden="true"></i><span>{{ $title }}</span><small>{{ count($items) }}</small>
                    </button>
                @endforeach
            </nav>

            <div class="fq-list">
                @foreach ($topics as $key => [$title, $icon, $items])
                    <section class="fq-group" data-group="{{ $key }}" aria-labelledby="topic-{{ $key }}">
                        <h2 id="topic-{{ $key }}" class="p-h2"><i class="bi {{ $icon }}" aria-hidden="true"></i>{{ $title }}</h2>
                        @foreach ($items as [$id, $question, $answer])
                            <details class="fq-item" id="{{ $id }}">
                                <summary>{{ $question }}<i class="bi bi-plus-lg" aria-hidden="true"></i></summary>
                                <p>{!! strtr(e($answer), $links) !!}</p>
                            </details>
                        @endforeach
                    </section>
                @endforeach

                <div class="fq-empty" data-faq-empty hidden>
                    <i class="bi bi-chat-square-dots" aria-hidden="true"></i>
                    <h2 class="p-h2">No question matches that</h2>
                    <p>Try a shorter word, or pick a topic. For a hazard you can see right now, just report it.</p>
                </div>
            </div>
        </div>

        <div class="container">
            <div class="fq-still">
                <div>
                    <h2 class="p-h2">Still not sure?</h2>
                    <p>Send the report anyway. The City checks every one. If someone is in danger, call the CDRRMO first:
                        <a href="tel:+63848221198" class="fq-tel">(084) 822-1198</a>.</p>
                </div>
                <a href="{{ url('/report') }}" class="s-btn s-btn-primary s-btn-lg">
                    <i class="bi bi-geo-alt-fill" aria-hidden="true"></i>Report a hazard
                </a>
            </div>
        </div>
    </main>

    <!-- FOOTER -->
    <x-footer />

    <!-- Bootstrap 5 JS Bundle (navbar menu and staff dropdown) -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

    <!-- Search and topic filter. Without JavaScript every question shows and opens on its own. -->
    <script>
        (function() {
            const input = document.querySelector('[data-faq-search]');
            const count = document.querySelector('[data-faq-count]');
            const empty = document.querySelector('[data-faq-empty]');
            const groups = [...document.querySelectorAll('[data-group]')];
            const items = [...document.querySelectorAll('.fq-item')];
            const topics = [...document.querySelectorAll('[data-topic]')];
            let topic = 'all';

            function apply() {
                const words = input.value.trim().toLowerCase().split(/\s+/).filter(Boolean);
                let shown = 0;
                groups.forEach((group) => {
                    const inTopic = topic === 'all' || group.dataset.group === topic;
                    let any = false;
                    group.querySelectorAll('.fq-item').forEach((item) => {
                        const text = item.textContent.toLowerCase();
                        const match = inTopic && words.every((w) => text.includes(w));
                        item.hidden = !match;
                        if (match) { any = true; shown++; }
                        // While searching, open what matches so the answer is right there.
                        if (words.length) item.open = match && shown <= 3;
                    });
                    group.hidden = !any;
                });
                empty.hidden = shown > 0;
                count.textContent = shown === 1 ? '1 question' : shown + ' questions';
            }

            input.addEventListener('input', apply);
            topics.forEach((btn) => btn.addEventListener('click', () => {
                topic = btn.dataset.topic;
                topics.forEach((b) => b.setAttribute('aria-pressed', b === btn ? 'true' : 'false'));
                apply();
            }));

            // A link to /faq#question-id opens that answer.
            const target = location.hash && document.getElementById(location.hash.slice(1));
            if (target && target.matches('.fq-item')) target.open = true;
        })();
    </script>
</body>

</html>
