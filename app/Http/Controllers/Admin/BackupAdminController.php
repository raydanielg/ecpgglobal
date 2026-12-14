<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AdminAuditLog;
use Illuminate\Support\Facades\Storage;

class BackupAdminController extends Controller
{
    public function index()
    {
        $dir = storage_path('app/backups');
        $files = [];
        if (is_dir($dir)) {
            foreach (glob($dir.'/*.sqlite') ?: [] as $path) {
                $files[] = [
                    'name' => basename($path),
                    'size' => filesize($path),
                    'created' => date('Y-m-d H:i:s', filemtime($path)),
                ];
            }
            usort($files, fn ($a, $b) => strcmp($b['created'], $a['created']));
        }

        return view('admin.backups.index', [
            'files' => $files,
            'dbPath' => config('database.connections.sqlite.database'),
        ]);
    }

    public function store()
    {
        $dir = storage_path('app/backups');
        if (! is_dir($dir)) {
            mkdir($dir, 0750, true);
        }

        $source = config('database.connections.sqlite.database');
        $name = 'ecpg-backup-'.now()->format('Ymd-His').'.sqlite';
        copy($source, $dir.'/'.$name);

        AdminAuditLog::record('backup.created', null, ['file' => $name]);

        return back()->with('status', "Backup created: {$name}");
    }

    public function destroy(string $file)
    {
        abort_unless(preg_match('/^ecpg-backup-[\d-]+\.sqlite$/', $file), 404);
        $path = storage_path('app/backups/'.$file);
        if (is_file($path)) {
            unlink($path);
            AdminAuditLog::record('backup.deleted', null, ['file' => $file]);
        }

        return back()->with('status', 'Backup deleted.');
    }
}
