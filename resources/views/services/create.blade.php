@extends('layouts.app')
@section('title', 'Add to Catalog')
@section('page-title', 'Add to Catalog')
@section('content')

<div class="dash-header" style="background:linear-gradient(135deg,#2d7a4f,#1a5c38);">
    <div>
        <h3><i class="fas fa-plus-circle"></i> Add Service or Amenity</h3>
        <p>Add a new item to the service &amp; amenity catalog</p>
    </div>
    <div class="dash-header-actions">
        <a href="{{ route('services.index') }}" class="quick-action-btn" style="background:rgba(255,255,255,.9);color:#2d7a4f;">
            <i class="fas fa-arrow-left"></i> Back to Catalog
        </a>
    </div>
</div>

<div class="card">
    <div class="card-grad-header" style="background:linear-gradient(135deg,#2d7a4f,#1a5c38);">
        <h6><i class="fas fa-info-circle"></i> Item Details</h6>
    </div>
    <div class="card-body" style="padding:2rem;">
        <form action="{{ route('services.store') }}" method="POST">
            @csrf
            @include('services._form', ['item' => null, 'categories' => $categories])
            <div style="display:flex;gap:1rem;padding-top:1.5rem;margin-top:1rem;border-top:1px solid #f0f2f5;">
                <button type="submit" class="quick-action-btn" style="background:linear-gradient(135deg,#2d7a4f,#1a5c38);color:#fff;">
                    <i class="fas fa-save"></i> Save
                </button>
                <a href="{{ route('services.index') }}" class="quick-action-btn" style="background:#6c757d;color:#fff;">
                    <i class="fas fa-times"></i> Cancel
                </a>
            </div>
        </form>
    </div>
</div>
@endsection
