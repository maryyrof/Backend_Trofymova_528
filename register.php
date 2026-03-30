<?php
// TODO 1: PREPARING ENVIRONMENT
session_start();

// Підключення до конфігурації БД
$aConfig = require_once 'config.php';

// Функція для підключення до БД
function getDbConnection($config) {
    return mysqli_connect($config['host'], $config['user'], $config['pass'], $config['name']);
}

// TODO 2: ROUTING
if (!empty($_SESSION['auth'])) {
    header('Location: admin.php');
    exit;
}

// TODO 3: CODE by REQUEST METHODS
$infoMessage = '';

if (!empty($_POST['email']) && !empty($_POST['password'])) {

    $email = trim($_POST['email']);
    $password = $_POST['password'];

    // Підключення до БД
    $db = getDbConnection($aConfig);

    if (!$db) {
        $infoMessage = "Помилка підключення до бази даних!";
    } else {
        // Екранування email для безпеки
        $emailEscaped = mysqli_real_escape_string($db, $email);

        // Перевірка: чи існує вже такий email
        $query = "SELECT id FROM users WHERE email = '$emailEscaped'";
        $result = mysqli_query($db, $query);

        if ($result && mysqli_num_rows($result) > 0) {
            $infoMessage = "Такий користувач вже існує! Перейдіть на сторінку входу. ";
            $infoMessage .= "<a href='login.php'>Сторінка входу</a>";
        } else {
            // Хешування пароля
            $passwordHash = password_hash($password, PASSWORD_DEFAULT);
            $date = date('Y-m-d H:i:s');

            // Вставка нового користувача в БД
            $query = "INSERT INTO users (email, password, date) 
                        VALUES ('$emailEscaped', '$passwordHash', '$date')";

            if (mysqli_query($db, $query)) {
                // Успішна реєстрація - перенаправляємо на login.php
                mysqli_close($db);
            } else {
                $infoMessage = "Помилка реєстрації: " . mysqli_error($db);
            }
        }
        mysqli_close($db);
    }

} elseif (!empty($_POST)) {
    $infoMessage = 'Заповніть форму реєстрації!';
}
?>

<!DOCTYPE html>
<html>
<?php require_once 'sectionHead.php' ?>
<body>
<div class="container">
    <?php require_once 'sectionNavbar.php' ?>
    <br>
    <div class="card card-primary">
        <div class="card-header bg-success text-light">Register form</div>
        <div class="card-body">
            <form method="post">
                <div class="form-group">
                    <label>Email</label>
                    <input class="form-control" type="email" name="email" required/>
                </div>
                <div class="form-group">
                    <label>Password</label>
                    <input class="form-control" type="password" name="password" required/>
                </div>
                <br>
                <div class="form-group">
                    <input type="submit" class="btn btn-primary" name="formRegister" value="Зареєструватися"/>
                </div>
            </form>
            <?php if ($infoMessage): ?>
                <hr/>
                <span style='color:red'><?= $infoMessage ?></span>
            <?php endif; ?>
        </div>
    </div>
</div>
</body>
</html>