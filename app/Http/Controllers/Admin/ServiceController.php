<?php

namespace App\Http\Controllers\Admin;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Log;

use App\Http\Controllers\Controller;
use App\Models\Service;
use Illuminate\Http\Request;

class ServiceController extends Controller
{
    public function index()
    {
        $services = Service::latest()->paginate(10);

        return view('admin.services.index', compact('services'));
    }

    public function store(Request $request)
    {
        $validated = $this->validateService($request);

        Service::create($validated);

        return back()->with('success', 'Service created successfully.');
    }

    public function update(Request $request, Service $service)
    {
        $validated = $this->validateService($request);

        $service->update($validated);

        return back()->with('success', 'Service updated successfully.');
    }

    public function toggle(Service $service)
    {
        $service->is_active = !$service->is_active;
        $service->save();

        return back()->with('success', 'Service availability updated.');
    }

public function uploadImage(Request $request, Service $service)
{
    $request->validate([
        'image' => [
            'required',
            'file',
            'image',
            'mimes:jpg,jpeg,png,webp',
            'max:2048',
            'dimensions:max_width=4000,max_height=4000',
        ],
    ]);

    $path = $request->file('image')->store(
        'service-images',
        'local'
    );

    abort_unless($path, 500);

    $oldImage = $service->image;

    try {
        $service->image = $path;
        $service->save();
    } catch (\Throwable $exception) {
        Storage::disk('local')->delete($path);
        throw $exception;
    }

    if ($oldImage) {
        Storage::disk('local')->delete($oldImage);
    }

    Log::info('Service image updated', [
        'administrator_id' => $request->user()->id,
        'service_id' => $service->id,
    ]);

    return back()->with('success', 'Service image uploaded.');
}

    private function validateService(Request $request): array
    {
        return $request->validate([
            'name' => ['required', 'string', 'max:150'],
            'description' => ['required', 'string', 'max:2000'],
            'price' => ['required', 'numeric', 'min:0', 'max:1000000'],
            'duration' => ['required', 'integer', 'min:15', 'max:1440'],
        ]);
    }
}