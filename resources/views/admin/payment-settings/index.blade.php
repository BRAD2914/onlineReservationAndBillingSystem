@extends('layouts.app')
@section('title', 'Payment Settings')
@section('page-title', 'Payment Settings')
@section('content')

<div class="dash-header" style="background:linear-gradient(135deg,#2d7a4f,#1a5c38);">
    <div>
        <h3><i class="fas fa-credit-card"></i> Payment Method Settings</h3>
        <p>Manage payment methods displayed to guests</p>
    </div>
    <div class="dash-header-actions">
        <button onclick="openModal('addModal')" class="quick-action-btn" style="background:rgba(255,255,255,.9);color:#2d7a4f;">
            <i class="fas fa-plus"></i> Add Payment Method
        </button>
    </div>
</div>

@if(session('success'))
<div style="background:#d4edda;border-left:4px solid #2d7a4f;padding:1rem;border-radius:.75rem;margin-bottom:1.5rem;">
    <i class="fas fa-check-circle" style="color:#2d7a4f;"></i> {{ session('success') }}
</div>
@endif

<div style="display:grid;grid-template-columns:repeat(auto-fill,minmax(320px,1fr));gap:1.5rem;">
    @forelse($paymentSettings as $setting)
    @php
    $pmColors = ['bank_transfer'=>['#1e5a37','university'],'gcash'=>['#2d7a4f','mobile-alt'],'paymaya'=>['#43a047','wallet']];
    [$pmColor,$pmIcon] = $pmColors[$setting->payment_method] ?? ['#5a6c57','credit-card'];
    @endphp
    <div class="card">
        <div class="card-header" style="background:linear-gradient(135deg,{{ $pmColor }},{{ $pmColor }}cc);">
            <div style="display:flex;justify-content:space-between;align-items:center;">
                <h6 style="margin:0;color:#fff;font-weight:700;">
                    <i class="fas fa-{{ $pmIcon }}"></i> {{ ucwords(str_replace('_',' ',$setting->payment_method)) }}
                </h6>
                <span style="background:rgba(255,255,255,.2);padding:.2rem .6rem;border-radius:.4rem;font-size:.75rem;color:#fff;">
                    {{ $setting->is_active?'Active':'Inactive' }}
                </span>
            </div>
        </div>
        <div class="card-body">
            <div style="margin-bottom:.75rem;"><div class="detail-label">Account Name</div><div class="detail-value">{{ $setting->account_name }}</div></div>
            @if($setting->account_number)<div style="margin-bottom:.75rem;"><div class="detail-label">Account Number</div><div class="detail-value" style="font-family:monospace;">{{ $setting->account_number }}</div></div>@endif
            @if($setting->bank_name)<div style="margin-bottom:.75rem;"><div class="detail-label">Bank</div><div class="detail-value">{{ $setting->bank_name }}</div></div>@endif
            @if($setting->mobile_number)<div style="margin-bottom:.75rem;"><div class="detail-label">Mobile</div><div class="detail-value" style="font-family:monospace;">{{ $setting->mobile_number }}</div></div>@endif
            @if($setting->qr_code)
            <div style="margin-bottom:.75rem;">
                <div class="detail-label">QR Code</div>
                <img src="{{ asset('storage/'.$setting->qr_code) }}" alt="QR" style="width:120px;height:120px;border-radius:.5rem;border:2px solid #dee2e6;margin-top:.35rem;">
            </div>
            @endif
            <div style="display:flex;gap:.5rem;margin-top:1rem;">
                <button onclick="showEditModal({{ $setting->id }})" class="quick-action-btn" style="flex:1;background:linear-gradient(135deg,#2d7a4f,#1a5c38);color:#fff;">
                    <i class="fas fa-edit"></i> Edit
                </button>
                <form action="{{ route('admin.payment-settings.destroy', $setting) }}" method="POST" onsubmit="return confirm('Delete this payment method?')">
                    @csrf @method('DELETE')
                    <button type="submit" class="quick-action-btn" style="background:#c0392b;color:#fff;">
                        <i class="fas fa-trash"></i>
                    </button>
                </form>
            </div>
        </div>
    </div>
    @empty
    <div style="grid-column:1/-1;text-align:center;padding:3rem;color:#67748e;">
        <i class="fas fa-credit-card" style="font-size:4rem;opacity:.2;display:block;margin-bottom:1rem;"></i>
        <p>No payment methods configured yet.</p>
    </div>
    @endforelse
