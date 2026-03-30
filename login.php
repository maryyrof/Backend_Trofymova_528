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
        // Екранування для безпеки
        $emailEscaped = mysqli_real_escape_string($db, $email);

        // Пошук користувача в БД
        $query = "SELECT * FROM users WHERE email = '$emailEscaped'";
        $result = mysqli_query($db, $query);

        if ($result) {
            $user = mysqli_fetch_assoc($result);

            // Перевірка пароля (БЕЗПЕКА!)
            if ($user && password_verify($password, $user['password'])) {
                // Успішний вхід - створюємо сесію
                $_SESSION['auth'] = true;
                $_SESSION['user_email'] = $user['email'];

                mysqli_close($db);
                header('Location: admin.php');
                exit;
            } else {
                $infoMessage = "Такого користувача не існує або неправильний пароль. ";
                $infoMessage .= "<a href='register.php'>Сторінка реєстрації</a>";
            }
        } else {
            $infoMessage = "Помилка запиту: " . mysqli_error($db);
        }
        mysqli_close($db);
    }

} elseif (!empty($_POST)) {
    $infoMessage = 'Заповніть форму авторизації!';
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
        <div class="card-header bg-primary text-light">Login form</div>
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
                    <input type="submit" class="btn btn-primary" name="form" value="Увійти"/>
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