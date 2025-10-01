<?php

namespace App\Http\Controllers;
use Illuminate\Support\Facades\Http;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
    public function showform()//Done
    {
        return view('pages.signup');
    }
    public function register(Request $request)//DONE
    {
         $validated = $request->validate([
            'phoneNumber' => 'required|string',
            'password' => 'required|string',
            'fullName' => 'required|string',
            'email' => 'required|email',
            'address' => 'required|string',
            'gender' => 'required|string',
            'birthDate' => 'required|date',
            'role' => 'required|string',
        ]);
        $validated['birthDate'] = \Carbon\Carbon::parse($validated['birthDate'])->toIso8601String();
        $response = Http::post('http://antalee-app.runasp.net/api/User/register', $validated);

        if ($response->successful()) {
            return redirect()->back()->with('success', 'تم تسجيل المستخدم بنجاح.');
        }  else {
            $json = $response->json();

            if (isset($json['errors'])) {
                // خذ أول خطأ
                $firstError = collect($json['errors'])->flatten()->first();
                return redirect()->back()->with('error', $firstError);
            }

            $error = $json['title'] ?? 'فشل في التسجيل.';
            return redirect()->back()->with('error', $error);
        }
    }
    public function login(Request $request)//DONE
    {
        return view('pages.signin');
    }
    public function sublogin(Request $request)//DONE
    {
       $validated = $request->validate([
            'phoneNumber' => 'required|string',
            'password' => 'required|string'
        ]);

        $response = Http::post('http://antalee-app.runasp.net/api/User/login', $validated);

        if ($response->successful() && $response->json('isSuccess'))
        {
            $userData = $response->json();
             session([
                'token' => $userData['token'],
                'userId' => $userData['userId'],
                'userType' => $userData['userType'],
                'userName' => $userData['message'], // لو API بيرجع الاسم، خزنه
            ]);
            return redirect()->route('home')->with('success', 'تم تسجيل المستخدم بنجاح.');
        }
        else
        {
            $json = $response->json();

            if (isset($json['errors'])) {
                // خذ أول خطأ
                $firstError = collect($json['errors'])->flatten()->first();
                return redirect()->back()->with('error', $firstError);
            }

            $error = $json['title'] ?? 'فشل في التسجيل.';
            return redirect()->back()->with('error', $error);
        }
    }

    public function logout(Request $request)
    {
        // امسح كل بيانات السيشن
        $request->session()->flush();

        // رجّع المستخدم لصفحة تسجيل الدخول
        return redirect()->route('home')->with('success', 'تم تسجيل الخروج بنجاح.');
    }
    public function profile()
    {
        $userId = session('userId');
        //
         if (!$userId) {
            return redirect()->route('showlogin')->with('error', 'المستخدم غير مسجل دخول');
        }

        // نعمل call للـ API
        $response = Http::get("http://antalee-app.runasp.net/api/User/profile/{$userId}");

        if ($response->successful()) {
            $user = $response->json();

            return view('profile', compact('user'));
        }

        return back()->with('error', 'تعذر جلب بيانات المستخدم');

    }


}
