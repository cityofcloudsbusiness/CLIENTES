<?php

namespace App\Http\Controllers;

use App\Models\Course;
use App\Models\Holiday;
use App\Models\Setting;
use Illuminate\Http\Response;
use Illuminate\View\View;

class PublicController extends Controller
{
    public function home(): View
    {
        $courses = Course::query()
            ->where('is_active', true)
            ->with(['curriculumTemplate.modules', 'handouts'])
            ->withCount(['classGroups', 'handouts'])
            ->orderByDesc('featured_on_home')
            ->orderBy('name')
            ->get();

        $upcomingHolidays = Holiday::query()
            ->where('is_active', true)
            ->whereDate('end_date', '>=', now()->toDateString())
            ->orderBy('start_date')
            ->limit(6)
            ->get();

        return view('public.home', [
            'courses' => $courses,
            'upcomingHolidays' => $upcomingHolidays,
            'settings' => Setting::allCached(),
        ]);
    }

    public function courseShow(Course $course): View
    {
        abort_unless($course->is_active, 404);

        $course->load([
            'curriculumTemplate.modules.lessons',
            'classGroups' => fn ($q) => $q->where('is_active', true)->with('teacher'),
            'handouts',
        ]);

        $otherCourses = Course::query()
            ->where('is_active', true)
            ->where('id', '!=', $course->id)
            ->limit(3)
            ->get();

        return view('public.course', [
            'course' => $course,
            'otherCourses' => $otherCourses,
            'settings' => Setting::allCached(),
        ]);
    }

    public function sitemap(): Response
    {
        $courses = Course::query()->where('is_active', true)->orderBy('updated_at', 'desc')->get();
        $content = view('public.sitemap', ['courses' => $courses])->render();

        return response($content, 200)->header('Content-Type', 'application/xml; charset=UTF-8');
    }

    public function robots(): Response
    {
        $sitemapUrl = route('sitemap');
        $text = "User-agent: *\nAllow: /\nDisallow: /admin/\nDisallow: /professor/\nDisallow: /aluno/\nDisallow: /responsavel/\n\nSitemap: {$sitemapUrl}\n";

        return response($text, 200)->header('Content-Type', 'text/plain; charset=UTF-8');
    }
}
