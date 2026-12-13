<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login — SIM HRM</title>
    <link rel="icon" href="<?= url('assets/img/favicon.png') ?>" type="image/png">
    <link href="https://fonts.googleapis.com/css?family=Open+Sans:300,400,600,700|Poppins:300,400,500,600,700" rel="stylesheet">
    <link href="<?= url('assets/vendor/bootstrap/css/bootstrap.min.css') ?>" rel="stylesheet">
    <style>
        body { font-family: 'Poppins', Arial, sans-serif; background: #f4f4f4; }
        .login-wrap { min-height: 100vh; display: flex; align-items: center; justify-content: center; }
        .login-card { background: #fff; border-radius: 12px; box-shadow: 0 4px 20px rgba(0,0,0,.1); padding: 2.5rem; width: 100%; max-width: 400px; }
        .login-card h1 { color: #ffcc00; font-weight: 700; text-align: center; }
        .btn-login { background: #ffcc00; border: none; color: #333; font-weight: 600; width: 100%; }
        .btn-login:hover { background: #ffd700; color: #333; }
        .error { color: #dc3545; text-align: center; margin-top: 1rem; }
    </style>
</head>

<body>
    <div class="login-wrap">
        <div class="login-card">
            <h1>CV. Saksana Antakara</h1>
            <p class="text-center text-muted">SIM HRM — Human Resource Management</p>
            <form action="<?= url('login') ?>" method="post">
                <?= csrf_field() ?>
                <div class="mb-3">
                    <label for="username" class="form-label">Username</label>
                    <input type="text" class="form-control" id="username" name="username" required autocomplete="username">
                </div>
                <div class="mb-3">
                    <label for="password" class="form-label">Password</label>
                    <input type="password" class="form-control" id="password" name="password" required autocomplete="current-password">
                </div>
                <button type="submit" class="btn btn-login">Login</button>
            </form>
            <?php if (!empty($error)): ?>
                <p class="error"><?= e($error) ?></p>
            <?php endif; ?>
        </div>
    </div>
</body>

</html>
