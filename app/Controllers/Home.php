<?php

namespace App\Controllers;

class Home extends BaseController
{
    public function index(): string
    {

         $data = ['nama' => 'Fahrul', 'role' => 'Developer'];
    d($data);
        // dd($data); // Kalau mau langsung berhenti setelah dump

        return view('welcome_message');
    }
}
