<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\File;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\BinaryFileResponse;

class BackupController extends Controller
{
    /**
     * Physical backup folder inside public_html/backup/ (protected by .htaccess!).
     */
    protected function backupDir(): string
    {
        $publicRoot = public_path();
        if (! is_dir($publicRoot.'/images') && is_dir(dirname(base_path()).'/images')) {
            $publicRoot = dirname(base_path());
        }

        $dir = $publicRoot.DIRECTORY_SEPARATOR.'backup';

        if (! File::exists($dir)) {
            File::makeDirectory($dir, 0755, true);
        }

        // Always enforce Apache/LiteSpeed Deny All inside public_html/backup/
        $htaccess = $dir.DIRECTORY_SEPARATOR.'.htaccess';
        if (! File::exists($htaccess)) {
            File::put($htaccess, "<IfModule mod_authz_core.c>\n    Require all denied\n</IfModule>\n<IfModule !mod_authz_core.c>\n    Order allow,deny\n    Deny from all\n</IfModule>\n");
        }

        return $dir;
    }

    public function index(): View
    {
        $dir = $this->backupDir();
        $files = collect(File::files($dir))
            ->filter(fn ($f) => strtolower($f->getExtension()) === 'json')
            ->map(fn ($f) => [
                'name' => $f->getFilename(),
                'size_bytes' => $f->getSize(),
                'size_human' => $f->getSize() >= 1048576
                    ? number_format($f->getSize() / 1048576, 2, ',', '.').' MB'
                    : number_format(max(1, $f->getSize() / 1024), 1, ',', '.').' KB',
                'modified_at' => date('d/m/Y H:i:s', $f->getMTime()),
                'mtime' => $f->getMTime(),
            ])
            ->sortByDesc('mtime')
            ->values();

        return view('admin.backups.index', [
            'files' => $files,
            'backupDirDisplay' => 'public_html/backup/',
        ]);
    }

    public function generate(Request $request): RedirectResponse
    {
        $tables = [
            'settings',
            'users',
            'guardian_student',
            'holidays',
            'curriculum_templates',
            'curriculum_modules',
            'curriculum_lessons',
            'courses',
            'handouts',
            'class_groups',
            'class_session_logs',
            'enrollments',
            'student_lessons',
            'student_needs',
            'student_grades',
            'makeup_requests',
            'intensive_enrollments',
            'intensive_sessions',
        ];

        $data = [];
        $counts = [];
        $totalRecords = 0;

        foreach ($tables as $table) {
            try {
                $rows = DB::table($table)->get()->map(fn ($r) => (array) $r)->all();
                // Mask password hashes? Keep full DB backup so restoration works completely, only exclude remember_token if desired
                $data[$table] = $rows;
                $counts[$table] = count($rows);
                $totalRecords += count($rows);
            } catch (\Throwable) {
                $data[$table] = [];
                $counts[$table] = 0;
            }
        }

        $payload = [
            'meta' => [
                'app' => config('app.name'),
                'app_url' => config('app.url'),
                'generated_at' => now()->toIso8601String(),
                'generated_by' => $request->user()?->email,
                'db_connection' => config('database.default'),
                'total_tables' => count($tables),
                'total_records' => $totalRecords,
                'counts' => $counts,
            ],
            'tables' => $data,
        ];

        $dir = $this->backupDir();
        $filename = 'backup-flowup-'.now()->format('Y-m-d_H-i-s').'.json';
        $fullPath = $dir.DIRECTORY_SEPARATOR.$filename;

        File::put(
            $fullPath,
            json_encode($payload, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES)
        );

        return back()->with(
            'success',
            "Backup geral JSON gerado com sucesso em public_html/backup/{$filename} ({$totalRecords} registros de ".count($tables).' tabelas)!'
        );
    }

    public function download(string $filename): BinaryFileResponse
    {
        $safe = basename($filename);
        abort_unless(preg_match('/^backup-[a-zA-Z0-9_\-]+\.json$/', $safe), 404);

        $fullPath = $this->backupDir().DIRECTORY_SEPARATOR.$safe;
        abort_unless(File::exists($fullPath), 404);

        return response()->download($fullPath, $safe, [
            'Content-Type' => 'application/json; charset=UTF-8',
        ]);
    }

    public function destroy(string $filename): RedirectResponse
    {
        $safe = basename($filename);
        abort_unless(preg_match('/^backup-[a-zA-Z0-9_\-]+\.json$/', $safe), 404);

        $fullPath = $this->backupDir().DIRECTORY_SEPARATOR.$safe;
        if (File::exists($fullPath)) {
            File::delete($fullPath);
        }

        return back()->with('success', "Backup {$safe} excluído da pasta backup/.");
    }
}
