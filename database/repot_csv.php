<?php
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);
session_start();
if (!isset($_SESSION['user'])) {
    header('location: ../login.php');
    exit;
}

$host = "localhost";
$dbname = "inventory"; // your actual DB
$username = "root";
$password = "";

try {
    $conn = new PDO("mysql:host=$host;dbname=$dbname", $username, $password);
    $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    die("DB Connection failed: " . $e->getMessage());
}

if (!isset($_GET['report'])) die("No report selected.");
$report = $_GET['report'];

switch ($report) {
    case "product":
        $sql = "SELECT id, name, quantity, price FROM products";
        break;
    case "supplier":
        $sql = "SELECT id, name, contact FROM suppliers";
        break;
    case "delivery":
        $sql = "SELECT id, product_id, quantity, delivery_date FROM deliveries";
        break;
    case "purchase_orders":
        $sql = "SELECT id, supplier_id, order_date, status FROM purchase_orders";
        break;
    default:
        die("Invalid report type.");
}

$stmt = $conn->prepare($sql);
$stmt->execute();
$rows = $stmt->fetchAll(PDO::FETCH_ASSOC);

if (!$rows) die("No data found for $report.");

header('Content-Type: text/csv; charset=utf-8');
header('Content-Disposition: attachment; filename="' . $report . '.csv"');

$output = fopen('php://output', 'w');
fputcsv($output, array_keys($rows[0]));
foreach ($rows as $row) fputcsv($output, $row);
fclose($output);
exit;
?>

