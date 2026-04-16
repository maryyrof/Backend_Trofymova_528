<!DOCTYPE html>
<html lang="uk">
<?php require_once __DIR__ . '/../sectionHead.php' ?>
<body>
<div class="container">
    <?php require_once __DIR__ . '/../sectionNavbar.php' ?>
    <br>

    <!-- Форма додавання коментаря -->
    <div class="card card-primary">
        <div class="card-header bg-primary text-light">Guest Book form</div>
        <div class="card-body">
            <?php if ($success ?? false): ?>
                <div class="alert alert-success">Коментар успішно додано!</div>
            <?php endif; ?>

            <?php if (!empty($errors ?? [])): ?>
                <div class="alert alert-danger">
                    <ul class="mb-0">
                        <?php foreach ($errors as $error): ?>
                            <li><?= htmlspecialchars($error) ?></li>
                        <?php endforeach; ?>
                    </ul>
                </div>
            <?php endif; ?>

            <form method="POST">
                <div class="mb-3">
                    <label for="name" class="form-label">Ім'я</label>
                    <input type="text" class="form-control" id="name" name="name" required>
                </div>
                <div class="mb-3">
                    <label for="email" class="form-label">Email</label>
                    <input type="email" class="form-control" id="email" name="email" required>
                </div>
                <div class="mb-3">
                    <label for="text" class="form-label">Повідомлення</label>
                    <textarea class="form-control" id="text" name="text" rows="3" required></textarea>
                </div>
                <button type="submit" class="btn btn-primary">Відправити</button>
            </form>
        </div>
    </div>
    <br>

    <!-- Список коментарів -->
    <div class="card card-primary">
        <div class="card-header bg-body-secondary text-dark">Коментарі</div>
        <div class="card-body">
            <?php if (empty($comments ?? [])): ?>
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
</body>
</html>