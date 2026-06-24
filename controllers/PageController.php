<?php
class PageController extends Controller {
    public function home() { $this->render('pages/home', ['title' => 'Home']); }
    public function about() { $this->render('pages/about', ['title' => 'About']); }
    public function classes() { $this->render('pages/classes', ['title' => 'Classes']); }
    public function coaches() {
        $gym = new Gym();
        $this->render('pages/coaches', [
            'title' => 'Coaches',
            'coaches' => $gym->getCoaches(),
            'selectedCoach' => isLoggedIn() ? $gym->getSelectedCoach($_SESSION['user']) : null
        ]);
    }
    public function pricing() { $this->render('pages/pricing', ['title' => 'Pricing']); }

    public function contact() {
        $data = [
            'title' => 'Contact',
            'success' => '',
            'error' => '',
            'old' => []
        ];

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $name = trim($_POST['name'] ?? '');
            $email = trim($_POST['email'] ?? '');
            $subject = trim($_POST['subject'] ?? '');
            $message = trim($_POST['message'] ?? '');

            $data['old'] = [
                'name' => $name,
                'email' => $email,
                'subject' => $subject,
                'message' => $message
            ];

            if ($name === '' || $email === '' || $subject === '' || $message === '') {
                $data['error'] = 'Please fill in all fields.';
            } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
                $data['error'] = 'Please enter a valid email address.';
            } else {
                try {
                    $pdo = Database::connect();
                    $pdo->exec("CREATE TABLE IF NOT EXISTS contact_messages (
                        id INT AUTO_INCREMENT PRIMARY KEY,
                        name VARCHAR(120) NOT NULL,
                        email VARCHAR(160) NOT NULL,
                        subject VARCHAR(180) NOT NULL,
                        message TEXT NOT NULL,
                        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
                    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4");

                    $stmt = $pdo->prepare('INSERT INTO contact_messages (name, email, subject, message) VALUES (:name, :email, :subject, :message)');
                    $stmt->execute([
                        ':name' => $name,
                        ':email' => $email,
                        ':subject' => $subject,
                        ':message' => $message
                    ]);

                    $data['success'] = 'Your message has been sent successfully. We will contact you soon.';
                    $data['old'] = [];
                } catch (PDOException $e) {
                    $data['error'] = 'Message could not be sent. Please try again later.';
                }
            }
        }

        $this->render('pages/contact', $data);
    }

    public function dashboard() {
        if (!isLoggedIn()) { redirect('login'); }
        $gym = new Gym();
        $this->render('dashboard/index', [
            'title' => 'Dashboard',
            'plan' => $gym->getPlan($_SESSION['user']),
            'bookings' => $gym->getBookings($_SESSION['user']),
            'progress' => $gym->getProgress($_SESSION['user']),
            'coaches' => $gym->getCoaches(),
            'selectedCoach' => $gym->getSelectedCoach($_SESSION['user'])
        ]);
    }

    public function choosePlan() {
        if (!isLoggedIn()) { redirect('login'); }
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $gym = new Gym();
            $gym->choosePlan($_SESSION['user'], $_POST['plan'] ?? '');
        }
        redirect('dashboard');
    }

    public function bookClass() {
        if (!isLoggedIn()) { redirect('login'); }
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $gym = new Gym();
            $gym->bookClass($_SESSION['user'], $_POST['class_name'] ?? '');
        }
        redirect('dashboard');
    }

    public function selectCoach() {
        if (!isLoggedIn()) { redirect('login'); }
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $gym = new Gym();
            $gym->selectCoach($_SESSION['user'], $_POST['coach_id'] ?? '');
        }
        redirect('dashboard');
    }

    public function addProgress() {
        if (!isLoggedIn()) { redirect('login'); }
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $gym = new Gym();
            $gym->addProgress($_SESSION['user'], $_POST['note'] ?? '');
        }
        redirect('dashboard');
    }

    public function notFound() { $this->render('pages/404', ['title' => '404']); }
}
