
<?php

class AdminController
{
    public function index()
    {
        $view = __DIR__ . "/../views/admin/admin.php";

        include __DIR__ . "/../views/main.php";
    }
}
