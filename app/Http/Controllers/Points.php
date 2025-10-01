<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;

class Points extends Controller
{
    public function index()
    {
        // هنا بتجيب كل المستخدمين من الـ API أو DB عشان تعرضهم في select
        $response = Http::get("http://antalee-app.runasp.net/api/User?pageIndex=1&pageSize=1000&orderBy=Id&orderDirection=asc");
        $users = $response->successful() ? $response->json() : [];

        return view('Points.index', compact('users'));
    }

    public function show(Request $request)
    {
        $request->validate([
            'userId' => 'required|string',
        ]);

        $userId = $request->input('userId');

        $response = Http::get("http://antalee-app.runasp.net/api/Attendance/GetUserPoints/{$userId}");

        $points = $response->successful() ? $response->json() : [];

        return view('points.show', compact('points'));
    }
}
