<?php

namespace App\Controllers;

/**
 * Class AboutMeController
 *
 * Контролер, який повертає сторінку "About Me".
 *
 * @package App\Controllers
 */
class AboutMeController
{
    /**
     * Повертає HTML-шаблон сторінки About Me.
     *
     * @return string
     */
    public function index(): string
    {
        $name = "Єгор Лютий";
        $age  = 17;
        $skills = ["PHP", "JavaScript", "SQL", "Git"];

        ob_start();
        include __DIR__ . '/../../views/aboutme.php';
        return ob_get_clean();
    }
}
