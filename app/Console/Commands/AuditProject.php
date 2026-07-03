<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\File;

class AuditProject extends Command
{
    protected $signature = 'audit:cleanup';
    protected $description = 'Mendeteksi view, asset, dan controller yang kemungkinan tidak terpakai.';

    public function handle()
    {
        $this->info('Memulai Audit Proyek...');
        
        $this->auditControllers();
        $this->auditViews();
        $this->auditAssets();

        $this->info('Audit Selesai.');
    }

    private function auditControllers()
    {
        $this->warn("\n[1] MENGANALISIS CONTROLLER YANG TIDAK DIPANGGIL DI ROUTES...");
        
        $controllers = File::allFiles(app_path('Http/Controllers'));
        $routesContent = '';
        
        foreach (File::allFiles(base_path('routes')) as $routeFile) {
            $routesContent .= file_get_contents($routeFile->getPathname());
        }

        $unusedControllers = [];

        foreach ($controllers as $controller) {
            $name = $controller->getFilenameWithoutExtension();
            if ($name === 'Controller') continue;

            if (!str_contains($routesContent, $name)) {
                $unusedControllers[] = $controller->getRelativePathname();
            }
        }

        if (empty($unusedControllers)) {
            $this->info('  ✔ Semua Controller terpakai.');
        } else {
            foreach ($unusedControllers as $uc) {
                $this->error("  ✖ Potensi Unused: app/Http/Controllers/{$uc}");
            }
        }
    }

    private function auditViews()
    {
        $this->warn("\n[2] MENGANALISIS BLADE VIEWS YANG TIDAK DIPANGGIL...");
        
        $views = File::allFiles(resource_path('views'));
        $searchFiles = array_merge(
            File::allFiles(app_path('Http/Controllers')),
            File::allFiles(base_path('routes')),
            File::allFiles(resource_path('views'))
        );

        $projectCode = '';
        foreach ($searchFiles as $file) {
            $projectCode .= file_get_contents($file->getPathname());
        }

        $unusedViews = [];

        foreach ($views as $view) {
            $filename = $view->getRelativePathname();
            $viewName = str_replace(['/', '\\'], '.', str_replace('.blade.php', '', $filename));

            if (!str_contains($projectCode, "'{$viewName}'") && 
                !str_contains($projectCode, "\"{$viewName}\"")) {
                $unusedViews[] = $filename;
            }
        }

        if (empty($unusedViews)) {
            $this->info('  ✔ Semua Views terpakai.');
        } else {
            foreach ($unusedViews as $uv) {
                $this->error("  ✖ Potensi Unused: resources/views/{$uv}");
            }
        }
    }

    private function auditAssets()
    {
        $this->warn("\n[3] MENGANALISIS ASSETS (Gambar/CSS/JS) YANG TIDAK DIPANGGIL...");
        
        $publicPath = public_path();
        if (!File::exists($publicPath)) return;

        $assets = File::allFiles($publicPath);
        $viewsFiles = File::allFiles(resource_path('views'));
        
        $viewsContent = '';
        foreach ($viewsFiles as $file) {
            $viewsContent .= file_get_contents($file->getPathname());
        }

        $unusedAssets = [];

        foreach ($assets as $asset) {
            $filename = $asset->getFilename();
            $path = $asset->getRelativePathname();
            
            if (in_array($filename, ['index.php', '.htaccess', 'favicon.ico', 'robots.txt']) || 
                str_starts_with($path, 'build/') || 
                str_starts_with($path, 'vendor/')) {
                continue;
            }

            if (!str_contains($viewsContent, $filename)) {
                $unusedAssets[] = $path;
            }
        }

        if (empty($unusedAssets)) {
            $this->info('  ✔ Semua Assets terpakai.');
        } else {
            foreach ($unusedAssets as $ua) {
                $this->error("  ✖ Potensi Unused: public/{$ua}");
            }
        }
    }
}
