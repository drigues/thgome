<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Post;
use App\Models\Project;
use App\Models\Service;
use App\Models\Setting;
use App\Models\Testimonial;
use App\Support\StructuredData;
use Illuminate\Contracts\View\View;
use Illuminate\Http\Response;

class PortfolioController extends Controller
{
    public function home(): View
    {
        return view('home', [
            'featuredProjects' => Project::active()->featured()->ordered()->with('category')->limit(5)->get(),
            'services' => Service::active()->limit(6)->get(),
            'testimonials' => Testimonial::active()->limit(5)->get(),
            'schemaOrg' => StructuredData::forHome(),
        ]);
    }

    public function projects(): View
    {
        return view('projects', [
            'projects' => Project::active()->ordered()->with('category')->get(),
            'categories' => Category::active()->get(),
        ]);
    }

    public function project(Project $project): View
    {
        abort_if(! $project->is_active, 404);
        $ordered = Project::active()->ordered()->pluck('id');
        $currentIndex = $ordered->search($project->id);

        return view('project', [
            'project' => $project->load('category'),
            'previous' => $currentIndex > 0 ? Project::find($ordered[$currentIndex - 1]) : null,
            'next' => $currentIndex < $ordered->count() - 1 ? Project::find($ordered[$currentIndex + 1]) : null,
            'schemaOrg' => StructuredData::forProject($project),
        ]);
    }

    public function about(): View
    {
        return view('about');
    }

    public function contact(): View
    {
        return view('contact');
    }

    public function blog(): View
    {
        return view('blog', [
            'posts' => Post::published()->paginate(9),
            'categories' => Category::active()->get(),
        ]);
    }

    public function post(Post $post): View
    {
        abort_if(! $post->is_published, 404);

        return view('post', ['post' => $post]);
    }

    public function cv(): View
    {
        return view('cv');
    }

    public function cvPt(): View
    {
        return view('cv-pt');
    }

    public function privacy(): View
    {
        return view('privacy', [
            'contactEmail' => Setting::get('contact_email', 'hello@thgo.me'),
        ]);
    }

    public function sitemap(): Response
    {
        $projects = Project::active()->ordered()->get();
        $posts = Post::published()->get();

        return response()->view('sitemap', compact('projects', 'posts'))
            ->header('Content-Type', 'application/xml');
    }
}
