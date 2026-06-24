<?php
class App {
    private function getSlug() {
        $slug = trim($_GET['slug'] ?? '', '/');

        // Fallback for servers where .htaccess is disabled or the folder name changed.
        if ($slug === '') {
            $requestUri = parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH);
            $base = rtrim(str_replace('\\', '/', dirname($_SERVER['SCRIPT_NAME'] ?? '')), '/');
            if ($base && strpos($requestUri, $base) === 0) {
                $requestUri = substr($requestUri, strlen($base));
            }
            $slug = trim($requestUri, '/');
            if ($slug === 'index.php') {
                $slug = '';
            }
        }

        return $slug === '' ? 'home' : $slug;
    }

    public function run() {
        $slug = $this->getSlug();

        $pages = new PageController();
        $auth = new AuthController();

        $routes = [
            'home' => [$pages, 'home'],
            'about' => [$pages, 'about'],
            'classes' => [$pages, 'classes'],
            'coaches' => [$pages, 'coaches'],
            'pricing' => [$pages, 'pricing'],
            'contact' => [$pages, 'contact'],
            'dashboard' => [$pages, 'dashboard'],
            'login' => [$auth, 'login'],
            'register' => [$auth, 'register'],
            'logout' => [$auth, 'logout'],
            'choose-plan' => [$pages, 'choosePlan'],
            'book-class' => [$pages, 'bookClass'],
            'select-coach' => [$pages, 'selectCoach'],
            'add-progress' => [$pages, 'addProgress'],
        ];

        if (isset($routes[$slug])) {
            call_user_func($routes[$slug]);
        } else {
            $pages->notFound();
        }
    }
}
