<?php

namespace App\Http\Middleware;

use App\Models\Workspace;
use Closure;
use Illuminate\Http\Request;

class CheckPlanLimits
{
    /**
     * Handle an incoming request.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \Closure  $next
     * @return mixed
     */
    public function handle(Request $request, Closure $next)
    {
        $workspace = Workspace::current();

        if ($workspace && $workspace->plan) {
            $plan = $workspace->plan;

            if ($plan->max_tools !== null && $workspace->tools()->count() > $plan->max_tools) {
                abort(403, 'Tool limit reached for your current plan.');
            }

            if ($plan->max_categories !== null && $workspace->categories()->count() > $plan->max_categories) {
                abort(403, 'Category limit reached for your current plan.');
            }

            if ($plan->max_members !== null && $workspace->users()->count() > $plan->max_members) {
                abort(403, 'Member limit reached for your current plan.');
            }
        }

        return $next($request);
    }
}

