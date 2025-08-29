<?php
session_start();
include('connection.php');

$table = $_POST['table'] ?? '';
$id = $_POST['id'] ?? '';

if (!$table || !$id) {
    echo json_encode(['success' => false, 'message' => 'Invalid request.']);
    exit;
}

try {
    $conn->beginTransaction();

    if ($table === 'products') {
        // Delete related suppliers first
        $stmt = $conn->prepare("DELETE FROM productsuppliers WHERE product = :id");
        $stmt->execute(['id' => $id]);
    }

    $stmt = $conn->prepare("DELETE FROM `$table` WHERE id = :id");
    $stmt->execute(['id' => $id]);

    $conn->commit();
    echo json_encode(['success' => true]);
} catch (PDOException $e) {
    $conn->rollBack();
    echo json_encode(['success' => false, 'message' => $e->getMessage()]);
}
?>
