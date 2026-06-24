<section class="container page">
    <h1>Our Classes</h1>
    <p class="lead">Choose a class that matches your goal. Logged-in users can book a class directly.</p>
    <div class="cards">
        <?php foreach (['Strength Training' => 'Build muscle with guided exercises.', 'Cardio Burn' => 'Improve endurance and burn calories.', 'Yoga Stretch' => 'Relax, stretch, and improve flexibility.'] as $name => $description): ?>
            <div class="card">
                <h3><?= e($name) ?></h3>
                <p><?= e($description) ?></p>
                <?php if (isLoggedIn()): ?>
                    <form method="POST" action="<?= url('book-class') ?>">
                        <input type="hidden" name="class_name" value="<?= e($name) ?>">
                        <button class="btn small" type="submit">Book Class</button>
                    </form>
                <?php else: ?>
                    <a class="btn small" href="<?= url('login') ?>">Login to Book</a>
                <?php endif; ?>
            </div>
        <?php endforeach; ?>
    </div>
</section>
