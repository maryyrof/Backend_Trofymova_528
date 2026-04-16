<?php
// TODO 1: PREPARING ENVIRONMENT
session_start();

// TODO 2: ROUTING - перевірка авторизації
if (empty($_SESSION['auth'])) {
    header('Location: index.php');
    exit;
}

// TODO 3: CODE by REQUEST METHODS


// TODO 4: RENDER
?>

<!DOCTYPE html>
<html>
<?php require_once 'sectionHead.php' ?>
<body>
<div class="container">
    <!-- navbar menu -->
    <?php require_once 'sectionNavbar.php' ?>
    <br>

    <!-- admin section -->
    <div class="card card-primary">
        <div class="card-header bg-warning text-light">
            Admin Panel
        </div>
        <div class="card-body">
            <h4>
                Вітаємо,
                <?= htmlspecialchars(isset($_SESSION['user_email']) ? $_SESSION['user_email'] : 'Користувач') ?>!
            </h4>
            <p>Ви успішно авторизовані. Це захищена сторінка.</p>

            <hr>

            <!-- Кнопки навігації -->
            <a href="_backup/guestbook.php" class="btn btn-primary">До гостьової книги</a>
            <a href="logout.php" class="btn btn-danger">Вийти</a>
        </div>
    </div>
</div>
</body>
</html>