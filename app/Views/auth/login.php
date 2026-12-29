<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - BookaCoffe</title>
    <link rel="stylesheet" href="<?= base_url('css/style.css') ?>">
    <link rel="stylesheet" href="<?= base_url('css/login.css') ?>">
</head>
<body>

    <div class="login-container">
        <div class="login-left">
            <h1>BOOKA<span>COFFE</span></h1>
            <p>Good Coffee, Good Mood.</p>

            <div class="coffee-icon">☕</div>

            <h2>Welcome to BookaCoffe</h2>
            <p>Nikmati pengalaman kopi terbaik bersama kami.</p>
        </div>

        <div class="login-right">
            <h2>Login Account</h2>
            <p>Silakan masuk ke akun Anda</p>

            <?= view('partials/flash') ?>

            <form id="login-form" action="<?= site_url('login') ?>" method="post">
                <?= csrf_field() ?>

                <div class="form-group">
                    <label for="username">Username</label>
                    <input id="username" name="username" type="text" placeholder="Masukkan username" value="<?= esc(old('username') ?? '') ?>" required>
                </div>

                <div class="form-group">
                    <label for="password">Password</label>
                    <input id="password" name="password" type="password" placeholder="Masukkan password" required>
                </div>

                <div class="form-group">
                    <label for="role">Login Sebagai</label>
                    <select id="role" name="role" required>
                        <option value="">Pilih Peran</option>
                        <option value="admin" <?= old('role') === 'admin' ? 'selected' : '' ?>>Admin</option>
                        <option value="kasir" <?= old('role') === 'kasir' ? 'selected' : '' ?>>Kasir</option>
                        <option value="owner" <?= old('role') === 'owner' ? 'selected' : '' ?>>Owner</option>
                    </select>
                </div>

                <button type="submit">LOGIN</button>
            </form>

            <div class="demo-access">
                <p>Atau masuk cepat dengan akun demo:</p>
                <div>
                    <button type="button" data-demo-role="admin">Admin</button>
                    <button type="button" data-demo-role="kasir">Kasir</button>
                    <button type="button" data-demo-role="owner">Owner</button>
                </div>
            </div>

            <p class="login-footer">© 2026 BookaCoffe</p>
        </div>
    </div>

<script src="<?= base_url('js/ui.js') ?>"></script>
</body>
</html>
