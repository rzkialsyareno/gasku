<?php
namespace App\Helpers;

class View {
  public static function render(string $view, array $data = [], ?string $layout = 'layouts/main.php'): string {
    $viewFile = __DIR__ . '/../Views/' . ltrim($view, '/');
    if (!file_exists($viewFile)) return "View not found: " . htmlspecialchars($view);
    extract($data);
    ob_start();
    include $viewFile;
    $content = ob_get_clean();

    if ($layout) {
      $layoutFile = __DIR__ . '/../Views/' . ltrim($layout, '/');
      if (file_exists($layoutFile)) {
        ob_start(); include $layoutFile; return ob_get_clean();
      }
    }
    return $content;
  }
}
