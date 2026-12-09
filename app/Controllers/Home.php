<?php

namespace App\Controllers;

use Config\Portfolio;

class Home extends BaseController
{
    public function index(): string
    {
        return view('portfolio', ['p' => config(Portfolio::class)]);
    }
}
