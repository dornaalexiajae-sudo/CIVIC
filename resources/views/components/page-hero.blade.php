{{-- Task hero for public tool pages (Track, FAQ; Report and Map next): green band, faint street
     linework, one headline, one lead, then the page's one tool in the slot (a search field, a code
     field...). Put the highlighted word in a <span>. Styles: .p-hero* in resources/css/site.css.
     Persuade pages (Home, About) use their own photo heroes instead. See DESIGN.md. --}}
@props(['id' => 'pageTitle'])
<section {{ $attributes->merge(['class' => 'p-hero']) }} aria-labelledby="{{ $id }}">
    <div class="container">
        <h1 id="{{ $id }}" class="p-hero-title">{{ $title }}</h1>
        @isset($lead)
            <p class="p-hero-lead">{{ $lead }}</p>
        @endisset
        {{ $slot }}
    </div>
</section>
