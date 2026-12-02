<?php
// CONTROLLER: login (farmer or specialist), farmer sign-up, logout, first-time setup.
class AuthController {
    private function start(array $u, bool $remember = false): void {
        session_regenerate_id(true);
        $_SESSION['user'] = ['id' => $u['id'], 'name' => $u['name'], 'role' => $u['role']];
        if ($remember) setcookie(session_name(), session_id(), time() + 30 * 86400, '/');
    }
    private function page(string $tab, string $err): void {
        view('login', ['active' => '', 'tab' => $tab, 'err' => $err, 'as' => ($_GET['as'] ?? '') === 'specialist' ? 'specialist' : 'farmer',
                       'verifiedCount' => ReportModel::verifiedCount(), 'diseaseCount' => count(DiseaseModel::all())]);
    }

    public function login(): void {
        $err = '';
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $u = csrf_ok() ? UserModel::verify($_POST['contact'] ?? '', $_POST['password'] ?? '') : null;
            $wantsSpecialist = ($_GET['as'] ?? '') === 'specialist';
            if ($u && $wantsSpecialist && $u['role'] !== 'specialist') $err = 'This account is not an extension specialist.';
            elseif ($u) { $this->start($u, !empty($_POST['remember'])); header('Location: ' . ($u['role'] === 'specialist' ? 'console.php' : 'dashboard.php')); exit; }
            else $err = csrf_ok() ? 'Wrong phone/email or password.' : 'Session expired. Please try again.';
        }
        $this->page(($_GET['tab'] ?? '') === 'create' ? 'create' : 'signin', $err);
    }

    // Public sign-up always creates a farmer.
    public function register(): void {
        $err = '';
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $name = trim($_POST['name'] ?? ''); $contact = UserModel::normalize($_POST['contact'] ?? ''); $pw = $_POST['password'] ?? '';
            if (!csrf_ok()) $err = 'Session expired. Please try again.';
            elseif (!$name || !UserModel::validContact($contact)) $err = 'Enter your name and a valid email or mobile number.';
            elseif (strlen($pw) < 6) $err = 'Password must be at least 6 characters.';
            elseif ($pw !== ($_POST['confirm'] ?? '')) $err = 'Passwords do not match.';
            elseif (UserModel::findByContact($contact)) $err = 'That email or number is already registered.';
            else { $this->start(UserModel::create($name, $contact, $pw)); header('Location: dashboard.php'); exit; }
        }
        $this->page('create', $err);
    }

    public function logout(): void { $_SESSION = []; session_destroy(); header('Location: index.php'); exit; }

    // Run once to create the first specialist, then delete setup.php.
    public function setup(): void {
        $msg = '';
        if (!UserModel::hasSpecialist() && $_SERVER['REQUEST_METHOD'] === 'POST' && csrf_ok()) {
            $name = trim($_POST['name'] ?? ''); $contact = UserModel::normalize($_POST['contact'] ?? ''); $pw = $_POST['password'] ?? '';
            if ($name && UserModel::validContact($contact) && strlen($pw) >= 8) {
                UserModel::create($name, $contact, $pw, 'specialist');
                $msg = 'Specialist account created. Delete setup.php now, then log in.';
            } else $msg = 'Enter a name, a valid email or mobile number, and a password of 8+ characters.';
        }
        view('setup', ['active' => '', 'msg' => $msg, 'hasSpecialist' => UserModel::hasSpecialist()]);
    }
}
