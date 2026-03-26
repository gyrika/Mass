<?php

namespace App\Core;

class View
{
    public static function render(string $view, array $data = [], string $layout = 'app'): void
    {
        $viewPath = base_path('views/' . $view . '.php');

        if (! file_exists($viewPath)) {
            http_response_code(500);
            exit('View not found.');
        }

        extract($data, EXTR_SKIP);

        ob_start();
        require $viewPath;
        $content = ob_get_clean();

        $header = base_path('views/includes/header.php');
        $sidebar = base_path('views/includes/sidebar.php');
        $footer = base_path('views/includes/footer.php');

        require $header;

        if ($layout !== 'guest' && file_exists($sidebar)) {
            require $sidebar;
        }

        echo $content;

        require $footer;
    }
}
