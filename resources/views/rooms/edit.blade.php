@extends('layouts.app')
@section('title', 'Edit Room '.$room->room_number)
@section('page-title', 'Edit Room')
@section('content')

<div class="dash-header" style="background:linear-gradient(135deg,#2d7a4f,#1a5c38);">
    <div>
        <h3><i class="fas fa-edit"></i> Edit Room {{ $room->room_number }}</h3>
        <p>Update room information</p>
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
        <form action="{{ route('rooms.update', $room) }}" method="POST" enctype="multipart/form-data">
        @csrf @method('PUT')
        @include('rooms._form', ['room' => $room])
        <div style="display:flex;gap:1rem;margin-top:1.5rem;">
            <button type="submit" class="quick-action-btn" style="background:linear-gradient(135deg,#2d7a4f,#1a5c38);color:#fff;">
                <i class="fas fa-save"></i> Update Room
            </button>
            <a href="{{ route('rooms.index') }}" class="quick-action-btn" style="background:#6c757d;color:#fff;">
                <i class="fas fa-times"></i> Cancel
            </a>
        </div>
        </form>
    </div>
</div>
@endsection
