<?php
session_start();

// Set content type to JSON
header('Content-Type: application/json');

// Initialize response array
$response = [
    'success' => true,
    'count' => 0,
    'message' => ''
];

try {
    // Check if cart exists in session
    if (isset($_SESSION['cart']) && is_array($_SESSION['cart'])) {
        $total_items = 0;
        // Calculate total quantity of items in cart
        foreach ($_SESSION['cart'] as $item) {
            $total_items += isset($item['qty']) ? (int)$item['qty'] : 1;
        }
        $response['count'] = $total_items;
    } else {
        $response['count'] = 0;
    }
} catch (Exception $e) {
    $response['success'] = false;
    $response['message'] = 'Error counting cart items: ' . $e->getMessage();
}

// Return the response as JSON
echo json_encode($response);
?>
