{{-- The one emergency block for public pages: dark card, CDRRMO landline and mobile in yellow.
     Numbers to re-verify before defense (vault/NOW.md). Styles: .p-hotline in resources/css/site.css. --}}
@props(['as' => 'h3', 'title' => 'Someone in danger right now?'])
<section {{ $attributes->merge(['class' => 'p-hotline']) }}>
    <i class="bi bi-telephone-outbound" aria-hidden="true"></i>
    <div>
        <{{ $as }} class="p-hotline-title">{{ $title }}</{{ $as }}>
        <p>Call the CDRRMO hotline first, then report it here.</p>
        <div class="p-hotline-numbers">
            <a href="tel:+63848221198"><strong>(084) 822-1198</strong><small>Landline</small></a>
            <a href="tel:+639302385937"><strong>0930-238-5937</strong><small>Mobile</small></a>
        </div>
    </div>
</section>
