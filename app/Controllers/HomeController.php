<?php

namespace App\Controllers;

use App\Controllers\BaseController;

class HomeController extends BaseController
{
    public function landing()
    {
        $data = [
            'title' => 'Welcome to John\'s Gym - Premier Fitness Center',
            'showNavbar' => true,
            'showFooter' => true
        ];

        return view('landing', $data);
    }
}