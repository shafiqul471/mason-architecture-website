<?php

namespace App\Http\Controllers\frontend;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Project;
use App\Models\SocialLogin;
use App\Models\Team;
use Illuminate\Http\Request;

class FrontendController extends Controller
{


    public function __construct()
    {
        $sociallink = SocialLogin::all();
        view()->share('sociallink', $sociallink);
    }

    public function home()
    {
        $categories = Category::all();
        return view('welcome', compact('categories'));
    }
    //===================project page ==========================
    public function project($slug)
    {
        $category = Category::where('slug', $slug)->firstOrFail();
        $projects = $category->projects()->latest()->get();
        return view('frontend.pages.project', compact('category', 'projects'));
    }
    //===================project details show==========================
    public function show($slug)
    {
        $project = Project::where('slug', $slug)->firstOrFail();
        $galleryImages = json_decode($project->gallery_images, true);
        return view('frontend.pages.project-details', compact('project', 'galleryImages'));
    }
    //=====================team page==========================
    public function team()
    {
        $president = Team::where('role_level', 1)->first();
        $teams = Team::all();
        return view('frontend.pages.team', compact('teams', 'president'));
    }
    public function news()
    {
        $projects = Project::all();
        return view('frontend.pages.news', compact('projects'));
    }
    public function studio()
    {
        $projects = Project::all();
        $galleryImages = [];

        foreach ($projects as $project) {
            $images = json_decode($project->gallery_images, true); // JSON → array

            if (is_array($images)) {
                foreach ($images as $imageName) {
                    $galleryImages[] = [
                        'image' => $imageName,
                        'caption' => $project->title
                    ];
                }
            }
        }

        return view('frontend.pages.studio', compact('galleryImages'));
    }
    public function contact()
    {
        return view('frontend.pages.contact');
    }
}
