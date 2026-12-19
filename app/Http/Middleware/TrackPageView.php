<?php

namespace App\Http\Middleware;

use App\Models\PageView;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class TrackPageView
{
    /**
     * Record a successful public page view.
     *
     * Only a salted hash of IP + user agent is stored, never the raw IP,
     * so unique visitors can be counted without keeping personal data.
     */
    public function handle(Request $request, Closure $next): Response
    {
        $response = $next($request);

        if ($request->isMethod('GET') && $response->getStatusCode() === 200) {
            PageView::create([
                'path' => $request->routeIs('portfolio.show')
                    ? '/portfolio/{item}'
                    : '/'.ltrim($request->path(), '/'),
                'visitor_hash' => hash('sha256', $request->ip().'|'.$request->userAgent().'|'.config('app.key')),
                'viewed_on' => now()->toDateString(),
            ]);
        }

        return $response;
    }
}
