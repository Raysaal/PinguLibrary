<?php
function mergeLayout($layoutPath, $viewPath) {
    if (!file_exists($layoutPath) || !file_exists($viewPath)) return;
    
    $layout = file_get_contents($layoutPath);
    $view = file_get_contents($viewPath);
    
    if (strpos($view, '@extends') === false) return; // Already merged
    
    // Extract title
    preg_match('/@section\(\'title\',\s*\'(.*?)\'\)/', $view, $titleMatch);
    $title = $titleMatch[1] ?? 'App';
    
    // Extract header_title (admin)
    preg_match('/@section\(\'header_title\',\s*\'(.*?)\'\)/', $view, $htMatch);
    $header_title = $htMatch[1] ?? '';
    
    // Extract header_subtitle (admin)
    preg_match('/@section\(\'header_subtitle\',\s*\'(.*?)\'\)/', $view, $hsMatch);
    $header_subtitle = $hsMatch[1] ?? '';

    // Extract styles
    preg_match('/@section\(\'styles\'\)(.*?)@endsection/s', $view, $stylesMatch);
    $styles = $stylesMatch[1] ?? '';
    
    // Extract content
    $contentBody = '';
    $pieces = explode("@section('content')", $view);
    if(count($pieces) > 1) {
        $afterContent = $pieces[1];
        $bodyPieces = preg_split('/(@endsection|@section\(\'scripts\'\))/', $afterContent);
        $contentBody = trim($bodyPieces[0]);
    }
    
    // Extract scripts
    preg_match('/@section\(\'scripts\'\)(.*?)@endsection/s', $view, $scriptsMatch);
    $scripts = $scriptsMatch[1] ?? '';
    
    // Replace in layout
    $merged = str_replace("@yield('title')", $title, $layout);
    $merged = str_replace("@yield('header_title')", $header_title, $merged);
    $merged = str_replace("@yield('header_subtitle')", $header_subtitle, $merged);
    $merged = str_replace("@yield('styles')", rtrim($styles), $merged);
    $merged = str_replace("@yield('scripts')", rtrim($scripts), $merged);
    
    // For content, it's safer to replace @yield('content')
    $merged = str_replace("@yield('content')", $contentBody, $merged);
    
    // Clean up empty yields just in case
    $merged = preg_replace('/@yield\(\'.*?\'\)/', '', $merged);
    
    file_put_contents($viewPath, $merged);
}

// Admin
$adminLayout = __DIR__ . '/resources/views/admin/layout.blade.php';
mergeLayout($adminLayout, __DIR__ . '/resources/views/admin/dashboard.blade.php');
mergeLayout($adminLayout, __DIR__ . '/resources/views/admin/buku.blade.php');
mergeLayout($adminLayout, __DIR__ . '/resources/views/admin/siswa.blade.php');
mergeLayout($adminLayout, __DIR__ . '/resources/views/admin/peminjaman.blade.php');

// Siswa
$siswaLayout = __DIR__ . '/resources/views/siswa/layout.blade.php';
mergeLayout($siswaLayout, __DIR__ . '/resources/views/siswa/dashboard.blade.php');
mergeLayout($siswaLayout, __DIR__ . '/resources/views/siswa/koleksi.blade.php');
mergeLayout($siswaLayout, __DIR__ . '/resources/views/siswa/riwayat.blade.php');

if (file_exists($adminLayout)) unlink($adminLayout);
if (file_exists($siswaLayout)) unlink($siswaLayout);

echo "All layouts merged successfully!";
