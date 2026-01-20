<?php
class Router {
    public function dispatch() {
        $controller = $_GET['c'] ?? 'products';
        $action = $_GET['a'] ?? 'index';

        $controllerName = ucfirst($controller) . 'Controller';
        $file = "../app/controllers/$controllerName.php";

        if (!file_exists($file)) {
            die("Controller not found");
        }

        require_once $file;
        $obj = new $controllerName();

        if (!method_exists($obj, $action)) {
            die("Action not found");
        }

        $obj->$action();
    }
}
