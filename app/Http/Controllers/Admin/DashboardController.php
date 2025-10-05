<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function getAllInfo()
    {
        $products = DB::table("products");

        // $picnic = $products->where('category_id', 2)->count() ;
        // $cottages = $products->where('category_id', 1)->count() ;
        // $sanatorium = $products->where('category_id', 3)->count();

        // return $picnic ;

        $data['products'] = $products->count();

        $data['categories'] = [
            'cottages' => $products->where('category_id', 1)->count(),
            'picnic' => DB::table("products")->where('category_id', 2)->count(),
            'sanatorium' => DB::table("products")->where('category_id', 3)->count(),
        ];
        $data['orders'] = DB::table('orders')->count();
        $data['users'] = DB::table('users')->count();

        return $this->checkData($data);
    }

    public function getMonthlyInfo(Request $request)
    {
        $products = DB::table("products");
        $currentYear = now()->year;
        $currentMonth = now()->month;
        $requestedMonth = $request->month;

        // Barcha ma'lumotlarni har bir oy uchun olish
        $allMonthlyData = [];

        for ($monthNumber = $currentMonth; $monthNumber > $currentMonth - $requestedMonth && $monthNumber > 0; $monthNumber--) {
            $yearAndMonth = sprintf("%d.%02d", $currentYear, $monthNumber);

            // Oy nomi bilan so'rov tayyorlash
            $monthlyData = [
                'products' => DB::table("products")->whereYear('created_at', '=', $currentYear)->whereMonth('created_at', '=', $monthNumber)->count(),
                'categories' => [
                    'cottages' => DB::table("products")->whereYear('created_at', '=', $currentYear)->whereMonth('created_at', '=', $monthNumber)->where('category_id', 1)->count(),
                    'picnic' => DB::table("products")->whereYear('created_at', '=', $currentYear)->whereMonth('created_at', '=', $monthNumber)->where('category_id', 2)->count(),
                    'sanatorium' => DB::table("products")->whereYear('created_at', '=', $currentYear)->whereMonth('created_at', '=', $monthNumber)->where('category_id', 3)->count(),
                ],
                'orders' => DB::table('orders')->whereYear('created_at', '=', $currentYear)->whereMonth('created_at', '=', $monthNumber)->count(),
                'users' => DB::table('users')->whereYear('created_at', '=', $currentYear)->whereMonth('created_at', '=', $monthNumber)->count(),
            ];

            // Javobni qaytarish uchun oylar bo'yicha yangi massiv qo'shish
            $allMonthlyData[$yearAndMonth] = $monthlyData;
        }

        // Javobni qaytarish
        return response()->json($allMonthlyData);
    }

    public function getIntervalInfo(Request $request)
    {
        $products = DB::table("products");
        $startDate = $request->start_date;
        $endDate = $request->end_date;

        // Barcha ma'lumotlarni har bir oy uchun olish
        $allMonthlyData = [];

        // Kirtilgan oraliqdagi har bir oy uchun ma'lumotlarni olish
        while ($startDate <= $endDate) {
            $yearAndMonth = date('Y-m', strtotime($startDate));

            // Oy nomi bilan so'rov tayyorlash
            $monthlyData = [
                'products' => DB::table("products")->whereYear('created_at', '=', date('Y', strtotime($startDate)))->whereMonth('created_at', '=', date('m', strtotime($startDate)))->count(),
                'categories' => [
                    'cottages' => DB::table("products")->whereYear('created_at', '=', date('Y', strtotime($startDate)))->whereMonth('created_at', '=', date('m', strtotime($startDate)))->where('category_id', 1)->count(),
                    'picnic' => DB::table("products")->whereYear('created_at', '=', date('Y', strtotime($startDate)))->whereMonth('created_at', '=', date('m', strtotime($startDate)))->where('category_id', 2)->count(),
                    'sanatorium' => DB::table("products")->whereYear('created_at', '=', date('Y', strtotime($startDate)))->whereMonth('created_at', '=', date('m', strtotime($startDate)))->where('category_id', 3)->count(),
                ],
                'orders' => DB::table('orders')->whereYear('created_at', '=', date('Y', strtotime($startDate)))->whereMonth('created_at', '=', date('m', strtotime($startDate)))->count(),
                'users' => DB::table('users')->whereYear('created_at', '=', date('Y', strtotime($startDate)))->whereMonth('created_at', '=', date('m', strtotime($startDate)))->count(),
            ];

            // Javobni qaytarish uchun oylar bo'yicha yangi massiv qo'shish
            $allMonthlyData[$yearAndMonth] = $monthlyData;

            // Keyingi oyga o'tish
            $startDate = date('Y-m-d', strtotime($startDate . ' +1 month'));
        }

        // Javobni qaytarish
        return response()->json($allMonthlyData);
    }
}
