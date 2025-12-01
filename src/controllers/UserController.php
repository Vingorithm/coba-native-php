<?php

require_once __DIR__ . '/../models/User.php';
require_once __DIR__ . '/../helpers/response.php';

// ini contoh controller, yang atas buat importnya, kalo yang bawah mirip laravel
class UserController {

    public function index() {
        $user = new User();
        response_json($user->getAll());
    }

    public function store() {
        $data = json_decode(file_get_contents("php://input"), true);

        $user = new User();
        $result = $user->create($data['name'], $data['email']);

        // ini fungsi response_json dari helper yaa
        response_json([
            "success" => $result,
            "message" => $result ? "User created" : "Failed to create user"
        ]);
    }

    public function pageIndex() {
        $user = new User();
        $users = $user->getAll();

        view('users/index', ['users' => $users]);
    }
}
