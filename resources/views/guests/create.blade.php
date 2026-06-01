@extends('layouts.app')
@section('title', 'Add New Guest')
@section('page-title', 'Add New Guest')
@section('content')

<div class="dash-header" style="background:linear-gradient(135deg,#2d7a4f,#1a5c38);">
    <div>
        <h3><i class="fas fa-user-plus"></i> Add New Guest</h3>
        <p>Create a new guest profile</p>
    </div>
    <div class="dash-header-actions">
        <a href="{{ route('guests.index') }}" class="quick-action-btn" style="background:rgba(255,255,255,.15);color:#fff;border:2px solid rgba(255,255,255,.3);">
            <i class="fas fa-arrow-left"></i> Back
        </a>
    </div>
</div>

<div style="background:linear-gradient(135deg,#43a047,#2d7a4f);color:#fff;border-radius:.875rem;padding:1rem 1.5rem;margin-bottom:1.5rem;display:flex;align-items:center;gap:1rem;">
    <i class="fas fa-info-circle" style="font-size:1.5rem;flex-shrink:0;"></i>
    <div>
        <strong>Automatic Account Creation</strong>
        <p style="margin:.25rem 0 0;font-size:.875rem;opacity:.95;">A guest login account will be created automatically if an email is provided. Default password: <strong>{{ config('guest.default_password','guest123') }}</strong></p>
    </div>
</div>

<form action="{{ route('guests.store') }}" method="POST">
@csrf
@include('guests._form', ['guest' => null])
<div style="display:flex;gap:1rem;margin-top:1.5rem;">
    <button type="submit" class="quick-action-btn" style="background:linear-gradient(135deg,#2d7a4f,#1a5c38);color:#fff;">
        <i class="fas fa-check"></i> Create Guest Profile
    </button>
    <a href="{{ route('guests.index') }}" class="quick-action-btn" style="background:#6c757d;color:#fff;">
        <i class="fas fa-times"></i> Cancel
    </a>
</div>
</form>
@endsection
