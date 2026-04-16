<?php
namespace guestbook\Controllers;

class HomeController
{
    public function execute()
    {
        // Просто показуємо головну сторінку
        $this->renderView();
    }

    public function renderView($arguments = [])
    {
        extract($arguments);
        require_once __DIR__ . '/../Views/home.php';
    }
}
