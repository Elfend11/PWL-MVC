<?php

require_once BASE_PATH . '/app/Core/Controller.php';

class HomeController extends Controller
{
    public function index()
    {
        // Echo
        $data = [
            'title' => 'Home',
            'message' => 'Selamat datang di MINI MVC',
        ];

        $this->view('home/index', $data);
    }

    public function about()
    {
        $data = [
            'title' => 'Home',
            'message' => 'Selamat datang di MINI MVC',
        ];

        $this->view('home/index', $data);


    }
}