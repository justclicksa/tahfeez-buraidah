<?php

namespace App\Http\Middleware;

use App\Models\Visit;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Schema;

class TrackVisit
{
    /**
     * يحصي زيارة واحدة لكل جلسة يومياً (تقدير عدد الزوّار) على صفحات الموقع العامة.
     */
    public function handle(Request $request, Closure $next)
    {
        if ($request->isMethod('GET') && $request->hasSession() && Schema::hasTable('visits')) {
            $today = now()->toDateString();
            if ($request->session()->get('visit_day') !== $today) {
                $request->session()->put('visit_day', $today);
                $visit = Visit::firstOrCreate(['day' => $today]);
                $visit->increment('count');
            }
        }

        return $next($request);
    }
}