</div>

{{-- Add Modal --}}
<div id="addModal" class="modal-overlay">
    <div class="modal-box" style="max-width:560px;max-height:90vh;overflow-y:auto;">
        <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:1.5rem;">
            <h3><i class="fas fa-plus"></i> Add Payment Method</h3>
            <button onclick="closeModal('addModal')" class="btn btn-danger btn-sm"><i class="fas fa-times"></i></button>
        </div>
        <form action="{{ route('admin.payment-settings.store') }}" method="POST" enctype="multipart/form-data">
        @csrf
        @include('admin.payment-settings._form', ['setting' => null, 'prefix' => 'add'])
        <button type="submit" class="quick-action-btn" style="background:linear-gradient(135deg,#2d7a4f,#1a5c38);color:#fff;width:100%;margin-top:1rem;">
            <i class="fas fa-save"></i> Save Payment Method
        </button>
        </form>
    </div>
</div>

{{-- Edit Modal --}}
<div id="editModal" class="modal-overlay">
    <div class="modal-box" style="max-width:560px;max-height:90vh;overflow-y:auto;">
        <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:1.5rem;">
            <h3><i class="fas fa-edit"></i> Edit Payment Method</h3>
            <button onclick="closeModal('editModal')" class="btn btn-danger btn-sm"><i class="fas fa-times"></i></button>
        </div>
        <form id="editForm" method="POST" enctype="multipart/form-data">
        @csrf @method('PUT')
        <div id="editFormContent"></div>
        <button type="submit" class="quick-action-btn" style="background:linear-gradient(135deg,#2d7a4f,#1a5c38);color:#fff;width:100%;margin-top:1rem;">
            <i class="fas fa-save"></i> Update Payment Method
        </button>
        </form>
    </div>
</div>

<style>
.detail-label { color:#67748e; font-size:.75rem; text-transform:uppercase; font-weight:700; margin-bottom:.3rem; }
.detail-value { color:#344767; font-size:.9rem; font-weight:600; }
.form-label-sm { font-weight:600; color:#344767; margin-bottom:.5rem; display:block; font-size:.875rem; }
</style>

<script>
const settings = @json($paymentSettings);

function showEditModal(id) {
    const s = settings.find(x => x.id === id); if (!s) return;
    document.getElementById('editForm').action = `/admin/payment-settings/${id}`;
    document.getElementById('editFormContent').innerHTML = `
        <div class="form-group" style="margin-bottom:1rem;">
            <label class="form-label-sm">Account Name</label>
            <input type="text" name="account_name" class="form-control" value="${s.account_name}" required>
        </div>
        ${s.payment_method === 'bank_transfer' ? `
        <div class="form-group" style="margin-bottom:1rem;">
            <label class="form-label-sm">Account Number</label>
            <input type="text" name="account_number" class="form-control" value="${s.account_number||''}">
        </div>
        <div class="form-group" style="margin-bottom:1rem;">
            <label class="form-label-sm">Bank Name</label>
            <input type="text" name="bank_name" class="form-control" value="${s.bank_name||''}">
        </div>` : `
        <div class="form-group" style="margin-bottom:1rem;">
            <label class="form-label-sm">Mobile Number</label>
            <input type="text" name="mobile_number" class="form-control" value="${s.mobile_number||''}">
        </div>`}
        ${s.qr_code ? `<div style="margin-bottom:1rem;"><label class="form-label-sm">Current QR Code</label><br><img src="/storage/${s.qr_code}" style="width:100px;height:100px;border-radius:.5rem;border:2px solid #dee2e6;"></div>` : ''}
        <div class="form-group" style="margin-bottom:1rem;">
            <label class="form-label-sm">Upload New QR Code (Optional)</label>
            <input type="file" name="qr_code" class="form-control" accept="image/*">
        </div>
        <div class="form-group">
            <label style="display:flex;align-items:center;gap:.5rem;cursor:pointer;">
                <input type="checkbox" name="is_active" value="1" ${s.is_active?'checked':''}> Active
            </label>
        </div>`;
    openModal('editModal');
}

function toggleFields(method, prefix) {
    document.querySelectorAll(`.${prefix}-bank`).forEach(el => el.style.display = method==='bank_transfer'?'block':'none');
    document.querySelectorAll(`.${prefix}-mobile`).forEach(el => el.style.display = (method==='gcash'||method==='paymaya')?'block':'none');
}
</script>
@endsection
