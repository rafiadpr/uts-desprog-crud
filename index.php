<?php
// index.php
require_once __DIR__ . '/models/CustomerModel.php';
require_once __DIR__ . '/models/FieldModel.php';
require_once __DIR__ . '/models/OrderModel.php';
require_once __DIR__ . '/models/OrderDetailModel.php';
require_once __DIR__ . '/config/database.php';

$db = new Database();
$conn = $db->connect();

// simple router: ?route=customer/list etc.
$route = $_GET['route'] ?? 'dashboard';
$action = $_GET['action'] ?? null;

function view($file, $data = [])
{
    extract($data);
    include __DIR__ . '/views/header.php';
    include __DIR__ . '/views/' . $file;
    include __DIR__ . '/views/footer.php';
}

$customerModel = new CustomerModel();
$fieldModel = new FieldModel();
$orderModel = new OrderModel($conn);
$orderDetailModel = new OrderDetailModel($conn);

switch ($route) {
    case 'customer':
        if ($action == 'create' && $_SERVER['REQUEST_METHOD'] === 'POST') {
            $customerModel->create($_POST);
            header('Location: index.php?route=customer&msg=created');
            exit;
        }
        if ($action == 'edit') {
            $id = $_GET['id'] ?? null;
            if ($_SERVER['REQUEST_METHOD'] === 'POST' && $id) {
                $customerModel->update($id, $_POST);
                header('Location: index.php?route=customer&msg=updated');
                exit;
            }
            $data = $customerModel->getById($id);
            view('customer_form.php', ['customer' => $data]);
            break;
        }
        if ($action == 'delete') {
            $id = $_GET['id'] ?? null;
            if ($id)
                $customerModel->delete($id);
            header('Location: index.php?route=customer');
            exit;
        }
        $list = $customerModel->getAll();
        view('customer_list.php', ['customers' => $list]);
        break;

    case 'field':
        if ($action == 'create' && $_SERVER['REQUEST_METHOD'] === 'POST') {
            $fieldModel->create($_POST);
            header('Location: index.php?route=field');
            exit;
        }
        if ($action == 'edit') {
            $id = $_GET['id'] ?? null;
            if ($_SERVER['REQUEST_METHOD'] === 'POST' && $id) {
                $fieldModel->update($id, $_POST);
                header('Location: index.php?route=field');
                exit;
            }
            $data = $fieldModel->getById($id);
            view('field_form.php', ['field' => $data]);
            break;
        }
        if ($action == 'delete') {
            $id = $_GET['id'] ?? null;
            if ($id)
                $fieldModel->delete($id);
            header('Location: index.php?route=field');
            exit;
        }
        $list = $fieldModel->getAll();
        view('field_list.php', ['fields' => $list]);
        break;

    case 'order':
        if ($action == 'create' && $_SERVER['REQUEST_METHOD'] === 'POST') {
            $details = [];
            if (!empty($_POST['details_json'])) {
                $details = json_decode($_POST['details_json'], true);
            }
            $data = [
                'customer_id' => $_POST['customer_id'],
                'field_id' => $_POST['field_id'],
                'order_date' => $_POST['order_date'] ?? date('Y-m-d'),
                'status' => $_POST['status'] ?? 'pending',
                'details' => $details
            ];
            $orderModel->create($data);
            header('Location: index.php?route=order');
            exit;
        }

        if ($action == 'create_form') {
            $order = [
                'id' => null,
                'customer_id' => '',
                'field_id' => '',
                'order_date' => date('Y-m-d'),
                'status' => 'pending',
                'details' => []
            ];
            view('order_form.php', ['order' => $order]);
            break;
        }

        if ($action == 'status') {
            $id = $_GET['id'] ?? null;
            $status = $_POST['status'] ?? ($_GET['status'] ?? null);
            if ($id && $status) {
                $orderModel->updateStatus($id, $status);
            }
            header('Location: index.php?route=order');
            exit;
        }

        if ($action == 'delete') {
            $id = $_GET['id'] ?? null;
            if ($id)
                $orderModel->delete($id);
            header('Location: index.php?route=order');
            exit;
        }

        if ($action == 'view') {
            $id = $_GET['id'] ?? null;
            $order = $orderModel->getById($id);
            view('order_form.php', ['order' => $order]);
            break;
        }

        $list = $orderModel->getAll();
        view('order_list.php', ['orders' => $list]);
        break;

    default:
        view('dashboard.php', [
            'totalCustomers' => count($customerModel->getAll()),
            'totalFields' => count($fieldModel->getAll()),
            'totalOrders' => count($orderModel->getAll()),
            'totalEarnings' => $orderModel->getTotalPendapatan()
        ]);
        break;
}
