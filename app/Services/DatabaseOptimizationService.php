<?php

namespace App\Services;

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Schema;
use Exception;

class DatabaseOptimizationService
{
    private $optimizationResults = [];

    // run all optimization steps in order
    public function optimize()
    {
        $this->optimizationResults = [];

        try {
            // analyze table sizes and usage
            $this->analyzeTableSizes();

            // optimize table structures
            $this->optimizeTables();

            // update table statistics for the query optimizer
            $this->updateTableStatistics();

            // clean up old data we don't need anymore
            $this->cleanupOldData();

            // rebuild indexes
            $this->rebuildIndexes();

            // check for slow queries
            $this->analyzeSlowQueries();

            Log::info('Database optimization completed successfully', $this->optimizationResults);

            return [
                'success' => true,
                'results' => $this->optimizationResults,
                'summary' => $this->generateOptimizationSummary()
            ];

        } catch (Exception $e) {
            Log::error('Database optimization failed: ' . $e->getMessage());

            return [
                'success' => false,
                'error' => $e->getMessage(),
                'results' => $this->optimizationResults
            ];
        }
    }

    // check how big each table is and flag ones that are getting large
    private function analyzeTableSizes()
    {
        try {
            $tables = DB::select("
                SELECT 
                    table_name,
                    ROUND(((data_length + index_length) / 1024 / 1024), 2) AS size_mb,
                    table_rows,
                    ROUND((data_length / 1024 / 1024), 2) AS data_mb,
                    ROUND((index_length / 1024 / 1024), 2) AS index_mb
                FROM information_schema.tables 
                WHERE table_schema = DATABASE()
                ORDER BY (data_length + index_length) DESC
            ");

            $this->optimizationResults['table_analysis'] = [
                'total_tables'             => count($tables),
                'total_size_mb'            => array_sum(array_column($tables, 'size_mb')),
                'largest_tables'           => array_slice($tables, 0, 10),
                'tables_needing_attention' => array_filter($tables, function($table) {
                    return $table->size_mb > 100 || $table->table_rows > 100000;
                })
            ];

        } catch (Exception $e) {
            Log::warning('Failed to analyze table sizes: ' . $e->getMessage());
        }
    }

    // run optimize table on all main tables
    private function optimizeTables()
    {
        $tables = [
            'bookings', 'bills', 'guests', 'users', 'activity_logs',
            'email_logs', 'sessions', 'rooms', 'services'
        ];

        $optimizedTables = [];

        foreach ($tables as $table) {
            try {
                if (Schema::hasTable($table)) {
                    DB::statement("OPTIMIZE TABLE `{$table}`");

                    $status = DB::select("SHOW TABLE STATUS LIKE '{$table}'")[0] ?? null;

                    $optimizedTables[] = [
                        'table'   => $table,
                        'status'  => 'optimized',
                        'rows'    => $status->Rows ?? 0,
                        'size_mb' => round(($status->Data_length + $status->Index_length) / 1024 / 1024, 2)
                    ];
                }
            } catch (Exception $e) {
                $optimizedTables[] = [
                    'table'  => $table,
                    'status' => 'failed',
                    'error'  => $e->getMessage()
                ];
                Log::warning("Failed to optimize table {$table}: " . $e->getMessage());
            }
        }

        $this->optimizationResults['table_optimization'] = $optimizedTables;
    }

    // run analyze on all tables so mysql has fresh stats
    private function updateTableStatistics()
    {
        try {
            $tables      = DB::select("SHOW TABLES");
            $tableColumn = 'Tables_in_' . config('database.connections.mysql.database');
            $updatedTables = [];

            foreach ($tables as $table) {
                $tableName = $table->$tableColumn;
                try {
                    DB::statement("ANALYZE TABLE `{$tableName}`");
                    $updatedTables[] = ['table' => $tableName, 'status' => 'analyzed'];
                } catch (Exception $e) {
                    $updatedTables[] = ['table' => $tableName, 'status' => 'failed', 'error' => $e->getMessage()];
                }
            }

            $this->optimizationResults['statistics_update'] = $updatedTables;

        } catch (Exception $e) {
            Log::warning('Failed to update table statistics: ' . $e->getMessage());
        }
    }

    // delete old records we don't need to keep around
    private function cleanupOldData()
    {
        $cleanupResults = [];

        try {
            // activity logs older than 90 days
            $deletedLogs = DB::table('activity_logs')
                ->where('created_at', '<', now()->subDays(90))
                ->delete();

            $cleanupResults[] = [
                'table'         => 'activity_logs',
                'action'        => 'delete_old_records',
                'deleted_count' => $deletedLogs,
                'criteria'      => 'older than 90 days'
            ];

            // email logs older than 30 days
            if (Schema::hasTable('email_logs')) {
                $deletedEmails = DB::table('email_logs')
                    ->where('sent_at', '<', now()->subDays(30))
                    ->delete();

                $cleanupResults[] = [
                    'table'         => 'email_logs',
                    'action'        => 'delete_old_records',
                    'deleted_count' => $deletedEmails,
                    'criteria'      => 'older than 30 days'
                ];
            }

            // sessions older than 7 days
            if (Schema::hasTable('sessions')) {
                $deletedSessions = DB::table('sessions')
                    ->where('last_activity', '<', now()->subDays(7)->timestamp)
                    ->delete();

                $cleanupResults[] = [
                    'table'         => 'sessions',
                    'action'        => 'delete_old_records',
                    'deleted_count' => $deletedSessions,
                    'criteria'      => 'older than 7 days'
                ];
            }

            // cancelled bookings older than 1 year
            $deletedBookings = DB::table('bookings')
                ->where('status', 'cancelled')
                ->where('created_at', '<', now()->subYear())
                ->delete();

            $cleanupResults[] = [
                'table'         => 'bookings',
                'action'        => 'delete_cancelled_bookings',
                'deleted_count' => $deletedBookings,
                'criteria'      => 'cancelled and older than 1 year'
            ];

            $this->optimizationResults['data_cleanup'] = $cleanupResults;

        } catch (Exception $e) {
            Log::warning('Failed to cleanup old data: ' . $e->getMessage());
        }
    }

    // create missing indexes on columns we query a lot
    private function rebuildIndexes()
    {
        $indexOptimizations = [];

        try {
            $recommendedIndexes = [
                'bookings'      => ['guest_email', 'status', 'check_in', 'check_out'],
                'bills'         => ['booking_id', 'payment_status', 'created_at'],
                'activity_logs' => ['user_id', 'created_at', 'action'],
                'guests'        => ['email', 'created_at'],
                'rooms'         => ['status', 'room_type']
            ];

            foreach ($recommendedIndexes as $table => $columns) {
                if (!Schema::hasTable($table)) continue;

                foreach ($columns as $column) {
                    try {
                        $indexName      = "idx_{$table}_{$column}";
                        $existingIndexes = DB::select("SHOW INDEX FROM `{$table}` WHERE Column_name = '{$column}'");

                        if (empty($existingIndexes)) {
                            DB::statement("CREATE INDEX `{$indexName}` ON `{$table}` (`{$column}`)");
                            $indexOptimizations[] = [
                                'table'      => $table,
                                'column'     => $column,
                                'action'     => 'created_index',
                                'index_name' => $indexName
                            ];
                        }
                    } catch (Exception $e) {
                        $indexOptimizations[] = [
                            'table'  => $table,
                            'column' => $column,
                            'action' => 'failed',
                            'error'  => $e->getMessage()
                        ];
                    }
                }
            }

            $this->optimizationResults['index_optimization'] = $indexOptimizations;

        } catch (Exception $e) {
            Log::warning('Failed to optimize indexes: ' . $e->getMessage());
        }
    }

    // check for slow queries and tables without primary keys
    private function analyzeSlowQueries()
    {
        try {
            $slowLogEnabled = DB::select("SHOW VARIABLES LIKE 'slow_query_log'")[0]->Value ?? 'OFF';

            $queryAnalysis = [
                'slow_query_log_enabled' => $slowLogEnabled === 'ON',
                'long_query_time'        => DB::select("SHOW VARIABLES LIKE 'long_query_time'")[0]->Value ?? 10,
                'recommendations'        => []
            ];

            // flag any queries running longer than 5 seconds
            $processes          = DB::select("SHOW PROCESSLIST");
            $longRunningQueries = array_filter($processes, function($process) {
                return $process->Time > 5 && $process->Command !== 'Sleep';
            });

            if (!empty($longRunningQueries)) {
                $queryAnalysis['long_running_queries']  = count($longRunningQueries);
                $queryAnalysis['recommendations'][]     = 'Consider optimizing queries that run longer than 5 seconds';
            }

            // check for tables missing a primary key
            $tablesWithoutPK = DB::select("
                SELECT table_name 
                FROM information_schema.tables t
                LEFT JOIN information_schema.table_constraints tc 
                    ON t.table_name = tc.table_name 
                    AND tc.constraint_type = 'PRIMARY KEY'
                WHERE t.table_schema = DATABASE() 
                    AND tc.constraint_name IS NULL
            ");

            if (!empty($tablesWithoutPK)) {
                $queryAnalysis['tables_without_primary_key'] = array_column($tablesWithoutPK, 'table_name');
                $queryAnalysis['recommendations'][]          = 'Add primary keys to tables that don\'t have them';
            }

            $this->optimizationResults['query_analysis'] = $queryAnalysis;

        } catch (Exception $e) {
            Log::warning('Failed to analyze queries: ' . $e->getMessage());
        }
    }

    // build a summary of what was done
    private function generateOptimizationSummary()
    {
        $summary = [
            'total_tables_optimized' => 0,
            'total_data_cleaned_mb'  => 0,
            'indexes_created'        => 0,
            'recommendations'        => []
        ];

        if (isset($this->optimizationResults['table_optimization'])) {
            $summary['total_tables_optimized'] = count(array_filter(
                $this->optimizationResults['table_optimization'],
                fn($table) => $table['status'] === 'optimized'
            ));
        }

        if (isset($this->optimizationResults['index_optimization'])) {
            $summary['indexes_created'] = count(array_filter(
                $this->optimizationResults['index_optimization'],
                fn($index) => $index['action'] === 'created_index'
            ));
        }

        if (isset($this->optimizationResults['data_cleanup'])) {
            $summary['total_records_cleaned'] = array_sum(
                array_column($this->optimizationResults['data_cleanup'], 'deleted_count')
            );
        }

        if (isset($this->optimizationResults['query_analysis']['recommendations'])) {
            $summary['recommendations'] = $this->optimizationResults['query_analysis']['recommendations'];
        }

        return $summary;
    }

    // get live db performance metrics
    public function getPerformanceMetrics()
    {
        try {
            $metrics = [];

            // connection stats
            $connections      = DB::select("SHOW STATUS LIKE 'Connections'")[0]->Value ?? 0;
            $maxConnections   = DB::select("SHOW VARIABLES LIKE 'max_connections'")[0]->Value ?? 0;
            $threadsConnected = DB::select("SHOW STATUS LIKE 'Threads_connected'")[0]->Value ?? 0;

            $metrics['connections'] = [
                'total_connections'        => $connections,
                'max_connections'          => $maxConnections,
                'current_connections'      => $threadsConnected,
                'connection_usage_percent' => $maxConnections > 0 ? round(($threadsConnected / $maxConnections) * 100, 2) : 0
            ];

            // query stats
            $queries     = DB::select("SHOW STATUS LIKE 'Queries'")[0]->Value ?? 0;
            $slowQueries = DB::select("SHOW STATUS LIKE 'Slow_queries'")[0]->Value ?? 0;
            $uptime      = DB::select("SHOW STATUS LIKE 'Uptime'")[0]->Value ?? 1;

            $metrics['queries'] = [
                'total_queries'         => $queries,
                'slow_queries'          => $slowQueries,
                'queries_per_second'    => round($queries / $uptime, 2),
                'slow_query_percentage' => $queries > 0 ? round(($slowQueries / $queries) * 100, 4) : 0
            ];

            // innodb buffer pool stats
            try {
                $bufferPoolSize = DB::select("SHOW STATUS LIKE 'Innodb_buffer_pool_pages_total'")[0]->Value ?? 0;
                $bufferPoolFree = DB::select("SHOW STATUS LIKE 'Innodb_buffer_pool_pages_free'")[0]->Value ?? 0;

                $metrics['buffer_pool'] = [
                    'total_pages'   => $bufferPoolSize,
                    'free_pages'    => $bufferPoolFree,
                    'used_pages'    => $bufferPoolSize - $bufferPoolFree,
                    'usage_percent' => $bufferPoolSize > 0 ? round((($bufferPoolSize - $bufferPoolFree) / $bufferPoolSize) * 100, 2) : 0
                ];
            } catch (Exception $e) {
                $metrics['buffer_pool'] = ['error' => 'InnoDB statistics not available'];
            }

            // table lock stats
            $tableLockWaits     = DB::select("SHOW STATUS LIKE 'Table_locks_waited'")[0]->Value ?? 0;
            $tableLockImmediate = DB::select("SHOW STATUS LIKE 'Table_locks_immediate'")[0]->Value ?? 0;

            $metrics['table_locks'] = [
                'immediate'  => $tableLockImmediate,
                'waited'     => $tableLockWaits,
                'wait_ratio' => ($tableLockImmediate + $tableLockWaits) > 0 ?
                    round(($tableLockWaits / ($tableLockImmediate + $tableLockWaits)) * 100, 4) : 0
            ];

            return [
                'success'   => true,
                'metrics'   => $metrics,
                'timestamp' => now()->toISOString()
            ];

        } catch (Exception $e) {
            Log::error('Failed to get performance metrics: ' . $e->getMessage());
            return ['success' => false, 'error' => $e->getMessage()];
        }
    }

    // light optimization meant to run on a schedule daily
    public function scheduleOptimization()
    {
        try {
            $this->optimizeTables();
            $this->cleanupOldData();

            Log::info('Scheduled database optimization completed');
            return ['success' => true, 'message' => 'Scheduled optimization completed'];

        } catch (Exception $e) {
            Log::error('Scheduled optimization failed: ' . $e->getMessage());
            return ['success' => false, 'error' => $e->getMessage()];
        }
    }
}
