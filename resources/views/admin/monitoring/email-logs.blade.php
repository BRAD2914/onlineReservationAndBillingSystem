@extends('layouts.app')

@section('title', 'Email Logs')
@section('page-title', 'Email Logs')

@section('content')
<div class="dash-header" style="background: linear-gradient(135deg, #43a047 0%, #2e7d32 100%);">
    <div>
        <h3><i class="fas fa-envelope"></i> Email Logs</h3>
        <p>Monitor email delivery and system activity</p>
    </div>
    <div class="dash-header-actions">
        <button class="quick-action-btn" style="background:#fff; color:#43a047;" data-bs-toggle="modal" data-bs-target="#testEmailModal">
            <i class="fas fa-paper-plane"></i> Test Email
        </button>
        <a href="{{ route('monitoring.index') }}" class="quick-action-btn" style="background:rgba(255,255,255,.2); color:#fff; border:2px solid #fff;">
            <i class="fas fa-arrow-left"></i> Back
        </a>
    </div>
</div>

@if(session('success'))
<div class="alert alert-success" style="border-radius:.625rem; border-left:4px solid #43a047; margin-bottom:1.5rem;">
    <i class="fas fa-check-circle"></i> {{ session('success') }}
</div>
@endif
@if(session('error'))
<div class="alert alert-danger" style="border-radius:.625rem; border-left:4px solid #e53935; margin-bottom:1.5rem;">
    <i class="fas fa-exclamation-circle"></i> {{ session('error') }}
</div>
@endif

<div class="stat-grid stat-grid-4">
    @php
        $sDefs = [
            ['key'=>'success','label'=>'Successful','color'=>'#43a047','icon'=>'fa-check-circle'],
            ['key'=>'failed', 'label'=>'Failed',    'color'=>'#e53935','icon'=>'fa-times-circle'],
            ['key'=>'pending','label'=>'Pending',   'color'=>'#ffa726','icon'=>'fa-clock'],
            ['key'=>'retry',  'label'=>'Retry',     'color'=>'#17a2b8','icon'=>'fa-redo'],
        ];
    @endphp
    @foreach($sDefs as $s)
    <div class="stat-card" style="border-left:4px solid {{ $s['color'] }};">
        <div style="display:flex; justify-content:space-between; align-items:center;">
            <div>
                <div class="stat-label">{{ $s['label'] }}</div>
                <div class="stat-value" style="color:{{ $s['color'] }};">{{ $emailStats[$s['key']] ?? 0 }}</div>
                <div class="stat-sub">Last 24 hours</div>
            </div>
            <div class="stat-icon" style="background:{{ $s['color'] }};"><i class="fas {{ $s['icon'] }}"></i></div>
        </div>
    </div>
    @endforeach
</div>

<div class="card">
    <div class="card-header" style="padding:1.25rem 1.5rem; border-bottom:1px solid #f0f2f5;">
        <h6 class="section-title mb-0"><i class="fas fa-list"></i> Recent Email Activity</h6>
    </div>
    <div class="card-body" style="padding:0; overflow-x:auto;">
        @if($emailLogs->count() > 0)
        <table class="table-modern">
            <thead>
                <tr>
                    <th>Status</th><th>To</th><th>Subject</th>
                    <th>Provider</th><th>Sent At</th><th>Retries</th><th style="text-align:center;">Actions</th>
                </tr>
            </thead>
            <tbody>
                @foreach($emailLogs as $log)
                @php $sc = ['success'=>'badge-paid','failed'=>'badge-cancelled','retry'=>'badge-partial','pending'=>'badge-pending']; @endphp
                <tr>
                    <td><span class="badge-modern {{ $sc[$log->status] ?? '' }}">{{ ucfirst($log->status) }}</span></td>
                    <td style="color:#344767; font-size:.875rem;">{{ $log->to_email }}</td>
                    <td style="max-width:250px; overflow:hidden; text-overflow:ellipsis; white-space:nowrap; color:#344767; font-size:.875rem;" title="{{ $log->subject }}">{{ $log->subject }}</td>
                    <td>
                        @if($log->provider)
                            <span class="badge-modern" style="background:#f8f9fa; color:#344767;">{{ ucfirst($log->provider) }}</span>
                        @else <span style="color:#8392ab;">-</span>
                        @endif
                    </td>
                    <td style="font-size:.875rem; color:#8392ab; white-space:nowrap;">
                        {{ $log->sent_at ? $log->sent_at->format('M j, Y H:i:s') : 'Not sent' }}
                    </td>
                    <td style="text-align:center;">
                        @if($log->retry_count > 0)
                            <span class="badge-modern badge-partial">{{ $log->retry_count }}</span>
                        @else <span style="color:#8392ab;">0</span>
                        @endif
                    </td>
                    <td style="text-align:center;">
                        <button class="btn btn-info btn-sm" data-bs-toggle="modal" data-bs-target="#emailDetailModal"
                            data-email-to="{{ $log->to_email }}"
                            data-email-subject="{{ $log->subject }}"
                            data-email-status="{{ $log->status }}"
                            data-email-provider="{{ $log->provider ?? '' }}"
                            data-email-error="{{ $log->error_message ?? '' }}"
                            data-email-sent="{{ $log->sent_at ? $log->sent_at->format('Y-m-d H:i:s') : '' }}"
                            data-email-retries="{{ $log->retry_count }}">
                            <i class="fas fa-eye"></i>
                        </button>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
        <div style="padding:1.25rem 1.5rem; border-top:1px solid #f0f2f5;">{{ $emailLogs->links() }}</div>
        @else
        <div style="text-align:center; padding:3rem; color:#8392ab;">
            <i class="fas fa-envelope" style="font-size:3rem; opacity:.2; display:block; margin-bottom:1rem;"></i>
            <h5 style="color:#344767; margin-bottom:.5rem;">No Email Logs</h5>
            <p style="margin:0;">No email activity to display.</p>
        </div>
        @endif
    </div>
