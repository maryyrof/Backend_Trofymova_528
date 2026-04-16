<?php
namespace guestbook\Controllers;

use guestbook\Models\Database;

class GuestbookController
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
            $text = trim($_POST['text'] ?? '');

            if (empty($name)) $errors[] = "Ім'я обов'язкове";
            if (empty($email)) $errors[] = "Email обов'язковий";
            if (empty($text)) $errors[] = "Текст повідомлення обов'язковий";

            if (empty($errors)) {
                try {
                    $query = "INSERT INTO comments (email, name, text, date) 
                              VALUES (:email, :name, :text, NOW())";
                    $stmt = $this->db->prepare($query);
                    $stmt->execute([
                        ':email' => $email,
                        ':name' => $name,
                        ':text' => $text
                    ]);
                    $success = true;

                    // ✅ Редирект на guestbook
                    header("Location: " . $basePath . "/guestbook");
                    exit;
                } catch (\PDOException $e) {
                    $errors[] = "Помилка БД: " . $e->getMessage();
                }
            }
        }

        $query = "SELECT * FROM comments ORDER BY date DESC";
        $stmt = $this->db->query($query);
        $comments = $stmt->fetchAll(\PDO::FETCH_ASSOC);

        $this->renderView([
            'comments' => $comments,
            'errors' => $errors,
            'success' => $success
        ]);
    }

    public function renderView($arguments = [])
    {
        extract($arguments);
        require_once __DIR__ . '/../Views/guestbook.php';
    }
}
?>