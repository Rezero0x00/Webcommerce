<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Category; 
use App\Models\Product;  
use App\Models\User;  

class AdminController extends Controller
{
    public function admin(){

      $stats = [
            [
                'name' => 'Category',
                'total' => Category::count(),
            ],
            [
                'name' => 'User',
                'total' => User::count(),
            ],
            [
                'name' => 'Product',
                'total' => Product::count(),
            ]
        ];
    
        return view('admin.admin',  [
          'stats' => $stats
        ]);
    }
 }
