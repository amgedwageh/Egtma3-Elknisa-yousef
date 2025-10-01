<?php

namespace App\Http\Controllers;
use Illuminate\Support\Facades\Http;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class userPointsController extends Controller
{



    public function index()
    {
       $userId = session('userId');
        //
         if (!$userId) {
            return redirect()->route('showlogin')->with('error', 'المستخدم غير مسجل دخول');
        }

        // نعمل call للـ API
        $response = Http::get("http://antalee-app.runasp.net/api/Attendance/GetUserPoints/{$userId}");

        if ($response->successful()) {
            $user = $response->json();

            return view('userPoints.index', compact('user'));
        }

        return back()->with('error', 'تعذر جلب بيانات المستخدم');
    }









    // public function create()
    // {
    //     return view('pointsType.create');
    // }

    // public function store(Request $request)
    // {
    //     $request->validate([
    //         'nameAr' => 'required|string|max:255',
    //         'nameEn' => 'required|string|max:255',
    //     ]);


    //     $response = Http::post("http://antalee-app.runasp.net/api/Attendance/AddPointType", [
    //         "nameAr" => $request->nameAr,
    //         "nameEn" => $request->nameEn,
    //     ]);

    //     if ($response->successful()) {
    //         return redirect()->route('pointsType.index')->with('success', 'تمت إضافة النقطة بنجاح');
    //     }

    //     return back()->with('error', 'فشل في إضافة النقطة');
    // }

}
