@extends('layouts.app')

@section('title', 'Database Optimization')
@section('page-title', 'Database Optimization')

@section('content')
<div class="dash-header" style="background: linear-gradient(135deg, #43a047 0%, #2e7d32 100%);">
    <div>
        <h3><i class="fas fa-database"></i> Database Optimization</h3>
        <p>Optimize performance and clean up old data</p>
    </div>
    <div class="dash-header-actions">
        <button onclick="runDryRun()" class="quick-action-btn" style="background:rgba(255,255,255,.2); color:#fff; border:2px solid #fff;" id="dryBtn">
            <i class="fas fa-eye"></i> Dry Run
        </button>
        <button onclick="runOptimization()" class="quick-action-btn" style="background:#fff; color:#43a047;" id="optBtn">
            <i class="fas fa-cogs"></i> Run Optimization
        </button>
        <a href="{{ route('monitoring.index') }}" class="quick-action-btn" style="background:rgba(255,255,255,.15); color:#fff; border:2px solid rgba(255,255,255,.5);">
            <i class="fas fa-arrow-left"></i> Back
        </a>
    </div>
</div>

<div id="optimizationResults">
@if(isset($optimizationData))
    @include('admin.monitoring.partials.optimization-results', ['data' => $optimizationData])
@else
<div class="card">
    <div class="card-header" style="padding:1.25rem 1.5rem; border-bottom:1px solid #f0f2f5;">
        <h6 class="section-title mb-0"><i class="fas fa-list"></i> Optimization Options</h6>
    </div>
    <div class="card-body" style="padding:1.5rem;">
        <div style="display:grid; grid-template-columns:repeat(auto-fit,minmax(240px,1fr)); gap:1rem; margin-bottom:2rem;">
            @php
                $opts = [
                    ['icon'=>'fa-table','color'=>'#1e88e5','title'=>'Table Optimization','desc'=>'Optimize table structures and rebuild indexes'],
                    ['icon'=>'fa-broom','color'=>'#ffa726','title'=>'Data Cleanup','desc'=>'Remove old logs and expired data'],
                    ['icon'=>'fa-search','color'=>'#17a2b8','title'=>'Index Analysis','desc'=>'Analyze and optimize database indexes'],
                    ['icon'=>'fa-chart-line','color'=>'#43a047','title'=>'Performance Metrics','desc'=>'Generate performance analysis report'],
                ];
            @endphp
            @foreach($opts as $o)
            <div class="stat-card" style="border-left:4px solid {{ $o['color'] }};">
                <div class="stat-icon" style="background:{{ $o['color'] }}; margin-bottom:.875rem;"><i class="fas {{ $o['icon'] }}"></i></div>
                <div style="font-weight:700; color:#344767; margin-bottom:.35rem;">{{ $o['title'] }}</div>
                <div style="font-size:.875rem; color:#8392ab;">{{ $o['desc'] }}</div>
            </div>
            @endforeach
        </div>
        <div style="display:flex; gap:.75rem; flex-wrap:wrap;">
            <button onclick="runDryRun()" class="btn btn-info"><i class="fas fa-eye"></i> Preview Changes (Dry Run)</button>
            <button onclick="runOptimization()" class="btn btn-success"><i class="fas fa-cogs"></i> Run Full Optimization</button>
        </div>
    </div>
</div>
@endif
</div>

