@extends('layouts.app')
@section('title', 'Edit ' . ucfirst($service->type))
@section('page-title', 'Edit ' . ucfirst($service->type))
@section('content')

<div class="dash-header" style="background:linear-gradient(135deg,#2d7a4f,#1a5c38);">
    <div>
        <h3><i class="fas fa-edit"></i> Edit {{ ucfirst($service->type) }}</h3>
        <p>Update {{ $service->name }}</p>
    </div>
    <div class="dash-header-actions">
        <a href="{{ route('services.index') }}{{ $service->isAmenity() ? '?tab=amenities' : '' }}" class="quick-action-btn" style="background:rgba(255,255,255,.9);color:#2d7a4f;">
            <i class="fas fa-arrow-left"></i> Back to Catalog
        </a>
    </div>
</div>

<div class="card">
    <div class="card-grad-header" style="background:linear-gradient(135deg,#2d7a4f,#1a5c38);">
        <h6><i class="fas fa-info-circle"></i> Item Details</h6>
    </div>
    <div class="card-body" style="padding:2rem;">
        <form action="{{ route('services.update', $service) }}" method="POST">
            @csrf @method('PUT')
            @include('services._form', ['item' => $service, 'categories' => $categories])
            <div style="display:flex;gap:1rem;padding-top:1.5rem;margin-top:1rem;border-top:1px solid #f0f2f5;">
                <button type="submit" class="quick-action-btn" style="background:linear-gradient(135deg,#2d7a4f,#1a5c38);color:#fff;">
                    <i class="fas fa-save"></i> Update
                </button>
                <a href="{{ route('services.index') }}" class="quick-action-btn" style="background:#6c757d;color:#fff;">
                    <i class="fas fa-times"></i> Cancel
                </a>
            </div>
        </form>
    </div>
</div>
@endsection
