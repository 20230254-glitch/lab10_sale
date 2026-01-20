<?php
require_once '../app/core/Controller.php';
require_once '../app/models/OrderRepository.php';

class OrdersController extends Controller {
    private OrderRepository $repo;

    public function __construct() {
        $this->repo = new OrderRepository();
    }

    public function index() {
        $orders = $this->repo->all();
        $this->render('orders/index', compact('orders'));
    }

    public function create() {
        $customers = $this->repo->getCustomers();
        $products = $this->repo->getProducts();
        $this->render('orders/create', compact('customers', 'products'));
    }

    public function store() {
        $customerId = (int)$_POST['customer_id'];
        $items = $_POST['items'] ?? [];

        $orderId = $this->repo->create($customerId, $items);

        if (!$orderId) {
            die("Order failed (stock not enough)");
        }

        $this->redirect("index.php?c=orders&a=show&id=$orderId");
    }

    public function show() {
        $id = (int)$_GET['id'];
        $order = $this->repo->find($id);
        $items = $this->repo->items($id);
        $this->render('orders/show', compact('order', 'items'));
    }
}