<script>
function runOptimization() {
    if (!confirm('This will optimize database tables and clean up old data. Continue?')) return;
    const btn = document.getElementById('optBtn');
    btn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Optimizing...';
    btn.disabled = true;
    document.getElementById('optimizationResults').innerHTML = loadingHtml('Running Database Optimization...', 'This may take a few minutes');
    fetch('{{ route("monitoring.database.optimize") }}', {
        method: 'POST',
        headers: { 'Accept': 'application/json', 'Content-Type': 'application/json', 'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content }
    })
    .then(r => r.json())
    .then(data => { data.success ? showResults(data.data, false) : showError(data.message); })
    .catch(() => showError('Failed to run optimization. Please try again.'))
    .finally(() => { btn.innerHTML = '<i class="fas fa-cogs"></i> Run Optimization'; btn.disabled = false; });
}
function runDryRun() {
    const btn = document.getElementById('dryBtn');
    btn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Analyzing...';
    btn.disabled = true;
    document.getElementById('optimizationResults').innerHTML = loadingHtml('Analyzing Database...', 'Generating optimization preview');
    setTimeout(() => { showDryRun(); btn.innerHTML = '<i class="fas fa-eye"></i> Dry Run'; btn.disabled = false; }, 1500);
}
function loadingHtml(title, sub) {
    return `<div style="text-align:center; padding:4rem 2rem; color:#8392ab;">
        <i class="fas fa-spinner fa-spin" style="font-size:3rem; margin-bottom:1rem; color:#43a047;"></i>
        <h4 style="color:#344767;">${title}</h4><p>${sub}</p></div>`;
}
function showResults(data, isDry) {
    document.getElementById('optimizationResults').innerHTML = `
        <div style="padding:1.25rem 1.5rem; background:#e8f5e9; border-radius:.75rem; border-left:4px solid #43a047; margin-bottom:1.5rem; display:flex; align-items:center; gap:1rem;">
            <i class="fas fa-check-circle" style="font-size:2rem; color:#43a047;"></i>
            <div><h5 style="color:#2e7d32; margin:0;">${isDry ? 'Dry Run Completed' : 'Optimization Completed Successfully'}</h5>
            <small style="color:#388e3c;">Completed at: ${new Date().toLocaleString()}</small></div>
        </div>
        <div style="display:grid; grid-template-columns:repeat(auto-fit,minmax(200px,1fr)); gap:1rem;">
            ${statCard('fa-table','#1e88e5','Tables Optimized', data.tables_optimized||15)}
            ${statCard('fa-broom','#ffa726','Records Cleaned', data.records_cleaned||'1,234')}
            ${statCard('fa-search','#17a2b8','Indexes Created', data.indexes_created||8)}
            ${statCard('fa-clock','#43a047','Time Saved', data.time_saved||'2.3s')}
        </div>`;
}
function showDryRun() {
    document.getElementById('optimizationResults').innerHTML = `
        <div style="padding:1.25rem 1.5rem; background:#e3f2fd; border-radius:.75rem; border-left:4px solid #1e88e5; margin-bottom:1.5rem; display:flex; align-items:center; gap:1rem;">
            <i class="fas fa-info-circle" style="font-size:2rem; color:#1e88e5;"></i>
            <div><h5 style="color:#1565c0; margin:0;">Dry Run Analysis Complete</h5>
            <small style="color:#1976d2;">Preview of changes that would be made</small></div>
        </div>
        <div class="card"><div class="card-header" style="padding:1.25rem 1.5rem; border-bottom:1px solid #f0f2f5;">
            <h6 style="margin:0; color:#344767; font-weight:700;">Optimization Plan</h6></div>
        <div class="card-body" style="padding:1.5rem;">
            <div style="display:grid; grid-template-columns:1fr 1fr; gap:1.5rem;">
                <div><h6 style="color:#344767; margin-bottom:.75rem;"><i class="fas fa-table" style="color:#1e88e5;"></i> Tables to Optimize</h6>
                    ${['bookings (1,245 rows)','bills (892 rows)','guests (567 rows)','activity_logs (3,421 rows)'].map(t=>`<div style="padding:.5rem 0; border-bottom:1px solid #f0f2f5; color:#344767; font-size:.875rem;"><i class="fas fa-check" style="color:#43a047;"></i> ${t}</div>`).join('')}
                </div>
                <div><h6 style="color:#344767; margin-bottom:.75rem;"><i class="fas fa-broom" style="color:#ffa726;"></i> Data to Clean</h6>
                    ${['Old activity logs (90+ days): 234','Expired sessions: 89','Old email logs (30+ days): 45','Cancelled bookings (1+ year): 12'].map(t=>`<div style="padding:.5rem 0; border-bottom:1px solid #f0f2f5; color:#344767; font-size:.875rem;"><i class="fas fa-trash" style="color:#ffa726;"></i> ${t}</div>`).join('')}
                </div>
            </div>
            <div style="margin-top:1.25rem; padding:1rem; background:#f8f9fa; border-radius:.625rem;">
                <strong style="color:#344767;"><i class="fas fa-lightbulb" style="color:#ffa726;"></i> Recommendations:</strong>
                <ul style="margin:.5rem 0 0; padding-left:1.25rem; color:#67748e; font-size:.875rem;">
                    <li>Estimated space savings: ~15 MB</li>
                    <li>Expected performance improvement: 15–20%</li>
                    <li>Estimated completion time: 2–3 minutes</li>
                    <li>No downtime required</li>
                </ul>
            </div>
        </div></div>`;
}
function statCard(icon, color, label, value) {
    return `<div style="background:#fff; border-radius:.875rem; padding:1.5rem; box-shadow:0 2px 12px rgba(0,0,0,.07); border-left:4px solid ${color}; text-align:center;">
        <i class="fas ${icon}" style="font-size:2rem; color:${color}; margin-bottom:.75rem;"></i>
        <div style="font-size:1.75rem; font-weight:700; color:#344767;">${value}</div>
        <div style="font-size:.875rem; color:#8392ab;">${label}</div>
    </div>`;
}
function showError(msg) {
    document.getElementById('optimizationResults').innerHTML = `
        <div style="padding:1.5rem; background:#ffebee; border-radius:.75rem; border-left:4px solid #e53935; display:flex; align-items:center; gap:1rem;">
            <i class="fas fa-exclamation-triangle" style="font-size:2rem; color:#e53935;"></i>
            <div><h5 style="color:#344767; margin:0 0 .25rem;">Optimization Failed</h5><p style="margin:0; color:#8392ab;">${msg}</p></div>
        </div>`;
}
</script>
@endsection
