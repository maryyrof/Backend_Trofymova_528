<?php
namespace guestbook\Controllers;

use guestbook\Models\Database;

class RegisterController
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
            $name = trim($_POST['name'] ?? '');
            $email = trim($_POST['email'] ?? '');
            $password = $_POST['password'] ?? '';
            $confirm_password = $_POST['confirm_password'] ?? '';

            // Валідація
            if (empty($name)) $errors[] = "Ім'я обов'язкове";
            if (empty($email)) $errors[] = "Email обов'язковий";
            if (empty($password)) $errors[] = "Пароль обов'язковий";
            if ($password !== $confirm_password) $errors[] = "Паролі не співпадають";

            if (empty($errors)) {
                // Перевірка, чи існує email
                $query = "SELECT * FROM users WHERE email = :email";
                $stmt = $this->db->prepare($query);
                $stmt->execute([':email' => $email]);

                if ($stmt->fetch()) {
                    $errors[] = "Користувач з таким email вже існує";
                } else {
                    // Реєстрація нового користувача
                    $hashed_password = password_hash($password, PASSWORD_DEFAULT);
                    $query = "INSERT INTO users (name, email, password, created_at) 
                              VALUES (:name, :email, :password, NOW())";
                    $stmt = $this->db->prepare($query);

                    if ($stmt->execute([
                        ':name' => $name,
                        ':email' => $email,
                        ':password' => $hashed_password
                    ])) {
                        // ✅ Редирект на сторінку входу
                        header("Location: " . $basePath . "/login");
                        exit;
                    } else {
                        $errors[] = "Помилка реєстрації";
                    }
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
        require_once __DIR__ . '/../Views/register.php';
    }
}
?>