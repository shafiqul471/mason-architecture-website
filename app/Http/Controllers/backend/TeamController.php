<?php

namespace App\Http\Controllers\backend;

use App\Http\Controllers\Controller;
use App\Models\Team;
use Illuminate\Http\Request;

class TeamController extends Controller
{
    //====================================index page show==============================
    public function index()
    {
        $teams = Team::all();
        return view('backend.team.index', compact('teams'));
    }

    //==========================================create page show========================
    //==========================================create page show========================

    public function create()
    {
        return view('backend.team.create');
    }
    //==========================================store=============================
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'designation' => 'required|string|max:255',
            'bio' => 'nullable|string',
            'photo' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:8048',
        ]);

        $photo = null;
        if ($request->hasFile('photo')) {
            $file = $request->file('photo');
            $extension = $file->getClientOriginalExtension();
            $photoName = 'team_' . time() . '_' . uniqid() . '.' . $extension;


            $file->move(public_path('images/teams'), $photoName);
            $photo = $photoName;
        }

        Team::create([
            'name' => $request->name,
            'designation' => $request->designation,
            'bio' => $request->bio,
            'photo' => $photo,
            'email' => $request->email,
            'phone' => $request->phone,
            'facebook_link' => $request->facebook_link,
            'linkedin_link' => $request->linkedin_link,
            'twitter_link' => $request->twitter_link,
            'instra_link' => $request->instra_link,
            'github_link' => $request->github_link,
        ]);

        return redirect()->route('team_index')->with('message', 'Team member added successfully.');
    }
    //==========================================edit================================

    public function edit($id)
    {
        $team = Team::findOrFail($id);
        return view('backend.team.edit', compact('team'));
    }
    //=====================================update===================================
    public function update(Request $request, $id)
    {
        $team = Team::findOrFail($id);

        $request->validate([
            'name' => 'required|string|max:255',
            'designation' => 'required|string|max:255',
            'email' => 'nullable|email',
            'phone' => 'nullable|string|max:20',
            'photo' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg|max:8048',

        ]);

        $oldImage = $team->photo;

        if ($request->hasFile('photo')) {
            $file = $request->file('photo');
            $extension = $file->getClientOriginalExtension();
            $filename = 'team_' . time() . '_' . uniqid() . '.' . $extension;

            $file->move(public_path('images/teams'), $filename);

            if ($oldImage && file_exists(public_path('images/teams/' . $oldImage))) {
                unlink(public_path('images/teams/' . $oldImage));
            }

            $team->photo = $filename;
        } else {

            $team->photo = $oldImage;
        }

        $team->name = $request->name;
        $team->designation = $request->designation;
        $team->bio = $request->bio;
        $team->email = $request->email;
        $team->phone = $request->phone;
        $team->facebook_link = $request->facebook_link;
        $team->linkedin_link = $request->linkedin_link;
        $team->twitter_link = $request->twitter_link;
        $team->instra_link = $request->instra_link;
        $team->github_link = $request->github_link;
        $team->save();

        return redirect()->route('team_index')->with('message', 'Team member updated successfully!');
    }

    //=====================================active and inactive===================================
    public function toggleStatus($id)
    {
        $team = Team::findOrFail($id);
        $team->status = $team->status == 1 ? 0 : 1;
        $team->save();

        return redirect()->back()->with('message', 'Team status updated!');
    }


    //==========================================delete================================
    public function destroy($id)
    {
        $team = Team::findOrFail($id);

        // Delete featured image
        if ($team->photo) {
            $photoPath = public_path('images/teams/' . $team->photo);
            if (file_exists($photoPath)) {
                unlink($photoPath);
            }
        }

        $team->delete();

        return redirect()->back()->with('message', 'Team deleted successfully.');
    }
}
