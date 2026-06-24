<section class="container page coaches-page">
    <div class="section-header">
        <span class="form-kicker">Professional Guidance</span>
        <h1>Meet Our Coaches</h1>
        <p class="lead">Choose the coach that matches your fitness goal. Each coach has a different specialty to help members train safely and effectively.</p>
    </div>

    <?php if (isLoggedIn() && $selectedCoach): ?>
        <div class="success coach-selected-box">
            Your selected coach is <strong><?= e($selectedCoach['name']) ?></strong> — <?= e($selectedCoach['specialty']) ?>.
        </div>
    <?php endif; ?>

    <div class="coach-grid">
        <?php foreach ($coaches as $coach): ?>
            <article class="card coach-card <?= ($selectedCoach && (int)$selectedCoach['id'] === (int)$coach['id']) ? 'selected' : '' ?>">
                <img class="coach-photo" src="<?= asset($coach['image']) ?>" alt="<?= e($coach['name']) ?>">
                <div class="coach-body">
                    <h3><?= e($coach['name']) ?></h3>
                    <p class="coach-specialty"><?= e($coach['specialty']) ?></p>
                    <p class="coach-exp"><?= e($coach['experience']) ?></p>
                    <p><?= e($coach['description']) ?></p>

                    <?php if (isLoggedIn()): ?>
                        <form method="POST" action="<?= url('select-coach') ?>">
                            <input type="hidden" name="coach_id" value="<?= e($coach['id']) ?>">
                            <button class="btn small" type="submit">
                                <?= ($selectedCoach && (int)$selectedCoach['id'] === (int)$coach['id']) ? 'Selected Coach' : 'Choose This Coach' ?>
                            </button>
                        </form>
                    <?php else: ?>
                        <a class="btn small" href="<?= url('login') ?>">Login to Choose</a>
                    <?php endif; ?>
                </div>
            </article>
        <?php endforeach; ?>
    </div>
</section>
