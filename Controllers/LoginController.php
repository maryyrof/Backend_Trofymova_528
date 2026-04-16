<?php
namespace guestbook\Controllers;

use guestbook\Models\Database;

class LoginController
{
    private $db;

    public function __construct()
    {
        $this->db = Database::getInstance();
    }

    public function execute()
    {
        $errors = [];
        $success = false;

        // Визначаємо базовий шлях для редиректів
        $basePath = '/BackEnd_Practice2_Trofymova';

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $email = trim($_POST['email'] ?? '');
            $password = $_POST['password'] ?? '';

            // Валідація
            if (empty($email)) $errors[] = "Email обов'язковий";
            if (empty($password)) $errors[] = "Пароль обов'язковий";

            if (empty($errors)) {
                // Перевірка користувача в БД
                $query = "SELECT * FROM users WHERE email = :email";
                $stmt = $this->db->prepare($query);
                $stmt->execute([':email' => $email]);
                $user = $stmt->fetch();

                if ($user && password_verify($password, $user['password'])) {
                    // Успішний вхід
                    $_SESSION['auth'] = $user['id'];
                    $_SESSION['user_name'] = $user['name'];

                    // ✅ Редирект на головну або guestbook
                    header("Location: " . $basePath . "/guestbook");
                    exit;
                } else {
                    $errors[] = "Невірний email або пароль";
                }
            }
        }

        $this->renderView([
            'errors' => $errors,
            'success' => $success
        ]);
    }

    public function renderView($arguments = [])
    {
        extract($arguments);
        require_once __DIR__ . '/../Views/login.php';
    }
}
?>