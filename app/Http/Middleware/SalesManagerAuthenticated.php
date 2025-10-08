<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class SalesManagerAuthenticated
{
    /**
     * Handle an incoming request.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \Closure(\Illuminate\Http\Request): (\Illuminate\Http\Response|\Illuminate\Http\RedirectResponse)  $next
     * @return \Illuminate\Http\Response|\Illuminate\Http\RedirectResponse
     */
    public function handle(Request $request, Closure $next)
    {
        if(Auth::check()){

            if ( Auth::user()->isTrainee() ) {
                return redirect(route('trainee.dashboard'));
            }

            if ( Auth::user()->isTrainer() ) {
                return redirect(route('trainer.dashboard'));
            }

            if ( Auth::user()->isAdmin() ) {
                return redirect(route('admin.dashboard'));
            }

            if ( Auth::user()->isStore() ) {
                return redirect(route('store.dashboard'));
            }

            if ( Auth::user()->isSalesManager() ) {
                return $next($request);
            }

            abort(404);  // for other user throw 404 error
        }
    }
}
