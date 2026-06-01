<?php

namespace App\Console\Commands;

use App\Services\DatabaseOptimizationService;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Log;

class OptimizeDatabase extends Command
{
    protected $signature = 'db:optimize 
                            {--force : Force optimization without confirmation}
                            {--tables=* : Specific tables to optimize}
                            {--skip-cleanup : Skip data cleanup}
                            {--skip-indexes : Skip index optimization}
                            {--dry-run : Show what would be done without executing}';

    protected $description = 'Optimize database performance and clean up old data';

    public function handle()
    {
        $this->info('🗄️  Starting Casa Rafael Database Optimization...');
        $this->newLine();

        if (!$this->option('force') && !$this->option('dry-run')) {
            if (!$this->confirm('This will optimize database tables and clean up old data. Continue?')) {
                $this->info('Operation cancelled.');
                return Command::SUCCESS;
            }
        }

        try {
            $optimizationService = app(DatabaseOptimizationService::class);
            
            if ($this->option('dry-run')) {
                $this->info('🔍 DRY RUN MODE - No changes will be made');
                $this->newLine();
                $this->showOptimizationPlan();
                return Command::SUCCESS;
            }

            $startTime = microtime(true);
            $result = $optimizationService->optimize();
            $duration = round(microtime(true) - $startTime, 2);

            if (!$result['success']) {
                $this->error('❌ Database optimization failed: ' . $result['error']);
                return Command::FAILURE;
            }

            $this->displayOptimizationResults($result['results'], $result['summary'], $duration);

            return Command::SUCCESS;

        } catch (\Exception $e) {
            $this->error('❌ Database optimization failed: ' . $e->getMessage());
            Log::error('Database optimization command failed: ' . $e->getMessage());
            return Command::FAILURE;
        }
    }

    private function showOptimizationPlan()
    {
        $this->line('<fg=cyan>📋 OPTIMIZATION PLAN</>');
        $this->line(str_repeat('=', 40));

        $this->line('<info>✓ Analyze table sizes and usage</info>');
        $this->line('<info>✓ Optimize table structures</info>');
        $this->line('<info>✓ Update table statistics</info>');
        
        if (!$this->option('skip-cleanup')) {
            $this->line('<info>✓ Clean up old data:</info>');
            $this->line('   • Activity logs older than 90 days');
            $this->line('   • Email logs older than 30 days');
            $this->line('   • Sessions older than 7 days');
            $this->line('   • Cancelled bookings older than 1 year');
        } else {
            $this->line('<comment>⏭ Skip data cleanup (--skip-cleanup)</comment>');
        }
        
        if (!$this->option('skip-indexes')) {
            $this->line('<info>✓ Rebuild and optimize indexes</info>');
            $this->line('<info>✓ Analyze slow queries</info>');
        } else {
            $this->line('<comment>⏭ Skip index optimization (--skip-indexes)</comment>');
        }

        $this->newLine();
        $this->line('<comment>Use --force to run without confirmation</comment>');
    }

    private function displayOptimizationResults($results, $summary, $duration)
    {
        $this->line('<fg=green>✅ DATABASE OPTIMIZATION COMPLETED</>');
        $this->line(str_repeat('=', 50));
        $this->line("<comment>Duration: {$duration} seconds</comment>");
        $this->newLine();

        // Display summary
        $this->displaySummary($summary);

        // Display detailed results
        $this->displayDetailedResults($results);

        // Display recommendations
        if (!empty($summary['recommendations'])) {
            $this->displayRecommendations($summary['recommendations']);
        }
    }

    private function displaySummary($summary)
    {
        $this->line('<fg=cyan>📊 OPTIMIZATION SUMMARY</>');
        $this->line(str_repeat('-', 30));

        if (isset($summary['total_tables_optimized'])) {
            $this->line("<info>Tables Optimized: {$summary['total_tables_optimized']}</info>");
        }

        if (isset($summary['indexes_created'])) {
            $this->line("<info>Indexes Created: {$summary['indexes_created']}</info>");
        }

        if (isset($summary['total_records_cleaned'])) {
            $this->line("<info>Records Cleaned: " . number_format($summary['total_records_cleaned']) . "</info>");
        }

        $this->newLine();
    }

