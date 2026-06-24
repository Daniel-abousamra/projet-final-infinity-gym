<section class="container page">
    <h1>Welcome, <?= e($_SESSION['user_name'] ?? $_SESSION['user']) ?>!</h1>
    <p class="lead">This is your personal gym space. From here, you can see your plan, your booked classes and your progress notes.</p>

    <div class="cards dashboard-cards">
        <div class="card">
            <h3>Your Membership</h3>
            <?php if ($plan): ?>
                <p><b>Current plan:</b> <?= e($plan['plan_name']) ?></p>
                <p><small>Selected on: <?= e($plan['selected_at']) ?></small></p>
            <?php else: ?>
                <p>No plan selected yet.</p>
                <a class="btn small" href="<?= url('pricing') ?>">Choose a Plan</a>
            <?php endif; ?>
        </div>

        <div class="card">
            <h3>Book a Class</h3>
            <form method="POST" action="<?= url('book-class') ?>">
                <select name="class_name" required>
                    <option value="">Select a class</option>
                    <option>Strength Training</option>
                    <option>Cardio Burn</option>
                    <option>Yoga Stretch</option>
                </select>
                <button class="btn small" type="submit">Book</button>
            </form>
        </div>



        <div class="card selected-coach-card">
            <h3>Your Coach</h3>
            <?php if ($selectedCoach): ?>
                <div class="mini-coach">
                    <img src="<?= asset($selectedCoach['image']) ?>" alt="<?= e($selectedCoach['name']) ?>">
                    <div>
                        <p><b><?= e($selectedCoach['name']) ?></b></p>
                        <p><?= e($selectedCoach['specialty']) ?></p>
                        <small>Selected on: <?= e($selectedCoach['selected_at']) ?></small>
                    </div>
                </div>
                <a class="btn small ghost" href="<?= url('coaches') ?>">Change Coach</a>
            <?php else: ?>
                <p>No coach selected yet.</p>
                <a class="btn small" href="<?= url('coaches') ?>">Choose a Coach</a>
            <?php endif; ?>
        </div>

        <div class="card">
            <h3>Add Progress</h3>
            <form method="POST" action="<?= url('add-progress') ?>">
                <textarea name="note" placeholder="Example: Today I trained legs for 45 minutes." required></textarea>
                <button class="btn small" type="submit">Save Note</button>
            </form>
        </div>
    </div>

    <div class="cards">
        <div class="card">
            <h3>Your Bookings</h3>
            <?php if ($bookings): ?>
                <ul class="simple-list">
                    <?php foreach ($bookings as $booking): ?>
                        <li><?= e($booking['class_name']) ?> <small><?= e($booking['booked_at']) ?></small></li>
                    <?php endforeach; ?>
                </ul>
            <?php else: ?>
                <p>No classes booked yet.</p>
            <?php endif; ?>
        </div>

        <div class="card">
            <h3>Your Progress Notes</h3>
            <?php if ($progress): ?>
                <ul class="simple-list">
                    <?php foreach ($progress as $note): ?>
                        <li><?= e($note['note']) ?> <small><?= e($note['created_at']) ?></small></li>
                    <?php endforeach; ?>
                </ul>
            <?php else: ?>
                <p>No progress notes yet.</p>
            <?php endif; ?>
        </div>
    </div>
</section>
