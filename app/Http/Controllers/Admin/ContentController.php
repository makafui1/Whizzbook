<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\SiteContent;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class ContentController extends Controller
{
    public function index()
    {
        $content = SiteContent::pluck('value', 'key');

        return view('admin.content.index', compact('content'));
    }

    public function update(Request $request)
    {
        $validated = $request->validate([
            'site_name' => ['required', 'string', 'max:80'],
            'hero_title' => ['required', 'string', 'max:150'],
            'hero_description' => ['required', 'string', 'max:500'],
            'about_title' => ['required', 'string', 'max:150'],
            'about_description' => ['required', 'string', 'max:2000'],
            'contact_email' => ['required', 'email', 'max:150'],
            'footer_text' => ['required', 'string', 'max:200'],
        ]);

        DB::transaction(function () use ($validated, $request) {
            foreach ($validated as $key => $value) {
                $content = SiteContent::firstOrNew(['key' => $key]);

                $content->value = $value;
                $content->updated_by = $request->user()->id;
                $content->save();
            }
        });

        Log::info('Website content updated', [
            'administrator_id' => $request->user()->id,
            'fields' => array_keys($validated),
        ]);

        return back()->with(
            'success',
            'Website content updated successfully.'
        );
    }
}