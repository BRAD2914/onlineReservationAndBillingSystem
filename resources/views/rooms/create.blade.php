@extends('layouts.app')
@section('title', 'Add New Room')
@section('page-title', 'Add New Room')
@section('content')

<div class="dash-header" style="background:linear-gradient(135deg,#2d7a4f,#1a5c38);">
    <div>
        <h3><i class="fas fa-plus-circle"></i> Add New Room</h3>
        <p>Create a new room in the system</p>
    </div>
    <div class="dash-header-actions">
        <a href="{{ route('rooms.index') }}" class="quick-action-btn" style="background:rgba(255,255,255,.15);color:#fff;border:2px solid rgba(255,255,255,.3);">
            <i class="fas fa-arrow-left"></i> Back
        </a>
    </div>
</div>

<div class="card">
    <div class="card-header"><h6 class="section-title" style="margin:0;"><i class="fas fa-door-open"></i> Room Information</h6></div>
    <div class="card-body">
        <form action="{{ route('rooms.store') }}" method="POST" enctype="multipart/form-data">
        @csrf
        @include('rooms._form', ['room' => null])
        <div style="display:flex;gap:1rem;margin-top:1.5rem;">
            <button type="submit" class="quick-action-btn" style="background:linear-gradient(135deg,#2d7a4f,#1a5c38);color:#fff;">
                <i class="fas fa-check"></i> Create Room
            </button>
            <a href="{{ route('rooms.index') }}" class="quick-action-btn" style="background:#6c757d;color:#fff;">
                <i class="fas fa-times"></i> Cancel
            </a>
        </div>
        </form>
    </div>
</div>
@endsection
