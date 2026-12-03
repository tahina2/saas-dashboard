<?php



namespace App\Http\Controllers;



use App\Models\Plan;

use App\Models\Subscription;

use Illuminate\Http\Request;



class DashboardController extends Controller

{

    public function index(Request $request)

    {

        $planId = $request->integer('plan_id');

        $days = $request->integer('days');



        $base = Subscription::query()

            ->when($planId > 0, fn ($q) => $q->where('subscriptions.plan_id', $planId))

            ->when($days > 0, fn ($q) => $q->where('subscriptions.started_at', '>=', now()->subDays($days)));



        $activeCount = (clone $base)->where('subscriptions.status', 'active')->count();

        $canceledCount = (clone $base)->where('subscriptions.status', 'canceled')->count();

        $total = $activeCount + $canceledCount;



        $churnRate = $total > 0 ? round($canceledCount / $total * 100, 1) : 0;



        $mrr = (clone $base)

            ->where('subscriptions.status', 'active')

            ->join('plans', 'plans.id', '=', 'subscriptions.plan_id')

            ->sum('plans.price_cents') / 100;



        $latest = (clone $base)

            ->with('customer', 'plan')

            ->latest('started_at')

            ->take(10)

            ->get();



        $monthly = (clone $base)

            ->selectRaw("DATE_FORMAT(started_at, '%Y-%m') as month, COUNT(*) as total")

            ->groupBy('month')

            ->orderBy('month')

            ->get();



        $chartLabels = $monthly->pluck('month');

        $chartData = $monthly->pluck('total');



        $plans = Plan::orderBy('name')->get();



        return view('dashboard', compact(

            'activeCount', 'churnRate', 'mrr', 'latest',

            'chartLabels', 'chartData', 'plans', 'planId', 'days'

        ));

    }

}