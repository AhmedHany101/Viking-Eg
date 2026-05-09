<?php

namespace App\Providers;

use App\Models\After_sales_order;
use App\Models\Confeg_order;
use App\Models\Confeg_pdf;
use App\Models\contact_message;
use App\Models\Immediately_orders;
use App\Models\Inquiry_data;
use App\Models\v_room_order;
use Illuminate\Support\ServiceProvider;
use Illuminate\Pagination\Paginator;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\View;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        $today_mails = contact_message::whereDate('created_at', Carbon::today())->paginate(5);
        $unseen_immed_order = Immediately_orders::where('seen', 0)->get();
        $unseen_confeg_order = Confeg_pdf::where('seen', 0)->get();
        $unseen_v_room_order = v_room_order::where('seen', 0)->get();
        $unseen_service_order = After_sales_order::where('seen', 0)->get();
        $unseen_inquiry_order = Inquiry_data::where('seen', 0)->get();
        $unseen_confegration_orders_order = Confeg_order::where('seen', 0)->get();

        $sortedData = collect([$unseen_immed_order, $unseen_confeg_order, $unseen_v_room_order, $unseen_service_order, $unseen_inquiry_order,$unseen_confegration_orders_order])
            ->flatten()
            ->sortByDesc('created_at') ->take(4);
            $sortedData2 = collect([$unseen_immed_order, $unseen_confeg_order, $unseen_v_room_order, $unseen_service_order, $unseen_inquiry_order,$unseen_confegration_orders_order])
            ->flatten()
            ->sortBy('created_at');
        //============
    
            $role = env('admin');
            
            // Share the role variable with the view
            View::share('role', $role);
  
        // Share the shipping orders with the view
        View::share('today_mails', $today_mails);
        View::share('unseen_immed_order', $unseen_immed_order);
        View::share('unseen_confeg_order', $unseen_confeg_order);
        View::share('unseen_v_room_order', $unseen_v_room_order);
        View::share('unseen_service_order', $unseen_service_order);
        View::share('unseen_inquiry_order', $unseen_inquiry_order);
        View::share('sortedData', $sortedData);
        View::share('sortedData2', $sortedData2);
        View::share('unseen_confegration_orders_order', $unseen_confegration_orders_order);
        Paginator::useBootstrap();
    }
}
