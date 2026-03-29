<?php
session_start();
header('Content-Type: application/json');

$action = $_POST['action'] ?? '';
$id = intval($_POST['id'] ?? 0);

if (!isset($_SESSION['cart'])) {
    $_SESSION['cart'] = [];
}

function cartCount()
{
    return array_sum($_SESSION['cart']);
}

switch ($action) {

    case "add":

        if ($id) {

            if (isset($_SESSION['cart'][$id])) {
                $_SESSION['cart'][$id]++;
            } else {
                $_SESSION['cart'][$id] = 1;
            }

        }

        echo json_encode([
            "success" => true,
            "count" => cartCount()
        ]);

        break;


    case 'remove':

        if ($id > 0 && isset($_SESSION['cart'][$id])) {
            unset($_SESSION['cart'][$id]);
        }

        echo json_encode([
            'success' => true,
            'count' => array_sum($_SESSION['cart'])
        ]);

        break;

    case 'update':

        $qty = intval($_POST['qty'] ?? 1);

        if ($id > 0) {

            if ($qty > 0) {
                $_SESSION['cart'][$id] = $qty;
            } else {
                unset($_SESSION['cart'][$id]);
            }

        }

        echo json_encode([
            'success' => true,
            'count' => array_sum($_SESSION['cart'])
        ]);

        break;

}