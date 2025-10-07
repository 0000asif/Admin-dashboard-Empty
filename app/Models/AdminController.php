<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AdminController extends Model
{
    public function index()
    {
        return view('admin.index');
    }
}
