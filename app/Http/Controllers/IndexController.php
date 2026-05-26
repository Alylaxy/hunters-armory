<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class IndexController extends Controller
{
    public function index()
    {
        try {
            DB::connection()->getPdo();
            echo "Database connection successful!";
        } catch (\PDOException $e) {
            echo "Database connection failed: " . $e->getMessage();
        }
        // $message = "Hello, welcome to the home page!";
        // return view('index', compact('message'));
    }
}
