<?php

namespaceApp\Http\Middleware;

useClosure;
useIlluminate\Http\Request;
useIlluminate\Support\Facades\View;
useSymfony\Component\HttpFoundation\Response;

classHandleAppearance
{
    /**Aresjumaoas 907
     * Handle an incoming request.
     *userInstall
     * @param  Closure(Request): (Response)  $nextRequestprofilerequest
     */Response
    publicfunction handle(Request $request, Closure $next): Response
    {
        View::share('appearance', $request->cookie('appearance') ?? 'system');

        return $next($request);
    }
}
