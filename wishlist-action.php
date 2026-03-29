<?php
session_start();
header('Content-Type: application/json');

$action = $_POST['action'] ?? '';
$id = intval($_POST['id'] ?? 0);

if (!$id) {
    echo json_encode(['success' => false]);
    exit;
}

if (!isset($_SESSION['wishlist'])) {
    $_SESSION['wishlist'] = [];
}

switch ($action) {

    case 'add':

        if (!in_array($id, $_SESSION['wishlist'])) {

            $_SESSION['wishlist'][] = $id;

            echo json_encode([
                'success' => true,
                'added' => true,
                'count' => count($_SESSION['wishlist'])
            ]);

        } else {

            echo json_encode([
                'success' => true,
                'added' => false,
                'count' => count($_SESSION['wishlist'])
            ]);

        }

        break;


    case 'remove':

        if (($key = array_search($id, $_SESSION['wishlist'])) !== false) {
            unset($_SESSION['wishlist'][$key]);
            $_SESSION['wishlist'] = array_values($_SESSION['wishlist']);
        }

        echo json_encode([
            'success' => true,
            'count' => count($_SESSION['wishlist'])
        ]);

        break;


    default:

        echo json_encode([
            'success' => false
        ]);
}