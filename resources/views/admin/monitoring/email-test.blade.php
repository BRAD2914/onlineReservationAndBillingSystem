@extends('layouts.app')

@section('title', 'Email System Test')
@section('page-title', 'Email System Test')

@section('content')
<div class="dash-header" style="background:linear-gradient(135deg,#2d7a4f,#1a5c38);">
    <div>
        <h3><i class="fas fa-paper-plane"></i> Email System Test</h3>
        <p>Send a test email to verify your email configuration</p>
    </div>
    <div>
        <a href="{{ route('monitoring.email-logs') }}" class="quick-action-btn"
           style="background:rgba(255,255,255,.2);color:#fff;border:2px solid rgba(255,255,255,.3);">
            <i class="fas fa-arrow-left"></i> Back to Email Logs
        </a>
    </div>
</div>

<div style="max-width:600px;margin:0 auto;">
    <div class="card" style="border-radius:1rem;overflow:hidden;box-shadow:0 2px 12px rgba(0,0,0,.08);">
        <div class="card-grad-header" style="background:linear-gradient(135deg,#2d7a4f,#1a5c38);">
            <h6><i class="fas fa-envelope"></i> Send Test Email</h6>
        </div>
        <div class="card-body p-4">
            <form id="testEmailForm" action="{{ route('monitoring.email.test') }}" method="POST">
                @csrf
                <input type="hidden" name="redirect_to" value="email-logs">

                <div class="form-group mb-4">
                    <label class="fw-bold" style="color:#344767;font-size:.875rem;display:block;margin-bottom:.5rem;">
                        <i class="fas fa-at" style="color:#2d7a4f;"></i> Email Address
                    </label>
                    <input type="email" class="form-control" id="email" name="email" required
                           placeholder="Enter email address to test"
                           style="padding:.75rem;border:2px solid #e2e8f0;border-radius:.5rem;">
                </div>

                <div class="form-group mb-4">
                    <label class="fw-bold" style="color:#344767;font-size:.875rem;display:block;margin-bottom:.5rem;">
                        <i class="fas fa-server" style="color:#2d7a4f;"></i> Provider (Optional)
                    </label>
                    <select class="form-control" id="provider" name="provider"
                        style="padding:.75rem;border:2px solid #e2e8f0;border-radius:.5rem;">
                        <option value="">Auto-select</option>
                        <option value="brevo">Brevo</option>
                        <option value="smtp">SMTP</option>
                    </select>
                </div>

                <button type="submit" id="submitBtn" class="quick-action-btn"
                    style="background:linear-gradient(135deg,#2d7a4f,#1a5c38);color:#fff;padding:.75rem 2rem;box-shadow:0 4px 12px rgba(45,122,79,.3);">
                    <i class="fas fa-paper-plane"></i> Send Test Email
                </button>
            </form>
        </div>
    </div>

    <div id="result" class="mt-4" style="display:none;">
        <div class="card" style="border-radius:1rem;box-shadow:0 2px 12px rgba(0,0,0,.08);">
            <div class="card-body p-4">
                <h6 class="section-title"><i class="fas fa-clipboard-check"></i> Test Result</h6>
                <div id="resultContent"></div>
            </div>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const form    = document.getElementById('testEmailForm');
    const result  = document.getElementById('result');
    const content = document.getElementById('resultContent');
    const btn     = document.getElementById('submitBtn');

    form.addEventListener('submit', function(e) {
        e.preventDefault();
        btn.disabled = true;
        btn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Sending...';

        fetch(form.action, {
            method: 'POST',
            body: new FormData(form),
            headers: { 'X-Requested-With': 'XMLHttpRequest' }
        })
        .then(r => r.json())
        .then(data => {
            result.style.display = 'block';
            if (data.success) {
                content.innerHTML = `<div style="background:#d1fae5;border-left:4px solid #2d7a4f;padding:1rem;border-radius:.5rem;">
                    <h6 style="color:#065f46;margin:0 0 .5rem;"><i class="fas fa-check-circle"></i> Success!</h6>
                    <p style="color:#065f46;margin:0;">Test email sent successfully! Redirecting to email logs...</p>
                </div>`;
                setTimeout(() => { window.location.href = '{{ route("monitoring.email-logs") }}'; }, 2000);
            } else {
                content.innerHTML = `<div style="background:#fee2e2;border-left:4px solid #dc2626;padding:1rem;border-radius:.5rem;">
                    <h6 style="color:#991b1b;margin:0 0 .5rem;"><i class="fas fa-exclamation-circle"></i> Failed!</h6>
                    <p style="color:#991b1b;margin:0;">${data.message}</p>
                    ${data.data && data.data.last_error ? `<small style="color:#991b1b;"><strong>Error:</strong> ${data.data.last_error}</small>` : ''}
                </div>`;
            }
        })
        .catch(err => {
            result.style.display = 'block';
            content.innerHTML = `<div style="background:#fee2e2;border-left:4px solid #dc2626;padding:1rem;border-radius:.5rem;">
                <h6 style="color:#991b1b;margin:0 0 .5rem;"><i class="fas fa-exclamation-triangle"></i> Error!</h6>
                <p style="color:#991b1b;margin:0;">An error occurred while sending the test email.</p>
                <small style="color:#991b1b;">${err.message}</small>
            </div>`;
        })
        .finally(() => {
            btn.disabled = false;
            btn.innerHTML = '<i class="fas fa-paper-plane"></i> Send Test Email';
        });
    });
});
</script>
@endsection
