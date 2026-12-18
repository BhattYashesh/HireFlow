<?php
declare(strict_types=1);
session_start();

/*
 * Local MySQL configuration. Override these values with environment variables
 * HIREFLOW_DB_HOST, HIREFLOW_DB_NAME, HIREFLOW_DB_USER and HIREFLOW_DB_PASS
 * if your Linux/XAMPP installation uses different credentials.
 * Defaults suit a common local development setup; verify them on your machine.
 */
define('DB_HOST', getenv('HIREFLOW_DB_HOST') ?: 'localhost');
define('DB_NAME', getenv('HIREFLOW_DB_NAME') ?: 'student');
define('DB_USER', getenv('HIREFLOW_DB_USER') ?: 'root');
define('DB_PASS', getenv('HIREFLOW_DB_PASS') !== false ? getenv('HIREFLOW_DB_PASS') : '');
// Optional: add a restricted Google Maps JavaScript API key to enable map clicking.
const MAPS_API_KEY = '';

function db(): PDO {
    static $pdo = null;
    if ($pdo instanceof PDO) return $pdo;
    $pdo = new PDO(
        'mysql:host=' . DB_HOST . ';dbname=' . DB_NAME . ';charset=utf8mb4',
        DB_USER,
        DB_PASS,
        [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES => false,
        ]
    );
    return $pdo;
}

function e(?string $value): string {
    return htmlspecialchars($value ?? '', ENT_QUOTES, 'UTF-8');
}

function redirect(string $page): never {
    header('Location: ' . $page);
    exit;
}

function current_employer_id(): int {
    return (int)($_SESSION['employer_id'] ?? 0);
}

function require_login(): void {
    if (!current_employer_id()) redirect('login.php');
}

function flash(string $message, string $type = 'success'): void {
    $_SESSION['flash'] = ['message' => $message, 'type' => $type];
}

function take_flash(): ?array {
    if (empty($_SESSION['flash'])) return null;
    $flash = $_SESSION['flash'];
    unset($_SESSION['flash']);
    return $flash;
}

function seed_demo_data(): void {
    $pdo = db();
    $count = (int)$pdo->query('SELECT COUNT(*) FROM employee_profiles')->fetchColumn();
    if ($count > 0) return;

    $demo = [
        ['Aarav Mehta','aarav.demo@example.com','Rajkot, Gujarat','Software & IT',3.5,8.5,'Frontend Developer','JavaScript, React, HTML, CSS','https://images.unsplash.com/photo-1500648767791-00dcc994a43e?w=700'],
        ['Diya Shah','diya.demo@example.com','Ahmedabad, Gujarat','Design',2.0,6.0,'UI/UX Designer','Figma, UI Design, Prototyping','https://images.unsplash.com/photo-1534528741775-53994a69daeb?w=700'],
        ['Krish Patel','krish.demo@example.com','Surat, Gujarat','Software & IT',5.0,12.0,'PHP Developer','PHP, MySQL, JavaScript, Laravel','https://images.unsplash.com/photo-1506794778202-cad84cf45f1d?w=700'],
        ['Mira Desai','mira.demo@example.com','Vadodara, Gujarat','Marketing',4.0,9.0,'Digital Marketing Executive','SEO, Analytics, Campaigns','https://images.unsplash.com/photo-1544005313-94ddf0286df2?w=700'],
        ['Reyansh Joshi','reyansh.demo@example.com','Rajkot, Gujarat','Sales',1.5,5.5,'Sales Executive','Lead Generation, CRM, Communication','https://images.unsplash.com/photo-1507003211169-0a1dd7228f2d?w=700'],
        ['Anaya Trivedi','anaya.demo@example.com','Ahmedabad, Gujarat','Human Resources',3.0,7.0,'HR Generalist','Recruitment, Onboarding, HR Operations','https://images.unsplash.com/photo-1551836022-d5d88e9218df?w=700'],
    ];
    $stmt = $pdo->prepare('INSERT INTO employee_profiles
        (full_name,email,location,industry,experience_years,expected_salary_lpa,job_title,skills,profile_image,bio,profile_status)
        VALUES (?,?,?,?,?,?,?,?,?,?, "active")');
    foreach ($demo as $d) {
        $stmt->execute([$d[0],$d[1],$d[2],$d[3],$d[4],$d[5],$d[6],$d[7],$d[8],
            'Demo candidate profile for testing the employer portal. Replace this information with real candidate data.']);
    }
}

function ensure_demo_employer(): void {
    $pdo = db();
    $stmt = $pdo->prepare('SELECT id FROM employer_profiles WHERE username = ? LIMIT 1');
    $stmt->execute(['student']);
    $id = $stmt->fetchColumn();
    if ($id) {
        return;
    }
    $stmt = $pdo->prepare('INSERT INTO employer_profiles
        (username,password_hash,company_name,name,email,location,nationality,industry,designation)
        VALUES (?,?,?,?,?,?,?,?,?)');
    $stmt->execute([
        'student', password_hash('student', PASSWORD_DEFAULT), 'Your Company',
        'Employer Demo', 'employer.demo@example.com', 'Rajkot, Gujarat', 'Indian',
        'Software & IT', 'Hiring Manager'
    ]);
}


function ensure_demo_employee(): void {
    $pdo = db();
    $stmt = $pdo->prepare('SELECT id FROM employee_profiles WHERE username = ? LIMIT 1');
    $stmt->execute(['employee']);
    if ($stmt->fetchColumn()) return;
    $stmt = $pdo->prepare('INSERT INTO employee_profiles
        (full_name,username,password_hash,email,location,industry,experience_years,expected_salary_lpa,job_title,skills,education,bio,profile_status)
        VALUES (?,?,?,?,?,?,?,?,?,?,?,?, "active")');
    $stmt->execute([
        'Employee Demo', 'employee', password_hash('employee', PASSWORD_DEFAULT),
        'employee.demo@example.com', 'Rajkot, Gujarat', 'Software & IT', 2.0, 5.0,
        'Junior Web Developer', 'PHP, MySQL, HTML, CSS, JavaScript', 'BCA',
        'Demo employee account. Update this profile with your own information.'
    ]);
}

function current_employee_id(): int { return (int)($_SESSION['employee_id'] ?? 0); }
function require_employee_login(): void { if (!current_employee_id()) redirect('../employee-login.php'); }
