@extends('layouts.app')
@section('title', 'Service & Amenity Catalog')
@section('page-title', 'Service & Amenity Catalog')
@section('content')

<div class="dash-header" style="background:linear-gradient(135deg,#2d7a4f,#1a5c38);">
    <div>
        <h3><i class="fas fa-concierge-bell"></i> Service &amp; Amenity Catalog</h3>
        <p>Manage services guests can request and amenities available in rooms</p>
    </div>
    <div class="dash-header-actions">
        <a href="{{ route('services.create') }}" class="quick-action-btn" style="background:rgba(255,255,255,.9);color:#2d7a4f;">
            <i class="fas fa-plus"></i> Add New
        </a>
    </div>
</div>

{{-- Stats --}}
<div class="stat-grid stat-grid-4" style="margin-bottom:2rem;">
    @php
    $totalServices  = $services->count();
    $totalAmenities = $amenities->count();
    $activeServices  = $services->where('is_active', true)->count();
    $activeAmenities = $amenities->where('is_active', true)->count();
    $stats = [
        ['Services',  $totalServices,  'concierge-bell', '#2d7a4f'],
        ['Amenities', $totalAmenities, 'star',           '#43a047'],
        ['Active',    $activeServices + $activeAmenities, 'check-circle', '#66bb6a'],
        ['Inactive',  ($totalServices + $totalAmenities) - ($activeServices + $activeAmenities), 'pause-circle', '#5a6c57'],
    ];
    @endphp
    @foreach($stats as [$label, $val, $icon, $color])
    <div class="stat-card">
        <div style="display:flex;justify-content:space-between;align-items:center;">
            <div>
                <div class="stat-label">{{ $label }}</div>
                <div class="stat-value">{{ $val }}</div>
            </div>
            <div class="stat-icon" style="background:{{ $color }}22;color:{{ $color }};margin-bottom:0;">
                <i class="fas fa-{{ $icon }}"></i>
            </div>
        </div>
    </div>
    @endforeach
</div>

{{-- Tabs --}}
<ul class="nav nav-tabs mb-4" id="catalogTabs" role="tablist">
    <li class="nav-item" role="presentation">
        <button class="nav-link active" id="services-tab" data-bs-toggle="tab" data-bs-target="#services-panel" type="button" role="tab">
            <i class="fas fa-concierge-bell me-1"></i> Services
            <span class="badge bg-success ms-1">{{ $totalServices }}</span>
        </button>
    </li>
    <li class="nav-item" role="presentation">
        <button class="nav-link" id="amenities-tab" data-bs-toggle="tab" data-bs-target="#amenities-panel" type="button" role="tab">
            <i class="fas fa-star me-1"></i> Amenities
            <span class="badge bg-success ms-1">{{ $totalAmenities }}</span>
        </button>
    </li>
</ul>

<div class="tab-content" id="catalogTabContent">

    {{-- ── SERVICES TAB ── --}}
    <div class="tab-pane fade show active" id="services-panel" role="tabpanel">
        @php $grouped = $services->groupBy('category'); @endphp
        @forelse($serviceCategories as $catKey => $catName)
            @php $catItems = $grouped->get($catKey, collect()); @endphp
            @if($catItems->count())
            <div class="card mb-4">
                <div class="card-header" style="background:linear-gradient(135deg,#2d7a4f,#1a5c38);">
                    <h6 style="margin:0;color:#fff;font-weight:700;"><i class="fas fa-folder me-2"></i>{{ $catName }}</h6>
                </div>
                <div class="card-body">
                    @include('services._catalog-grid', ['items' => $catItems])
                </div>
            </div>
            @endif
        @empty
            <div class="card"><div class="card-body text-center text-muted py-5">No services yet. <a href="{{ route('services.create') }}">Add one</a>.</div></div>
        @endforelse
        @if($services->isEmpty())
            <div class="card"><div class="card-body text-center text-muted py-5">No services yet. <a href="{{ route('services.create') }}">Add one</a>.</div></div>
        @endif
    </div>

    {{-- ── AMENITIES TAB ── --}}
    <div class="tab-pane fade" id="amenities-panel" role="tabpanel">
        @php
            $included   = $amenities->filter(fn($a) => (float)$a->price === 0.0);
            $chargeable = $amenities->filter(fn($a) => (float)$a->price > 0);
        @endphp

        @if($included->count())
        <div class="card mb-4">
            <div class="card-header" style="background:linear-gradient(135deg,#2d7a4f,#1a5c38);">
                <h6 style="margin:0;color:#fff;font-weight:700;"><i class="fas fa-gift me-2"></i>Included Amenities <small style="opacity:.75;">(no charge)</small></h6>
            </div>
            <div class="card-body">
                @include('services._catalog-grid', ['items' => $included])
            </div>
        </div>
        @endif

        @if($chargeable->count())
        <div class="card mb-4">
            <div class="card-header" style="background:linear-gradient(135deg,#1a5c38,#0d3d22);">
                <h6 style="margin:0;color:#fff;font-weight:700;"><i class="fas fa-tag me-2"></i>Chargeable Extras</h6>
            </div>
            <div class="card-body">
                @include('services._catalog-grid', ['items' => $chargeable])
            </div>
        </div>
        @endif

        @if($amenities->isEmpty())
            <div class="card"><div class="card-body text-center text-muted py-5">No amenities yet. <a href="{{ route('services.create') }}">Add one</a>.</div></div>
        @endif
    </div>

</div>

{{-- Activate correct tab if redirected back with ?tab= --}}
@if(request('tab') === 'amenities')
<script>
    document.addEventListener('DOMContentLoaded', function () {
        document.getElementById('amenities-tab').click();
    });
</script>
@endif

@endsection
