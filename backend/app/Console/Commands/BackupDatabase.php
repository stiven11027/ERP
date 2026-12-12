<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Symfony\Component\Process\Process;
use Illuminate\Support\Facades\Http;

class BackupDatabase extends Command
{
    protected $signature = 'nexo:backup-database';
    protected $description = 'Creates a compressed database backup and removes expired backups';

    public function handle(): int
    {
        $directory = storage_path('app/backups'); if (! is_dir($directory)) mkdir($directory, 0750, true);
        $filename = $directory.'/nexo-'.now()->format('Y-m-d_His').'.sql.gz'; $driver = config('database.default'); $connection = config("database.connections.$driver");
        if ($driver === 'pgsql') {
            $process = new Process(['pg_dump','--host='.$connection['host'],'--port='.$connection['port'],'--username='.$connection['username'],'--format=plain',$connection['database']], null, ['PGPASSWORD'=>$connection['password']]); $process->setTimeout(300); $process->mustRun(); file_put_contents($filename, gzencode($process->getOutput(), 9));
        } elseif ($driver === 'sqlite') {
            $source = $connection['database']; if (! is_file($source)) { $this->error('SQLite database was not found.'); return self::FAILURE; } file_put_contents($filename, gzencode(file_get_contents($source), 9));
        } else { $this->error("Unsupported database driver: $driver"); return self::FAILURE; }
        if ($remoteUrl = env('BACKUP_REMOTE_URL')) { $remote = Http::timeout(30)->withToken((string) env('BACKUP_REMOTE_TOKEN'))->attach('backup', file_get_contents($filename), basename($filename))->post($remoteUrl, ['application'=>'nexo-erp']); if ($remote->failed()) { $this->error('Remote backup upload failed: '.$remote->status()); return self::FAILURE; } $this->info('Remote backup uploaded.'); }
        $retention = max(1, (int) env('BACKUP_RETENTION_DAYS', 30)); foreach (glob($directory.'/*.sql.gz') ?: [] as $backup) if (filemtime($backup) < now()->subDays($retention)->timestamp) @unlink($backup);
        $this->info("Backup created: $filename"); return self::SUCCESS;
    }
}
