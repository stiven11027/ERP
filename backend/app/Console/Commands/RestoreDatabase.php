<?php
namespace App\Console\Commands;
use Illuminate\Console\Command;
use Symfony\Component\Process\Process;
class RestoreDatabase extends Command
{
    protected $signature='nexo:restore-database {backup} {--confirm=}'; protected $description='Restores a local compressed database backup after explicit confirmation';
    public function handle(): int { if($this->option('confirm')!=='RESTORE'){ $this->error('Pass --confirm=RESTORE to authorize restoration.'); return self::FAILURE; } $directory=realpath(storage_path('app/backups'));$name=basename((string)$this->argument('backup'));$file=$directory?realpath($directory.DIRECTORY_SEPARATOR.$name):false;if(!$directory||!$file||dirname($file)!==$directory||!str_ends_with($file,'.sql.gz')){$this->error('Backup path is invalid.');return self::FAILURE;} $sql=gzdecode((string)file_get_contents($file));if($sql===false){$this->error('Backup could not be decompressed.');return self::FAILURE;} $driver=config('database.default');$connection=config("database.connections.$driver");if($driver==='pgsql'){$process=new Process(['psql','--host='.$connection['host'],'--port='.$connection['port'],'--username='.$connection['username'],$connection['database']],null,['PGPASSWORD'=>$connection['password']]);$process->setInput($sql);$process->setTimeout(600);$process->mustRun();}elseif($driver==='sqlite'){$target=$connection['database'];file_put_contents($target,$sql);}else{$this->error('Unsupported database driver.');return self::FAILURE;} $this->info('Backup restored: '.$name);return self::SUCCESS; }
}