    private function displayDetailedResults($results)
    {
        if (isset($results['table_analysis'])) {
            $this->displayTableAnalysis($results['table_analysis']);
        }

        if (isset($results['table_optimization'])) {
            $this->displayTableOptimization($results['table_optimization']);
        }

        if (isset($results['data_cleanup'])) {
            $this->displayDataCleanup($results['data_cleanup']);
        }

        if (isset($results['index_optimization'])) {
            $this->displayIndexOptimization($results['index_optimization']);
        }
    }

    private function displayTableAnalysis($analysis)
    {
        $this->line('<fg=cyan>📈 TABLE ANALYSIS</>');
        $this->line(str_repeat('-', 20));

        $this->line("<info>Total Tables: {$analysis['total_tables']}</info>");
        $this->line("<info>Total Size: " . round($analysis['total_size_mb'], 2) . " MB</info>");

        if (!empty($analysis['largest_tables'])) {
            $this->line('<comment>Largest Tables:</comment>');
            foreach (array_slice($analysis['largest_tables'], 0, 5) as $table) {
                $this->line("   • {$table->table_name}: " . round($table->size_mb, 2) . " MB ({$table->table_rows} rows)");
            }
        }

        $this->newLine();
    }

    private function displayTableOptimization($optimization)
    {
        $this->line('<fg=cyan>🔧 TABLE OPTIMIZATION</>');
        $this->line(str_repeat('-', 25));

        $optimized = 0;
        $failed = 0;

        foreach ($optimization as $table) {
            if ($table['status'] === 'optimized') {
                $optimized++;
                $this->line("<info>✓ {$table['table']}: {$table['rows']} rows, " . round($table['size_mb'], 2) . " MB</info>");
            } else {
                $failed++;
                $this->line("<error>✗ {$table['table']}: {$table['error']}</error>");
            }
        }

        $this->newLine();
        $this->line("<info>Optimized: $optimized</info> | <comment>Failed: $failed</comment>");
        $this->newLine();
    }

    private function displayDataCleanup($cleanup)
    {
        $this->line('<fg=cyan>🧹 DATA CLEANUP</>');
        $this->line(str_repeat('-', 15));

        $totalDeleted = 0;

        foreach ($cleanup as $operation) {
            $count = $operation['deleted_count'];
            $totalDeleted += $count;
            
            if ($count > 0) {
                $this->line("<info>✓ {$operation['table']}: Deleted " . number_format($count) . " records ({$operation['criteria']})</info>");
            } else {
                $this->line("<comment>• {$operation['table']}: No records to delete</comment>");
            }
        }

        $this->newLine();
        $this->line("<info>Total Records Deleted: " . number_format($totalDeleted) . "</info>");
        $this->newLine();
    }

    private function displayIndexOptimization($indexOpt)
    {
        $this->line('<fg=cyan>🗂️  INDEX OPTIMIZATION</>');
        $this->line(str_repeat('-', 25));

        $created = 0;
        $failed = 0;

        foreach ($indexOpt as $index) {
            if ($index['action'] === 'created_index') {
                $created++;
                $this->line("<info>✓ Created index on {$index['table']}.{$index['column']}</info>");
            } elseif ($index['action'] === 'failed') {
                $failed++;
                $this->line("<error>✗ Failed to create index on {$index['table']}.{$index['column']}: {$index['error']}</error>");
            }
        }

        $this->newLine();
        $this->line("<info>Indexes Created: $created</info> | <comment>Failed: $failed</comment>");
        $this->newLine();
    }

    private function displayRecommendations($recommendations)
    {
        $this->line('<fg=yellow>💡 RECOMMENDATIONS</>');
        $this->line(str_repeat('-', 20));

        foreach ($recommendations as $recommendation) {
            $this->line("<comment>• $recommendation</comment>");
        }

        $this->newLine();
    }
}