@extends('layouts.app')
@section('title', 'Edit Guest – '.$guest->full_name)
@section('page-title', 'Edit Guest')
@section('content')

<div class="dash-header" style="background:linear-gradient(135deg,#2d7a4f,#1a5c38);">
    <div>
        <h3><i class="fas fa-user-edit"></i> Edit Guest — {{ $guest->full_name }}</h3>
        <p>Update guest information</p>
    </div>
    <div class="dash-header-actions">
        <a href="{{ route('guests.show', $guest) }}" class="quick-action-btn" style="background:rgba(255,255,255,.15);color:#fff;border:2px solid rgba(255,255,255,.3);">
            <i class="fas fa-arrow-left"></i> Back
        </a>
    </div>
</div>

<form action="{{ route('guests.update', $guest) }}" method="POST">
@csrf @method('PUT')
@include('guests._form', ['guest' => $guest])
<div style="display:flex;gap:1rem;margin-top:1.5rem;">
    <button type="submit" class="quick-action-btn" style="background:linear-gradient(135deg,#2d7a4f,#1a5c38);color:#fff;">
        <i class="fas fa-save"></i> Update Guest Profile
    </button>
    <a href="{{ route('guests.index') }}" class="quick-action-btn" style="background:#6c757d;color:#fff;">
        <i class="fas fa-times"></i> Cancel
    </a>
</div>
</form>
@endsection
