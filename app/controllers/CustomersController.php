<?php
require_once '../app/core/Controller.php';
require_once '../app/models/CustomerRepository.php';

class CustomersController extends Controller {
    private CustomerRepository $repo;

    public function __construct() {
        $this->repo = new CustomerRepository();
    }

    public function index() {
        $customers = $this->repo->all();
        $this->render('customers/index', compact('customers'));
    }

    public function create() {
        $this->render('customers/create');
    }

    public function store() {
        $email = $_POST['email'];

        if ($email && !filter_var($email, FILTER_VALIDATE_EMAIL)) {
            die("Invalid email");
        }

        $this->repo->create([
            trim($_POST['full_name']),
            $email,
            $_POST['phone']
        ]);

        $this->redirect('index.php?c=customers');
    }

    public function edit() {
        $id = (int)$_GET['id'];
        $customer = $this->repo->find($id);
        $this->render('customers/edit', compact('customer'));
    }

    public function update() {
        $id = (int)$_POST['id'];
        $this->repo->update($id, [
            $_POST['full_name'],
            $_POST['email'],
            $_POST['phone']
        ]);
        $this->redirect('index.php?c=customers');
    }
}
