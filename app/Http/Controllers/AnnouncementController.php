<?php

namespace App\Http\Controllers;

use App\Models\Announcement;
use Illuminate\Http\Request;
use Barryvdh\DomPDF\Facade\Pdf;
class AnnouncementController extends Controller
{
    public function index(Request $request)
    {
        $query = Announcement::query();

        // Filter berdasarkan kategori
        if ($request->has('category') && $request->category != '') {
            $query->where('category', $request->category);
        }

        // Pencarian berdasarkan title
        if ($request->has('search') && $request->search != '') {
            $query->where('title', 'like', '%' . $request->search . '%');
        }

        $announcements = $query->latest()->get();

        return view('announcements.index', compact('announcements'));
    }

    public function create()
    {
        return view('announcements.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'content' => 'required|string',
            'category' => 'required|in:akademik,non-akademik',
        ]);

        Announcement::create($request->all());

        return redirect()->route('announcements.index')->with('success', 'Announcement created successfully!');
    }

    public function show(Announcement $announcement)
    {
        return view('announcements.show', compact('announcement'));
    }

    public function edit(Announcement $announcement)
    {
        return view('announcements.edit', compact('announcement'));
    }

    public function update(Request $request, Announcement $announcement)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'content' => 'required|string',
            'category' => 'required|in:akademik,non-akademik',
        ]);

        $announcement->update($request->all());

        return redirect()->route('announcements.index')->with('success', 'Announcement updated successfully!');
    }

    public function destroy(Announcement $announcement)
    {
        $announcement->delete();

        return redirect()->route('announcements.index')->with('success', 'Announcement deleted successfully!');
    }

         
    // Fitur Unik 2: Like Announcement
    public function like(Announcement $announcement)
    {
        $announcement->increment('likes');
        return redirect()->back()->with('success', 'Liked!');
    }

    // Fitur Unik 2: Add Comment
    public function addComment(Request $request, Announcement $announcement)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'comment' => 'required|string|max:500',
        ]);

        $comments = $announcement->comments ?? [];
        $comments[] = [
            'name' => $request->name,
            'comment' => $request->comment,
            'created_at' => now()->toDateTimeString(),
        ];
        $announcement->update(['comments' => $comments]);

        return redirect()->back()->with('success', 'Comment added!');
    }

    // Fitur Unik 3: Export to PDF
    public function exportPdf()
    {
        $announcements = Announcement::all();
        $pdf = Pdf::loadView('announcements.pdf', compact('announcements'));
        return $pdf->download('announcements.pdf');
    }

    // Helper untuk Email
    private function sendNotificationEmail(Announcement $announcement)
    {
        $subscribers = ['admin@fhugm.ac.id', 'mahasiswa@fhugm.ac.id']; // Ganti dengan email real
        foreach ($subscribers as $email) {
            Mail::raw("New Announcement: {$announcement->title}\n\n{$announcement->content}", function ($message) use ($email, $announcement) {
                $message->to($email)->subject('New Faculty Announcement');
            });
        }
    }
    
}

