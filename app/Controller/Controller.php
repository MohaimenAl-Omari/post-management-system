<?php
namespace app\Controller;
class Controller
{
    // this function to move through the views.
    public function view(string $view, array $data = [])
    {
        $path = str_replace('.', '/', $view);
        $file = __DIR__ . '/../View/' . $path . '.php';
        if (!file_exists($file)) {
            http_response_code(500);
            include __DIR__ . '/../../public_errors/404.php';
            return;
        }
        extract($data);
        include $file;
    }

    // this function to redirect the pages.
    public function redirect(string $path)
    {
        header("Location: $path");
        exit;
    }
}