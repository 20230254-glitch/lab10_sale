<?php
require_once '../app/core/Controller.php';
require_once '../app/models/ProductRepository.php';

class ProductsController extends Controller {
    private ProductRepository $repo;

    public function __construct() {
        $this->repo = new ProductRepository();
    }

    public function index() {
        $search = $_GET['search'] ?? '';
        $products = $this->repo->all($search);
        $this->render('products/index', compact('products', 'search'));
    }

    public function create() {
        $this->render('products/create');
    }

    public function store() {
        $name = trim($_POST['name']);
        $price = (float)$_POST['price'];

        if ($price < 0) die("Invalid price");

        $this->repo->create([
            $name,
            $_POST['sku'],
            $price,
            (int)$_POST['stock']
        ]);

        $this->redirect('index.php?c=products');
    }

    public function edit() {
        $id = (int)$_GET['id'];
        $product = $this->repo->find($id);
        $this->render('products/edit', compact('product'));
    }

    public function update() {
        $id = (int)$_POST['id'];
        $this->repo->update($id, [
            $_POST['name'],
            $_POST['sku'],
            (float)$_POST['price'],
            (int)$_POST['stock']
        ]);
        $this->redirect('index.php?c=products');
    }

    public function delete() {
        $this->repo->delete((int)$_POST['id']);
        $this->redirect('index.php?c=products');
    }
}
