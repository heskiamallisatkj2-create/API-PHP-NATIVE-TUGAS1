<?php
namespace Src\Controllers;

class UserController {
    public function index() {
        echo json_encode([
            "success" => true,
            "data" => [
                ["id" => 1, "name" => "Admin", "email" => "admin@gmail.com"],
                ["id" => 2, "name" => "Novi", "email" => "novi@gmail.com"]
            ]
        ]);
    }

    public function show($id) {
        echo json_encode([
            "success" => true,
            "data" => ["id" => $id, "name" => "Admin", "email" => "admin@gmail.com"]
        ]);
    }
}