<?php
class Controller {
    protected function render($view, $data = []) {
        extract($data);
        require "../app/views/layout/header.php";
        require "../app/views/$view.php";
        require "../app/views/layout/footer.php";
    }

    protected function redirect($url) {
        header("Location: $url");
        exit;
    }
}
