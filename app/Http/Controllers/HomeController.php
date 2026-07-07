<?php

namespace App\Http\Controllers;

class HomeController extends Controller
{
public function index()
{
    return view('user.home');
}

public function menu()
{
    return view('user.menu');
}

public function keranjang()
{
    return view('user.keranjang');
}

public function pesanan()
{
    return view('user.pesanan');
}
}