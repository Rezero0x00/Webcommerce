<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Category; 
use App\Models\Product;  

class AdminController extends Controller
{
    public function admin(){
        return view('admin.admin',  [
          'categories' => Category::all(),
          'products' => Product::all()
        ]);
    }

    public function users(){
    }

    public function categories(){
         return view('admin.categories.index');
    }

    public function products(){
            return view('admin.products.index');
    }
 }
