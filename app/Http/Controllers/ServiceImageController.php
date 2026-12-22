<?php

namespace App\Http\Controllers;

use App\Models\Service;
use Illuminate\Support\Facades\Storage;

class ServiceImageController extends Controller
{
    public function show(Service $service)
    {
        abort_unless($service->is_active, 404);

        abort_unless(
            $service->image &&
            Storage::disk('local')->exists($service->image),
            404
        );

        return Storage::disk('local')->response(
            $service->image,
            null,
            [
                'X-Content-Type-Options' => 'nosniff',
                'Cache-Control' => 'public, max-age=300',
            ]
        );
    }
}