<!DOCTYPE html>
<html>
<?php require_once __DIR__ . '/../sectionHead.php' ?>
<body>
<div class="container">
    <?php require_once __DIR__ . '/../sectionNavbar.php' ?>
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

            <?php if (!empty($infoMessage)): ?>
                <hr/>
                <span style='color:red'><?= $infoMessage ?></span>
            <?php endif; ?>
        </div>
    </div>
</div>
</body>
</html>
