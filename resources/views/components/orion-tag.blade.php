{{-- Orion session recording (staff pages only). Off unless ORION_SCRIPT_ID is set. Form fields are masked by Orion. --}}
@if (config('services.orion.script_id'))
    <script>!function(w){var h=w.__orion=w.__orion||{},o=w.orion=w.orion||{};h.q=h.q||[];['identify','stop'].forEach(function(m){var f=function(){h.q.push([m,[].slice.call(arguments)])};f.q=1;if(!o[m])o[m]=f;if(!h[m])h[m]=f})}(window)</script>
    <script src="https://t.paradigmmachines.ai/{{ config('services.orion.script_id') }}.js" async></script>
@endif
