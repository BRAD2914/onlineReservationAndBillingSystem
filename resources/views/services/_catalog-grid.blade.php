<div style="display:grid;grid-template-columns:repeat(auto-fill,minmax(280px,1fr));gap:1.25rem;">
    @foreach($items as $item)
    <div style="border:2px solid {{ $item->is_active?'#e2e8f0':'#f0f2f5' }};border-radius:.875rem;padding:1.25rem;transition:all .2s;{{ $item->is_active?'':'opacity:.6;' }}"
         onmouseover="this.style.borderColor='#2d7a4f';this.style.boxShadow='0 4px 12px rgba(45,122,79,.15)'"
         onmouseout="this.style.borderColor='{{ $item->is_active?'#e2e8f0':'#f0f2f5' }}';this.style.boxShadow='none'">

        <div style="display:flex;justify-content:space-between;align-items:flex-start;margin-bottom:1rem;">
            <div class="stat-icon" style="background:{{ $item->is_active?'#2d7a4f':'#5a6c57' }};color:#fff;margin-bottom:0;width:44px;height:44px;font-size:1.2rem;">
                <i class="fas {{ $item->icon ?? ($item->isAmenity() ? 'fa-star' : 'fa-concierge-bell') }}"></i>
            </div>
            <div style="display:flex;flex-direction:column;align-items:flex-end;gap:4px;">
                <span class="badge-modern" style="background:{{ $item->is_active?'#d1fae5':'#f1f5f9' }};color:{{ $item->is_active?'#065f46':'#475569' }};">
                    {{ $item->is_active ? 'Active' : 'Inactive' }}
                </span>
                <span class="badge-modern" style="background:#e0f2fe;color:#0369a1;font-size:.7rem;">
                    {{ $item->isAmenity() ? 'Amenity' : 'Service' }}
                </span>
            </div>
        </div>

        <h6 style="margin:0 0 .4rem;color:#344767;font-weight:700;">{{ $item->name }}</h6>
        @if($item->description)
        <p style="margin:0 0 1rem;color:#67748e;font-size:.8rem;line-height:1.5;">{{ Str::limit($item->description, 80) }}</p>
        @endif

        <div style="display:flex;justify-content:space-between;align-items:center;padding:.75rem 0;border-top:1px solid #f0f2f5;margin-bottom:.75rem;">
            <div>
                @if((float)$item->price > 0)
                    <div style="color:#2d7a4f;font-size:1.1rem;font-weight:700;">&#8369;{{ number_format($item->price, 2) }}</div>
                    <div style="color:#67748e;font-size:.75rem;">{{ $item->unit }}</div>
                @else
                    <div style="color:#2d7a4f;font-size:.9rem;font-weight:600;">Included</div>
                    <div style="color:#67748e;font-size:.75rem;">{{ $item->unit }}</div>
                @endif
            </div>
        </div>

        <div style="display:flex;gap:.5rem;">
            <a href="{{ route('services.edit', $item) }}" class="quick-action-btn"
               style="flex:1;background:linear-gradient(135deg,#2d7a4f,#1a5c38);color:#fff;font-size:.8rem;padding:.45rem .75rem;">
                <i class="fas fa-edit"></i> Edit
            </a>
            <form action="{{ route('services.toggle-status', $item) }}" method="POST" style="flex:1;">
                @csrf
                <button type="submit" class="quick-action-btn"
                        style="width:100%;background:{{ $item->is_active?'#e8a020':'#43a047' }};color:#fff;font-size:.8rem;padding:.45rem .75rem;">
                    <i class="fas fa-{{ $item->is_active?'pause':'play' }}"></i> {{ $item->is_active ? 'Disable' : 'Enable' }}
                </button>
            </form>
            <form action="{{ route('services.destroy', $item) }}" method="POST"
                  onsubmit="return confirm('Delete {{ $item->name }}?')">
                @csrf @method('DELETE')
                <button type="submit" class="quick-action-btn" style="background:#c0392b;color:#fff;padding:.45rem .75rem;">
                    <i class="fas fa-trash"></i>
                </button>
            </form>
        </div>
    </div>
    @endforeach
</div>
