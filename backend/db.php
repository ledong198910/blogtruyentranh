// config for PDO MySQL connection
$DB_HOST = 'localhost';
$DB_NAME = 'blogtruyen';
$DB_USER = 'root';
$DB_PASS = '';


ttry {
$pdo = new PDO("mysql:host=$DB_HOST;dbname=$DB_NAME;charset=utf8mb4", $DB_USER, $DB_PASS);
$pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (Exception $e) {
die('Database error: ' . $e->getMessage());
}