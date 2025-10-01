<?php

namespace App\Http\Controllers;
use Illuminate\Support\Facades\Http;
use Illuminate\Http\Request;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Collection;


class MyController extends Controller
{

    public function index(Request $request)
    {
        $pageIndex = $request->get('page', 1); // default to page 1
        $pageSize = 100; // or whatever you want

        $response = Http::get('http://antalee-app.runasp.net/api/User', [
            'pageIndex' => $pageIndex,
            'pageSize' => $pageSize,
            'orderBy' => 'Id',
            'orderDirection' => 'asc',
        ]);
        // Check if the response was successful
        if ($response->successful()) {
            $apiData = $response->json();
            //
            $items = $apiData['values'] ?? [];
            $total = $apiData['count'] ?? 0;
            //
            $data = new LengthAwarePaginator(
            collect($items),   // البيانات
            $total,            // إجمالي عدد السجلات
            $pageSize,         // عدد العناصر في الصفحة
            $pageIndex,        // الصفحة الحالية
            ['path' => request()->url() ,  'query' => request()->query()] // الرابط الأساسي للصفحات
        );

        return view('index', compact('data'));

        } else {
            return view('index', [
                'data' => null,
                'error' => 'Failed to fetch data from API.',
                'page' => $pageIndex
            ]);
        }
    }
    public function not_found()
    {
            return view('pages.not_found');
    }


}
