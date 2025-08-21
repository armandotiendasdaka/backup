<?php

namespace App\Http\Controllers;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class UserController extends Controller
{
    public function query(Request $request)
    {
        return DB::table('users')
            ->where('id', '>=', 50)
            ->get();
    }
}
    