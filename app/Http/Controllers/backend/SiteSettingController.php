<?php

namespace App\Http\Controllers\backend;

use App\Http\Controllers\Controller;
use App\Models\SiteSetting;
use Illuminate\Http\Request;

class SiteSettingController extends Controller
{

    public function edit()
    {
        $setting = SiteSetting::first();
        return view('backend.setting.site-setting', compact('setting'));
    }
    public function update(Request $request)
    {
        $setting = SiteSetting::first();

        $request->validate([
            'site_name'        => 'nullable|string|max:255',
            'site_logo'        => 'nullable|image|mimes:jpeg,png,jpg,gif,svg|max:8048',
            'favicon'        => 'nullable|image|mimes:jpeg,png,jpg,gif,svg|max:8048',
            // 'favicon'          => 'nullable|image|mimes:ico,png|max:8024',
            'contact_email'    => 'nullable|email|max:255',
            'contact_phone'    => 'nullable|string|max:20',
            'copyright_text'   => 'nullable|string|max:255',
        ]);

        //Site Logo Upload
        $oldLogo = $setting->site_logo;

        if ($request->hasFile('site_logo')) {
            $file = $request->file('site_logo');
            $extension = $file->getClientOriginalExtension();
            $filename = 'logo_' . time() . '_' . uniqid() . '.' . $extension;

            $file->move(public_path('images/logo'), $filename);

            if ($oldLogo && file_exists(public_path('images/logo/' . $oldLogo))) {
                unlink(public_path('images/logo/' . $oldLogo));
            }

            $setting->site_logo = $filename;
        }

        //Favicon Upload
        $oldFavicon = $setting->favicon;

        if ($request->hasFile('favicon')) {
            $file = $request->file('favicon');
            $extension = $file->getClientOriginalExtension();
            $filename = 'favicon_' . time() . '_' . uniqid() . '.' . $extension;

            $file->move(public_path('images/logo'), $filename);

            if ($oldFavicon && file_exists(public_path('images/logo/' . $oldFavicon))) {
                unlink(public_path('images/logo/' . $oldFavicon));
            }

            $setting->favicon = $filename;
        }

        $setting->site_name         = $request->site_name;
        $setting->contact_email     = $request->contact_email;
        $setting->contact_phone     = $request->contact_phone;
        $setting->address           = $request->address;
        $setting->about_us          = $request->about_us;
        $setting->copyright_text    = $request->copyright_text;
        $setting->save();

        return redirect()->back()->with('message', 'Site settings updated successfully!');
    }

    public function metaTag(Request $request)
    {
        $setting = SiteSetting::first();

        $request->validate([
            'meta_title' => 'nullable|string|max:255',
            'meta_description' => 'nullable|string',
            'meta_keywords' => 'nullable|string',
        ]);

        $setting->meta_title = $request->meta_title;
        $setting->meta_description = $request->meta_description;
        $setting->meta_keywords = $request->meta_keywords;

        $setting->save();

        return redirect()->back()->with('message', 'SEO Settings updated successfully!');
    }
}
