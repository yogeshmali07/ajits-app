<?php

namespace App\Controllers;

class SalesPerson extends BaseController
{
    public function dashboard()
    {
        if (session()->get('role') !== 'sales') {
            return redirect()->to('/login');
        }

        return view('dashboard_sales');
    }
}
