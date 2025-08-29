<?php
session_start();
require_once('table_columns.php');
require_once('connection.php');

// Validate session table
if (empty($_SESSION['table']) || !isset($table_columns_mapping[$_SESSION['table']])) {
    $_SESSION['response'] = ['success' => false, 'message' => 'Invalid table.'];
    header('location: ../' . ($_SESSION['redirect_to'] ?? 'index.php'));
    exit;
}

$table_name = $_SESSION['table'];
$columns    = $table_columns_mapping[$table_name];
$user       = $_SESSION['user'] ?? null;

// Build data array
$db_arr = [];
foreach ($columns as $column) {
    switch ($column) {
        case 'created_at':
        case 'updated_at':
            $db_arr[$column] = date('Y-m-d H:i:s');
            break;
        case 'created_by':
            $db_arr[$column] = $user['id'] ?? null;
            break;
        case 'password':
            $plain = $_POST[$column] ?? '';
            $db_arr[$column] = password_hash($plain, PASSWORD_DEFAULT);
            break;
        case 'img':
            $db_arr[$column] = null;
            if (!empty($_FILES['img']['tmp_name'])) {
                $ext   = strtolower(pathinfo($_FILES['img']['name'], PATHINFO_EXTENSION));
                $fname = 'product-' . time() . '.' . $ext;
                $dest  = "../uploads/products/" . $fname;
                if (getimagesize($_FILES['img']['tmp_name']) && move_uploaded_file($_FILES['img']['tmp_name'], $dest)) {
                    $db_arr[$column] = $fname;
                }
            }
            break;
        default:
            $db_arr[$column] = $_POST[$column] ?? '';
            break;
    }
}

// Check permissions for users
if ($table_name === 'users' && trim($db_arr['permissions']) === '') {
    $_SESSION['response'] = ['success' => false, 'message' => 'Please set permissions!'];
    header('location: ../' . ($_SESSION['redirect_to'] ?? 'users-add.php'));
    exit;
}

// Safe defaults for products
if ($table_name === 'products') {
    if ($db_arr['price'] === '') $db_arr['price'] = 0;
    if ($db_arr['stock'] === '') $db_arr['stock'] = 0;
}

// Insert into DB
$columns_sql  = '`' . implode('`, `', array_keys($db_arr)) . '`';
$placeholders = ':' . implode(', :', array_keys($db_arr));

try {
    $conn->beginTransaction();

    $stmt = $conn->prepare("INSERT INTO `$table_name` ($columns_sql) VALUES ($placeholders)");
    $stmt->execute($db_arr);
    $last_id = $conn->lastInsertId();

    // If product, insert suppliers
    if ($table_name === 'products' && !empty($_POST['suppliers'])) {
        $sup_stmt = $conn->prepare("
            INSERT INTO productsuppliers (supplier, product, updated_at, created_at)
            VALUES (:supplier, :product, :updated_at, :created_at)
        ");
        $now = date('Y-m-d H:i:s');
        foreach ($_POST['suppliers'] as $supId) {
            $sup_stmt->execute([
                'supplier'   => $supId,
                'product'    => $last_id,
                'updated_at' => $now,
                'created_at' => $now
            ]);
        }
    }

    $conn->commit();
    $_SESSION['response'] = ['success' => true, 'message' => ucfirst(rtrim($table_name, 's')) . ' successfully added!'];
} catch (PDOException $e) {
    $conn->rollBack();
    $_SESSION['response'] = ['success' => false, 'message' => 'Error: ' . $e->getMessage()];
}

header('location: ../' . $_SESSION['redirect_to']);
exit;
?>
