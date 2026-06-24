<section class="container auth auth-page">
    <form class="form auth-card" method="POST" novalidate>
        <div class="form-header">
            <span class="form-kicker">Welcome back</span>
            <h1>Login</h1>
            <p>Access your Infinity Gym dashboard.</p>
        </div>

        <?php if ($error): ?>
            <p class="error"><?= e($error) ?></p>
        <?php endif; ?>

        <label for="email">Email address</label>
        <input id="email" type="email" name="email" value="<?= e($_POST['email'] ?? '') ?>" placeholder="you@example.com" autocomplete="email" required>

        <label for="password">Password</label>
        <div class="password-wrap">
            <input id="password" type="password" name="password" autocomplete="current-password" required>
            <button class="password-toggle" type="button" data-target="password" aria-label="Show password" title="Show password">
                <span class="eye-open">👁️</span>
                <span class="eye-closed">🙈</span>
            </button>
        </div>

        <button class="btn full" type="submit">Login</button>
        <p class="form-note">No account? <a href="<?= url('register') ?>">Create one</a></p>
    </form>
</section>
