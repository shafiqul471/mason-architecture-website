<?php

namespace App\Http\Controllers\backend;

use App\Http\Controllers\Controller;
use App\Models\SocialLogin;
use Illuminate\Http\Request;

class SocialLoginController extends Controller
{
    
    //====================================index page show==============================
    public function index()
    {
        $sociallinks = SocialLogin::all();
        return view('backend.sociallink.index', compact('sociallinks'));
    }

    //==========================================create page show========================

    public function create()
    {
        return view('backend.sociallink.create');
    }
    //==========================================store=============================
    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'icon' => 'nullable|string|max:255',
            'link' => 'nullable|string',
        ]);
        SocialLogin::create([           
            'title' => $request->title,
            'icon' => $request->icon,
            'link' => $request->link,
        ]);

        return redirect()->route('sociallink_index')->with('message', 'sociallink member added successfully.');
    }
    //==========================================edit================================

    public function edit($id)
    {
        $sociallink = SocialLogin::findOrFail($id);
        return view('backend.sociallink.edit', compact('sociallink'));
    }
    //=====================================update===================================
    public function update(Request $request, $id)
    {
        $sociallink = SocialLogin::findOrFail($id);

        $request->validate([
            'title' => 'required|string|max:255',
            'icon' => 'nullable|string|max:255',
            'link' => 'nullable|string',

        ]);

        $sociallink->title = $request->title;
        $sociallink->icon = $request->icon;
        $sociallink->link = $request->link;
        $sociallink->save();

        return redirect()->route('sociallink_index')->with('message', 'Sociallink updated successfully!');
    }

    //=====================================active and inactive===================================
    public function toggleStatus($id)
    {
        $sociallink = SocialLogin::findOrFail($id);
        $sociallink->status = $sociallink->status == 1 ? 0 : 1;
        $sociallink->save();

        return redirect()->back()->with('message', 'Sociallink status updated!');
    }


    //==========================================delete================================
    public function destroy($id)
    {
        $sociallink = SocialLogin::findOrFail($id);
        $sociallink->delete();
        return redirect()->back()->with('message', 'Sociallink deleted successfully.');
    }
}
