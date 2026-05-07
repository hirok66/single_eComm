<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class AdminController extends Controller
{

       public function profile(Request $request)
    {
        // Returns user info because they passed auth:sanctum & admin middleware
        return response()->json([
            'success' => true,
            'user' => $request->user()
        ], 200);
    }
}
