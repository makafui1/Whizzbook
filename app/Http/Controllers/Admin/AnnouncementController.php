<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Announcement;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class AnnouncementController extends Controller
{
    public function index()
    {
        $announcements = Announcement::latest()->paginate(10);

        return view(
            'admin.announcements.index',
            compact('announcements')
        );
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => ['required', 'string', 'max:150'],
            'body' => ['required', 'string', 'max:2000'],
        ]);

        $announcement = new Announcement($validated);
        $announcement->created_by = $request->user()->id;
        $announcement->is_published = false;
        $announcement->save();

        Log::info('Announcement created', [
            'administrator_id' => $request->user()->id,
            'announcement_id' => $announcement->id,
        ]);

        return back()->with('success', 'Announcement created.');
    }

    public function toggle(
        Request $request,
        Announcement $announcement
    ) {
        $announcement->is_published = !$announcement->is_published;
        $announcement->save();

        Log::info('Announcement publication changed', [
            'administrator_id' => $request->user()->id,
            'announcement_id' => $announcement->id,
            'is_published' => $announcement->is_published,
        ]);

        return back()->with('success', 'Publication status updated.');
    }

    public function destroy(
        Request $request,
        Announcement $announcement
    ) {
        Log::info('Announcement deleted', [
            'administrator_id' => $request->user()->id,
            'announcement_id' => $announcement->id,
        ]);

        $announcement->delete();

        return back()->with('success', 'Announcement deleted.');
    }
}