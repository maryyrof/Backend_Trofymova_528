<?php
// TODO 1: PREPARING ENVIRONMENT
session_start();

// Функція для отримання коментарів
function getComments($filename) {
    $comments = [];
    if (file_exists($filename)) {
        $fileStream = fopen($filename, "r");
        while (!feof($fileStream)) {
            $jsonString = fgets($fileStream);
            if (empty($jsonString)) break;
            $array = json_decode($jsonString, true);
            if (!empty($array)) {
                $comments[] = $array;
            }
        }
        fclose($fileStream);
    }
    return $comments;
}

// TODO 3: CODE by REQUEST METHODS
$errors = [];
$success = false;

// Допоміжна функція для безпечного отримання даних (замість ??)
function getPostValue($key) {
    return isset($_POST[$key]) ? $_POST[$key] : '';
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // 1) Validate
    $name = trim(getPostValue('name'));
    $email = trim(getPostValue('email'));
    $text = trim(getPostValue('text'));

    if (empty($name)) {
        $errors[] = "Ім'я обов'язкове";
    }
    if (empty($email)) {
        $errors[] = "Email обов'язковий";
    }
    if (empty($text)) {
        $errors[] = "Текст повідомлення обов'язковий";
    }

    // 2) Working with data source (if valid)
    if (empty($errors)) {
        $data = [
                'name' => $name,
                'email' => $email,
                'text' => $text,
                'date' => date('Y-m-d H:i:s')
        ];

        $jsonString = json_encode($data);
        $fileName = 'comments.csv';

        // Запис у файл
        $fileStream = fopen($fileName, 'a');
        fwrite($fileStream, $jsonString . "\n");
        fclose($fileStream);

        $success = true;
        // Очищення пост-даних
        $_POST = [];
    }
}

// TODO 4: RENDER
$comments = getComments('comments.csv');
?>
<!DOCTYPE html>
<html lang="uk">
<?php require_once 'sectionHead.php' ?>
<body>
<div class="container">
    <!-- navbar menu-->
    <?php require_once 'sectionNavbar.php' ?> <br>

    <!-- guestbook section -->
    <div class="card card-primary">
        <div class="card-header bg-primary text-light">Guest Book form</div>
        <div class="card-body">
            <div class="row">
                <div class="col-sm-6">
                    <?php if ($success): ?>
                        <div class="alert alert-success">Коментар успішно додано!</div>
                    <?php endif; ?>

                    <?php if (!empty($errors)): ?>
                        <div class="alert alert-danger">
                            <ul class="mb-0">
                                <?php foreach ($errors as $error): ?>
                                    <li><?= htmlspecialchars($error) ?></li>
                                <?php endforeach; ?>
                            </ul>
                        </div>
                    <?php endif; ?>

                    <form method="POST" action="">
                        <div class="mb-3">
                            <label for="name" class="form-label">Ім'я</label>
                            <input type="text" class="form-control" id="name" name="name" value="<?= htmlspecialchars(getPostValue('name')) ?>">
                        </div>
                        <div class="mb-3">
                            <label for="email" class="form-label">Email</label>
                            <input type="email" class="form-control" id="email" name="email" value="<?= htmlspecialchars(getPostValue('email')) ?>">
                        </div>
                        <div class="mb-3">
                            <label for="text" class="form-label">Повідомлення</label>
                            <textarea class="form-control" id="text" name="text" rows="3"><?= htmlspecialchars(getPostValue('text')) ?></textarea>
                        </div>
                        <button type="submit" class="btn btn-primary">Відправити</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
    <br>

    <div class="card card-primary">
        <div class="card-header bg-body-secondary text-dark">Сomments</div>
        <div class="card-body">
            <div class="row">
                <div class="col-sm-6">
                    <?php if (empty($comments)): ?>
                        <p>Коментарів поки немає.</p>
                    <?php else: ?>
                        <?php
                        // Виводимо з кінця, щоб нові були зверху
                        $comments = array_reverse($comments); ?>
                        <?php foreach ($comments as $comment): ?>
                            <div class="border-bottom pb-2 mb-2">
                                <strong><?= htmlspecialchars($comment['name']) ?></strong>
                                <small class="text-muted">(<?= htmlspecialchars(isset($comment['date']) ? $comment['date'] : '') ?>)</small><br>
                                <small class="text-muted"><?= htmlspecialchars($comment['email']) ?></small><br>
                                <p><?= nl2br(htmlspecialchars($comment['text'])) ?></p>
                            </div>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
</div>
</body>
</html>