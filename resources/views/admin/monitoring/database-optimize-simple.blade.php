<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Database Optimization - Casa Rafael</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
</head>
<body>
    <div class="container mt-5">
        <div class="row">
            <div class="col-12">
                <h1 class="mb-4">
                    <i class="fas fa-database text-success"></i> Database Optimization
                </h1>
                
                <div class="alert alert-info">
                    <h5>Database Optimization Tool</h5>
                    <p>This tool helps optimize your database performance by cleaning up old data and optimizing table structures.</p>
                </div>
                
                <div class="card">
                    <div class="card-body">
                        <h5 class="card-title">Optimization Options</h5>
                        <div class="row">
                            <div class="col-md-6">
                                <button class="btn btn-primary btn-lg w-100 mb-3" onclick="runOptimization()">
                                    <i class="fas fa-cogs"></i> Run Full Optimization
                                </button>
                            </div>
                            <div class="col-md-6">
                                <button class="btn btn-outline-info btn-lg w-100 mb-3" onclick="runDryRun()">
                                    <i class="fas fa-eye"></i> Preview Changes (Dry Run)
                                </button>
                            </div>
                        </div>
                        
                        <div id="results" class="mt-4"></div>
                    </div>
                </div>
                
                <div class="mt-3">
                    <a href="{{ route('monitoring.index') }}" class="btn btn-secondary">
                        <i class="fas fa-arrow-left"></i> Back to Monitoring Dashboard
                    </a>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        function runOptimization() {
            const button = document.querySelector('[onclick="runOptimization()"]');
            const resultsDiv = document.getElementById('results');
            
            if (!confirm('This will optimize database tables and clean up old data. Continue?')) {
                return;
            }
            
            button.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Optimizing...';
            button.disabled = true;
            
            resultsDiv.innerHTML = `
                <div class="alert alert-info">
                    <i class="fas fa-spinner fa-spin"></i> Running database optimization...
                </div>
            `;
            
            fetch('{{ route("monitoring.database.optimize") }}', {
                method: 'POST',
                headers: {
                    'Accept': 'application/json',
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                }
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    resultsDiv.innerHTML = `
                        <div class="alert alert-success">
                            <h5><i class="fas fa-check-circle"></i> Optimization Completed Successfully!</h5>
                            <p>Database optimization completed at: ${new Date().toLocaleString()}</p>
                        </div>
                    `;
                } else {
                    resultsDiv.innerHTML = `
                        <div class="alert alert-danger">
                            <h5><i class="fas fa-exclamation-triangle"></i> Optimization Failed</h5>
                            <p>${data.message}</p>
                        </div>
                    `;
                }
            })
            .catch(error => {
                console.error('Error:', error);
                resultsDiv.innerHTML = `
                    <div class="alert alert-danger">
                        <h5><i class="fas fa-exclamation-triangle"></i> Error</h5>
                        <p>Failed to run database optimization. Please try again.</p>
                    </div>
                `;
            })
            .finally(() => {
                button.innerHTML = '<i class="fas fa-cogs"></i> Run Full Optimization';
                button.disabled = false;
            });
        }
        
        function runDryRun() {
            const resultsDiv = document.getElementById('results');
            
            resultsDiv.innerHTML = `
                <div class="alert alert-info">
                    <h5><i class="fas fa-info-circle"></i> Dry Run Preview</h5>
                    <p>This would analyze your database and show what changes would be made without actually performing them.</p>
                    <ul>
                        <li>Optimize table structures</li>
                        <li>Clean up old activity logs (90+ days)</li>
                        <li>Remove expired sessions</li>
                        <li>Clean old email logs (30+ days)</li>
                        <li>Remove cancelled bookings (1+ year old)</li>
                    </ul>
                </div>
            `;
        }
    </script>
</body>
</html>