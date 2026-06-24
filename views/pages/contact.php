<section class="container page contact-page">
    <div class="section-header">
        <span class="form-kicker">Get in touch</span>
        <h1>Contact Us</h1>
        <p class="lead">Have a question about memberships, classes or personal training? Send us a message and our team will contact you as soon as possible.</p>
    </div>

    <div class="contact-grid">
        <div class="contact-info card">
            <h2>Infinity Gym Brussels</h2>
            <p class="muted">Your fitness journey starts here. Visit us, call us, or send a message anytime.</p>

            <div class="contact-item">
                <span>Email</span>
                <strong>info@infinitygym.com</strong>
            </div>
            <div class="contact-item">
                <span>Phone</span>
                <strong>+32 4 92 92 15 15</strong>
            </div>
            <div class="contact-item">
                <span>Address</span>
                <strong>Avenue Louise 45, Brussels, Belgium</strong>
            </div>
            <div class="contact-item">
                <span>Opening Hours</span>
                <strong>Mon - Sat: 06:00 - 22:00<br>Sunday: 08:00 - 18:00</strong>
            </div>
        </div>

        <form class="card contact-form" method="POST" action="<?= url('contact') ?>">
            <h2>Send a message</h2>

            <?php if (!empty($success)): ?>
                <div class="success"><?= e($success) ?></div>
            <?php endif; ?>
            <?php if (!empty($error)): ?>
                <div class="error"><?= e($error) ?></div>
            <?php endif; ?>

            <label for="name">Full name</label>
            <input id="name" name="name" type="text" placeholder="Your full name" value="<?= e($old['name'] ?? '') ?>" required>

            <label for="email">Email address</label>
            <input id="email" name="email" type="email" placeholder="your.email@example.com" value="<?= e($old['email'] ?? '') ?>" required>

            <label for="subject">Subject</label>
            <input id="subject" name="subject" type="text" placeholder="Membership, classes, pricing..." value="<?= e($old['subject'] ?? '') ?>" required>

            <label for="message">Message</label>
            <textarea id="message" name="message" placeholder="Write your message here..." required><?= e($old['message'] ?? '') ?></textarea>

            <button class="btn full" type="submit">Send Message</button>
            <p class="form-note">We usually reply within 24 hours.</p>
        </form>
    </div>

    <div class="card map-card">
        <div class="map-header">
            <div>
                <span class="form-kicker">Location</span>
                <h2>Find us on Google Maps</h2>
                <p class="muted">Avenue Louise 45, Brussels, Belgium</p>
            </div>
            <a class="btn ghost" href="https://www.google.com/maps/search/?api=1&query=Avenue+Louise+45+Brussels+Belgium" target="_blank" rel="noopener">Open in Maps</a>
        </div>
        <div class="google-map">
            <iframe
                title="Infinity Gym Google Map"
                src="https://maps.google.com/maps?q=Avenue%20Louise%2045%2C%20Brussels%2C%20Belgium&t=&z=15&ie=UTF8&iwloc=&output=embed"
                loading="lazy"
                referrerpolicy="no-referrer-when-downgrade"
                allowfullscreen>
            </iframe>
        </div>
    </div>
</section>