</div>

<!-- Test Email Modal -->
<div class="modal fade" id="testEmailModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content" style="border-radius:1rem; border:none;">
            <form method="POST" action="{{ route('monitoring.email.test') }}">
                @csrf
                <div style="background:linear-gradient(135deg,#43a047,#2e7d32); padding:1.5rem; border-radius:1rem 1rem 0 0; color:#fff;">
                    <h5 style="margin:0; font-weight:700;"><i class="fas fa-paper-plane"></i> Send Test Email</h5>
                </div>
                <div style="padding:1.5rem;">
                    <div style="margin-bottom:1.25rem;">
                        <label class="form-label fw-semibold" style="color:#344767;">Email Address</label>
                        <input type="email" class="form-control" name="email" required placeholder="Enter email address to test">
                    </div>
                    <div>
                        <label class="form-label fw-semibold" style="color:#344767;">Provider (Optional)</label>
                        <select class="form-control" name="provider">
                            <option value="">Auto-select (recommended)</option>
                            <option value="brevo">Brevo API</option>
                            <option value="smtp">SMTP Fallback</option>
                            <option value="sendgrid">SendGrid</option>
                            <option value="mailgun">Mailgun</option>
                        </select>
                        <small style="color:#8392ab; font-size:.8rem; margin-top:.4rem; display:block;">Leave empty to test the redundancy system</small>
                    </div>
                </div>
                <div style="padding:1rem 1.5rem 1.5rem; display:flex; gap:.75rem; justify-content:flex-end;">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-success"><i class="fas fa-paper-plane"></i> Send Test Email</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Detail Modal -->
<div class="modal fade" id="emailDetailModal" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <div class="modal-content" style="border-radius:1rem; border:none;">
            <div style="background:linear-gradient(135deg,#344767,#2c3e50); padding:1.5rem; border-radius:1rem 1rem 0 0; color:#fff;">
                <h5 style="margin:0; font-weight:700;"><i class="fas fa-envelope"></i> Email Details</h5>
            </div>
            <div style="padding:1.5rem;">
                <div style="display:grid; grid-template-columns:1fr 1fr; gap:1rem; margin-bottom:1rem;">
                    <div><strong style="color:#344767;">To:</strong> <span id="detail-to" style="color:#67748e;"></span></div>
                    <div><strong style="color:#344767;">Status:</strong> <span id="detail-status"></span></div>
                    <div><strong style="color:#344767;">Provider:</strong> <span id="detail-provider" style="color:#67748e;"></span></div>
                    <div><strong style="color:#344767;">Retries:</strong> <span id="detail-retries" style="color:#67748e;"></span></div>
                </div>
                <div style="margin-bottom:1rem;"><strong style="color:#344767;">Subject:</strong> <span id="detail-subject" style="color:#67748e;"></span></div>
                <div style="margin-bottom:1rem;"><strong style="color:#344767;">Sent At:</strong> <span id="detail-sent" style="color:#67748e;"></span></div>
                <div id="error-section" style="display:none;">
                    <strong style="color:#344767;">Error Message:</strong>
                    <div style="margin-top:.5rem; padding:1rem; background:#ffebee; border-radius:.625rem; border-left:4px solid #e53935; color:#c62828; font-size:.875rem;" id="detail-error"></div>
                </div>
            </div>
            <div style="padding:1rem 1.5rem 1.5rem; display:flex; justify-content:flex-end;">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
            </div>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function () {
    const modal = document.getElementById('emailDetailModal');
    if (!modal) return;
    modal.addEventListener('show.bs.modal', function (e) {
        const btn = e.relatedTarget;
        const sc = {'success':'badge-paid','failed':'badge-cancelled','retry':'badge-partial','pending':'badge-pending'};
        const status = btn.dataset.emailStatus || '';
        document.getElementById('detail-to').textContent       = btn.dataset.emailTo || '';
        document.getElementById('detail-subject').textContent  = btn.dataset.emailSubject || '';
        document.getElementById('detail-status').innerHTML     = '<span class="badge-modern ' + (sc[status]||'') + '">' + (status.charAt(0).toUpperCase()+status.slice(1)) + '</span>';
        document.getElementById('detail-provider').textContent = btn.dataset.emailProvider || '-';
        document.getElementById('detail-retries').textContent  = btn.dataset.emailRetries || '0';
        document.getElementById('detail-sent').textContent     = btn.dataset.emailSent || 'Not sent';
        const err = btn.dataset.emailError;
        const errSec = document.getElementById('error-section');
        if (err) { document.getElementById('detail-error').textContent = err; errSec.style.display = 'block'; }
        else { errSec.style.display = 'none'; }
    });
});
</script>
@endsection
