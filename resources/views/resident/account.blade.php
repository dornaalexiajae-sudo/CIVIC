<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Account settings — CivicPatrol Panabo</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
    @vite(['resources/css/app.css', 'resources/js/app.js', 'resources/js/components.js'])

    @vite('resources/css/pages/resident.css')
    <x-pwa-head />
    <x-orion-tag />
</head>

<body>
    <x-navbar />

    <x-page-hero id="accountTitle">
        <x-slot:title>Account <span>settings</span></x-slot:title>
        <x-slot:lead>Your name and number are filled in for you when you send a report. They are never shown on the public map.</x-slot:lead>
        <div class="rd-hero-actions">
            <a href="{{ route('resident.dashboard') }}" class="rd-signout">
                <i class="bi bi-arrow-left me-1" aria-hidden="true"></i> Back to My reports
            </a>
        </div>
    </x-page-hero>

    <main class="p-main rd-main">
        <div class="container rd-narrow">

            @if (session('success'))
                <div class="alert alert-success small" role="status">
                    <i class="bi bi-check-circle-fill me-1" aria-hidden="true"></i> {{ session('success') }}
                </div>
            @endif

            {{-- Profile --}}
            <section class="rd-card" aria-labelledby="profileTitle">
                <h2 id="profileTitle" class="rd-card-title mb-3">My details</h2>
                <form method="POST" action="{{ route('resident.account.update') }}" novalidate>
                    @csrf
                    @method('PUT')

                    <div class="mb-3">
                        <label for="name" class="form-label small fw-semibold">Full name</label>
                        <input type="text" id="name" name="name" maxlength="255" autocomplete="name" required
                            class="form-control @error('name') is-invalid @enderror"
                            value="{{ old('name', $user->name) }}">
                        @error('name')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>

                    <div class="mb-3">
                        <label for="email" class="form-label small fw-semibold">Email</label>
                        <input type="email" id="email" name="email" maxlength="255" autocomplete="email" required
                            class="form-control @error('email') is-invalid @enderror"
                            value="{{ old('email', $user->email) }}">
                        <div class="form-text small">You sign in with this email.</div>
                        @error('email')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>

                    <div class="mb-4">
                        <label for="phone" class="form-label small fw-semibold">
                            Mobile number <span class="text-muted fw-normal">(optional, for SMS updates)</span>
                        </label>
                        <input type="tel" id="phone" name="phone" maxlength="20" inputmode="tel" autocomplete="tel"
                            class="form-control @error('phone') is-invalid @enderror"
                            placeholder="09XX XXX XXXX" value="{{ old('phone', $user->phone) }}">
                        @error('phone')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>

                    <button type="submit" class="btn btn-green">
                        <i class="bi bi-check2 me-1" aria-hidden="true"></i> Save details
                    </button>
                </form>
            </section>

            {{-- Password --}}
            <section class="rd-card" aria-labelledby="passwordTitle">
                <h2 id="passwordTitle" class="rd-card-title mb-3">Change password</h2>
                <form method="POST" action="{{ route('resident.account.password') }}" novalidate>
                    @csrf
                    @method('PUT')

                    <div class="mb-3">
                        <label for="current_password" class="form-label small fw-semibold">Current password</label>
                        <input type="password" id="current_password" name="current_password" autocomplete="current-password" required
                            class="form-control @error('current_password') is-invalid @enderror">
                        @error('current_password')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>

                    <div class="mb-3">
                        <label for="password" class="form-label small fw-semibold">New password</label>
                        <input type="password" id="password" name="password" autocomplete="new-password" required
                            class="form-control @error('password') is-invalid @enderror">
                        <div class="form-text small">At least 8 characters.</div>
                        @error('password')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>

                    <div class="mb-4">
                        <label for="password_confirmation" class="form-label small fw-semibold">Confirm new password</label>
                        <input type="password" id="password_confirmation" name="password_confirmation" autocomplete="new-password" required
                            class="form-control">
                    </div>

                    <button type="submit" class="btn btn-green">
                        <i class="bi bi-key me-1" aria-hidden="true"></i> Change password
                    </button>
                </form>
            </section>
        </div>
    </main>

    <x-footer />
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>
