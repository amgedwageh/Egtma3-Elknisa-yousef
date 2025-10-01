<?php

namespace App\Http\Controllers;
use Illuminate\Support\Facades\Http;


use Illuminate\Http\Request;

class PointAssignmentController extends Controller
{
    public function create()
    {
        //users
        $response = Http::get("http://antalee-app.runasp.net/api/User?pageIndex=1&pageSize=1000&orderBy=Id&orderDirection=asc");
        $users = $response->successful() ? $response->json() : [];
        //pointTypes
        $response1 = Http::get("http://antalee-app.runasp.net/api/Attendance/GePointTypes");
        $pointTypes = $response1->successful() ? $response1->json() : [];

        //
        return view('points.assign', compact('users', 'pointTypes'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'user_id' => 'required',
            'point_type_id' => 'required',
            'points' => 'required|integer|min:1',
        ]);
        $user_id = $request->user_id;
        $point_type_id = $request->point_type_id;
        $points = $request->points;

        $payload = [
            "currentUserId" => $user_id,   // or Auth::id() if it's the logged-in user
            "userId" => $user_id,
            "pointTypeId" => (int) $point_type_id,
            "points" => (int) $points
        ];

        $response = Http::withHeaders([
            'accept' => '*/*',
            'Content-Type' => 'application/json'
        ])->post('http://antalee-app.runasp.net/api/Attendance/AddUserPoint', $payload);

        // Check if the request was successful
        if ($response->successful()) {
            return back()->with('success', 'تم إرسال النقاط بنجاح إلى النظام الخارجي.');
        } else {
            return back()->with('error', 'فشل إرسال النقاط. ' . $response->body());
        }
    }
}
