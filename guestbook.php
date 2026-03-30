<?php
// TODO 1: PREPARING ENVIRONMENT
session_start();

// Підключення до конфігурації БД
$aConfig = require_once 'config.php';

// Підключення до БД
function getDbConnection($config) {
    return mysqli_connect($config['host'], $config['user'], $config['pass'], $config['name']);
}

// Функція для отримання коментарів з БД (замість CSV)
function getCommentsFromDb($db) {
    $query = 'SELECT * FROM comments ORDER BY date DESC';
    $dbResponse = mysqli_query($db, $query);
    return mysqli_fetch_all($dbResponse, MYSQLI_ASSOC);
}

// Допоміжна функція для безпечного отримання даних
function getPostValue($key) {
    return isset($_POST[$key]) ? $_POST[$key] : '';
}

// TODO 3: CODE by REQUEST METHODS
$errors = [];
$success = false;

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

    // 2) Working with data source (if valid) - ЗАМІНА: файл → БД
    if (empty($errors)) {
        $db = getDbConnection($aConfig);

        // Екранування даних для безпеки (мінімум)
        $name = mysqli_real_escape_string($db, $name);
        $email = mysqli_real_escape_string($db, $email);
        $text = mysqli_real_escape_string($db, $text);
        $date = date('Y-m-d H:i:s');

        // SQL запит для вставки коментаря
        $query = "INSERT INTO comments (email, name, text, date) 
                  VALUES ('$email', '$name', '$text', '$date')";

        mysqli_query($db, $query);
        mysqli_close($db);

        $success = true;
        // Очищення пост-даних
        $_POST = [];

        // Перенаправлення, щоб уникнути повторного відправлення форми
        header("Location: guestbook.php");
        exit;
    }
}

//======================================
// TODO 4: RENDER - отримання коментарів з БД
//======================================
$db = getDbConnection($aConfig);
$comments = getCommentsFromDb($db); // Вже відсортовані по DESC
mysqli_close($db);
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
                        <?php foreach ($comments as $comment): ?>
                            <div class="border-bottom pb-2 mb-2">
                                <strong><?= htmlspecialchars($comment['name']) ?></strong>
                                <small class="text-muted">(<?= htmlspecialchars($comment['date']) ?>)</small><br>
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