<div class="catalog-card"
     data-id="{{ $item->id }}"
     onclick="toggleCard({{ $item->id }}, '{{ addslashes($item->name) }}', {{ $item->price }}, '{{ addslashes($item->unit ?? 'unit') }}')">
    <div class="sel-badge">
        <i class="fas fa-check" style="color:#fff;font-size:.6rem;"></i>
    </div>
    <div style="font-weight:700;color:#1e293b;font-size:.85rem;margin-bottom:.3rem;line-height:1.3;padding-right:1.2rem;">
        {{ $item->name }}
    </div>
    @if($item->description)
    <div style="color:#64748b;font-size:.75rem;margin-bottom:.5rem;line-height:1.4;">
        {{ Str::limit($item->description, 55) }}
    </div>
    @endif
    <div style="font-weight:700;color:#2d7a4f;font-size:.875rem;">
        ₱{{ number_format($item->price, 2) }}
        @if($item->unit)<span style="font-weight:400;color:#94a3b8;font-size:.72rem;"> / {{ $item->unit }}</span>@endif
    </div>
</div>
