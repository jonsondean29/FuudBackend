<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class CheckSessionManager
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
            // Define routes to exclude from session check
            $excludedRoutes = [
                'customer.login_page', 
                'customer.login_with_credentails',
                'customer.new_registration',
                'customer.register_data' ,
                'customer.registration_otp' ,
                'customer.verify_registration_otp' ,
                'sess.remove-session-messages' ,
                'reserv.reservstions_for_restslug',
                'reserv.fetch_reserve_details_with_slug',
                'reserv.booking_successfull_end_user' ,
                'reserv.book_enduser_guest' ,
                'reserv.fetch_rest_using_slug' ,
                'reserv.check_end_user_registration' ,
               // 'sess.remove-session-messages'
               'coupons.fetch_mapped_restaurants_coupons' ,
            ];
            
            $sCurrentRouteName = $this->getCurrentRouteName($request);
            // Check if the current route is in the excluded list
            if ( $sCurrentRouteName && in_array( $sCurrentRouteName, $excludedRoutes)) {
                return $next($request);
            }
            
              //! Check if customer is log in and authenticated
              if (!session('customer_id')) {
                //! Redirect user to login page or perform any other action
                return redirect()->route('customer.login_page')->with('error','Please Login');
            }
            
            return $next($request);
    }

    protected function getCurrentRouteName(Request $request): ?string
    {
        // Get the current route name from the request
        $route = app('router')->getRoutes()->match($request);
        return $route ? $route->getName() : null;
    }
}