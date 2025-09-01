<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class AdminController extends Controller
{
    public function admin(){
        return view('admin.admin');
    }

    public function users(){
         return view('admin.users.index');
    }

    public function categories(){
         return view('admin.categories.index');
    }

    public function products(){
            return view('admin.products.index');
    }
 }
