<?php
declare(strict_types=1);

namespace App\Controllers;

use Utils\Controller;


class HomeController extends Controller
{
    public function index()
    {
        // return $this->view('home', ['title' => 'Inicio']);
        return $this->redirect('/admin/general');
    }
}