@props(['lat', 'lng'])
{{-- Opens Google Street View at the given point in a new tab. No API key needed. --}}
<a href="https://www.google.com/maps/@?api=1&amp;map_action=pano&amp;viewpoint={{ (float) $lat }},{{ (float) $lng }}"
    target="_blank" rel="noopener" {{ $attributes }}>
    {{ $slot->isEmpty() ? 'Street View' : $slot }}
</a>
