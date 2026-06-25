<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ReportController extends Controller
{
    public function index(Request $request)
    {
        $sentiment = collect([
            'positive' => DB::table('reviews')
                ->whereBetween('rating', [4, 5])
                ->count(),
            'neutral' => DB::table('reviews')
                ->where('rating', 3)
                ->count(),
            'negative' => DB::table('reviews')
                ->whereBetween('rating', [1, 2])
                ->count(),
        ]);

        $couponStats = [
            'active' => DB::table('coupons')
                ->where(function ($query) {
                    $query->whereNull('expires_at')
                          ->orWhere('expires_at', '>', now());
                })
                ->count(),
            'expired' => DB::table('coupons')
                ->whereNotNull('expires_at')
                ->where('expires_at', '<=', now())
                ->count(),
            'total_usage' => DB::table('coupons')
                ->sum('used_count'),
        ];

        $topCoupons = DB::table('coupons')
            ->select('code', 'discount_type', 'discount_value', 'used_count', 'expires_at')
            ->orderByDesc('used_count')
            ->limit(8)
            ->get();

        $averageRating = DB::table('reviews')
            ->selectRaw('ROUND(AVG(rating), 2) as avg_rating')
            ->value('avg_rating');

        return view('admin.report', compact('sentiment', 'couponStats', 'topCoupons', 'averageRating'));
    }
}
