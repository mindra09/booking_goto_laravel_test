<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class UserController extends Controller
{
    public function index()
    {
        return view('user.index');
    }


    public function create()
    {
        $nationality = DB::table('nationality')->get();
        return view('user.create', compact('nationality'));
    }

    public function detail()
    {
        $nationality = DB::table('nationality')->get();
        return view('user.detail', compact('nationality'));
    }
}
