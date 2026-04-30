<?php

namespace App\Http\Middleware;

use App\Facades\Grade;
use Inertia\Middleware;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class HandleInertiaRequests extends Middleware
{
    /**
     * The root template that's loaded on the first page visit.
     *
     * @see https://inertiajs.com/server-side-setup#root-template
     *
     * @var string
     */
    protected $rootView = 'app';

    /**
     * Determines the current asset version.
     *
     * @see https://inertiajs.com/asset-versioning
     */
    public function version(Request $request): ?string
    {
        return parent::version($request);
    }

    /**
     * Define the props that are shared by default.
     *
     * @see https://inertiajs.com/shared-data
     *
     * @return array<string, mixed>
     */
    public function share(Request $request): array
    {
        return [
            ...parent::share($request),
            'auth' => [
                'user' => Auth::user() ? [
                    'id' => Auth::user()->id,
                    'name' => Auth::user()->name,
                    'email' => Auth::user()->email,
                    'school_id' => Auth::user()->school_id,
                    'school_logo_image' => Auth::user()->school ? Auth::user()->school->logo_image : null,
                ] : null,
            ],
            'Grades' => Grade::getAllBySchool(Auth::user()->school_id ?? 1),
            'flash' => [
                'banner' => fn() => $request->session()->get('flash.banner'),
                'bannerStyle' => fn() => $request->session()->get('flash.bannerStyle'),

                // يمكنك إضافة أنواع أخرى إذا أردت
                'success' => fn () => $request->session()->get('success'),
            'error' => fn () => $request->session()->get('error'),
        ],
        
            //
        ];
    }
}
