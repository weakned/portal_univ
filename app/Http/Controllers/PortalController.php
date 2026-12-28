<?php
namespace App\Http\Controllers;

use App\Models\{AcademicEvent, News, Announcement};
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class PortalController extends Controller
{
    public function home()
    {
        return view('home', [
            'set' => DB::table('site_settings')->pluck('value', 'key'),
            'news' => News::where('published_at', '<=', now())->latest('published_at')->take(3)->get(),
            'announcements' => Announcement::where('published_at', '<=', now())->latest('published_at')->take(5)->get(),
            'programs' => DB::table('study_programs')->get(),
            'facilities' => DB::table('facilities')->get(),
        ]);
    }

    public function calendar(Request $request)
    {
        $semester = $request->query('semester');
        $events = AcademicEvent::when(in_array($semester, ['ganjil', 'genap', 'antara']), fn ($q) => $q->where('semester', $semester))
            ->orderBy('start_date')->get();
        return view('kalender', compact('events', 'semester'));
    }
}
