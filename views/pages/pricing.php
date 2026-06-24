<section class="container page">
    <h1>Pricing</h1>
    <p class="lead">Compare the plans and choose the one that fits your training style.</p>
    <div class="cards">
        <?php foreach ([
            'Basic' => ['$20/month', 'Gym access.'],
            'Standard' => ['$35/month', 'Gym + classes.'],
            'Premium' => ['$60/month', 'Gym + classes + coach.']
        ] as $plan => $info): ?>
            <div class="card price">
                <h3><?= e($plan) ?></h3>
                <h2><?= e($info[0]) ?></h2>
                <p><?= e($info[1]) ?></p>
                <?php if (isLoggedIn()): ?>
                    <form method="POST" action="<?= url('choose-plan') ?>">
                        <input type="hidden" name="plan" value="<?= e($plan) ?>">
                        <button class="btn small" type="submit">Choose Plan</button>
                    </form>
                <?php else: ?>
                    <a class="btn small" href="<?= url('register') ?>">Create Account</a>
                <?php endif; ?>
            </div>
        <?php endforeach; ?>
    </div>
</section>
