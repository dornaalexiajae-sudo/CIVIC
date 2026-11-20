<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Barangay advisories — CivicPatrol Panabo</title>
    <meta name="description" content="Notices from the barangay halls of Panabo City: water interruptions, road closures, clean-up drives and safety alerts.">

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">

    @vite(['resources/css/app.css', 'resources/js/app.js', 'resources/js/components.js'])
    @vite('resources/css/pages/advisories.css')
    <x-pwa-head />
    <x-orion-tag />
</head>

<body class="d-flex flex-column min-vh-100">
    <x-navbar />

    <x-page-hero id="advisoriesTitle">
        <x-slot:title>Barangay <span>advisories</span></x-slot:title>
        <x-slot:lead>Notices from your barangay hall: water cuts, road closures, clean-up drives and safety alerts.</x-slot:lead>

        <form method="GET" action="{{ route('advisories') }}" class="p-field" role="search">
            <span class="p-field-icon" aria-hidden="true"><i class="bi bi-geo-alt"></i></span>
            <label for="adBarangay" class="visually-hidden">Choose your barangay</label>
            <select id="adBarangay" name="barangay" class="p-field-input" onchange="this.form.requestSubmit()">
                <option value="">All barangays</option>
                @foreach ($barangays as $name)
                    <option value="{{ $name }}" @selected($selected === $name)>{{ $name }}</option>
                @endforeach
            </select>
            <button type="submit" class="p-field-btn"><i class="bi bi-search" aria-hidden="true"></i><span>Show</span></button>
        </form>
    </x-page-hero>

    <main class="p-main ad-main flex-grow-1">
        <div class="container ad-layout">
            @if ($profile && $profile->hasContactDetails())
                <section class="ad-office" aria-labelledby="adOffice">
                    <h2 id="adOffice" class="p-h2"><i class="bi bi-building" aria-hidden="true"></i>Brgy. {{ $selected }} office</h2>
                    <dl class="ad-office-facts">
                        @if ($profile->captain_name)
                            <div><dt>Punong Barangay</dt><dd>{{ $profile->captain_name }}</dd></div>
                        @endif
                        @if ($profile->contact_phone)
                            <div><dt>Phone</dt><dd><a href="tel:{{ preg_replace('/[^0-9+]/', '', $profile->contact_phone) }}">{{ $profile->contact_phone }}</a></dd></div>
                        @endif
                        @if ($profile->contact_email)
                            <div><dt>Email</dt><dd><a href="mailto:{{ $profile->contact_email }}">{{ $profile->contact_email }}</a></dd></div>
                        @endif
                        @if ($profile->office_address)
                            <div><dt>Barangay hall</dt><dd>{{ $profile->office_address }}</dd></div>
                        @endif
                        @if ($profile->office_hours)
                            <div><dt>Open</dt><dd>{{ $profile->office_hours }}</dd></div>
                        @endif
                    </dl>
                </section>
            @endif

            <section aria-labelledby="adList">
                <h2 id="adList" class="p-h2">
                    {{ $selected ? 'Notices for Brgy. ' . $selected : 'Latest notices from every barangay' }}
                </h2>

                @forelse ($advisories as $advisory)
                    <article class="ad-card" id="advisory-{{ $advisory->id }}">
                        <header class="ad-card-head">
                            <span @class(['ad-sev', 'is-urgent' => $advisory->severity === 'urgent', 'is-warning' => $advisory->severity === 'warning'])>
                                {{ $advisory->severity_label }}
                            </span>
                            @unless ($selected)
                                <a href="{{ route('advisories', ['barangay' => $advisory->barangay]) }}" class="ad-where">Brgy. {{ $advisory->barangay }}</a>
                            @endunless
                        </header>
                        <h3 class="ad-title">{{ $advisory->title }}</h3>
                        <p class="ad-body">{!! nl2br(e($advisory->body)) !!}</p>
                        <p class="ad-meta">
                            Posted {{ $advisory->created_at->setTimezone('Asia/Manila')->format('M j, Y') }}
                            @if ($advisory->expires_at)
                                · Until {{ $advisory->expires_at->setTimezone('Asia/Manila')->format('M j, Y') }}
                            @endif
                        </p>
                    </article>
                @empty
                    <div class="ad-empty">
                        <i class="bi bi-megaphone" aria-hidden="true"></i>
                        <h3 class="p-h2">No advisories right now</h3>
                        <p>{{ $selected ? 'Brgy. ' . $selected . ' has nothing posted.' : 'No barangay has posted a notice.' }}
                            Seeing a hazard instead? <a href="{{ url('/report') }}" class="s-link">Report it</a> and the City will send a crew.</p>
                    </div>
                @endforelse
            </section>

            <x-hotline />
        </div>
    </main>

    <x-footer />

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>
