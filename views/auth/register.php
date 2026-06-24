<section class="container auth auth-page">
    <form class="form auth-card" method="POST" novalidate>
        <div class="form-header">
            <span class="form-kicker">Start your fitness journey</span>
            <h1>Create your account</h1>
            <p>Join Infinity Gym and manage your membership, classes, and progress from one place.</p>
        </div>

        <?php if ($error): ?>
            <p class="error"><?= e($error) ?></p>
        <?php endif; ?>

        <div class="form-grid two-columns">
            <div>
                <label for="first_name">First name</label>
                <input id="first_name" type="text" name="first_name" value="<?= e($_POST['first_name'] ?? '') ?>" placeholder="Sophie" autocomplete="given-name" required>
            </div>
            <div>
                <label for="last_name">Last name</label>
                <input id="last_name" type="text" name="last_name" value="<?= e($_POST['last_name'] ?? '') ?>" placeholder="Dubois" autocomplete="family-name" required>
            </div>
        </div>

        <label for="email">Email address</label>
        <input id="email" type="email" name="email" value="<?= e($_POST['email'] ?? '') ?>" placeholder="sophie.dubois@example.be" autocomplete="email" required>

        <label for="phone">Phone number <span class="optional">optional</span></label>
        <input id="phone" type="tel" name="phone" value="<?= e($_POST['phone'] ?? '') ?>" placeholder="+32 470 12 34 56" autocomplete="tel">

        <label for="password">Password</label>
        <div class="password-wrap">
            <input id="password" type="password" name="password" placeholder="Minimum 8 characters" autocomplete="new-password" minlength="8" required>
            <button class="password-toggle" type="button" data-target="password" aria-label="Show password" title="Show password">
                <span class="eye-open">👁️</span>
                <span class="eye-closed">🙈</span>
            </button>
        </div>

        <label for="confirm_password">Confirm password</label>
        <div class="password-wrap">
            <input id="confirm_password" type="password" name="confirm_password" placeholder="Repeat your password" autocomplete="new-password" minlength="8" required>
            <button class="password-toggle" type="button" data-target="confirm_password" aria-label="Show password" title="Show password">
                <span class="eye-open">👁️</span>
                <span class="eye-closed">🙈</span>
            </button>
        </div>

        <label class="checkbox-row">
            <input type="checkbox" name="terms" value="1" required>
            <span>I agree to the terms and privacy policy.</span>
        </label>

        <button class="btn full" type="submit">Create account</button>
        <p class="form-note">Already have an account? <a href="<?= url('login') ?>">Login</a></p>
    </form>
</section>
