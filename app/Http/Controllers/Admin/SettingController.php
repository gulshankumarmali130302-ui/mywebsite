<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Setting;

class SettingController extends Controller
{
    /*
    |--------------------------------------------------------------------------
    | SETTINGS PAGE
    |--------------------------------------------------------------------------
    */

    public function index()
    {
        $setting = Setting::first();

        return view('admin.settings.index', compact('setting'));
    }



    /*
    |--------------------------------------------------------------------------
    | UPDATE SETTINGS
    |--------------------------------------------------------------------------
    */

    public function update(Request $request)
    {

        /*
        |--------------------------------------------------------------------------
        | VALIDATION
        |--------------------------------------------------------------------------
        */

        $request->validate([

            // COMPANY INFO

            'company_name' => 'nullable|string|max:255',
            'email' => 'nullable|email|max:255',
            'phone' => 'nullable|string|max:255',
            'address' => 'nullable|string',

            // SECTION TITLES

            'home_tittle' => 'nullable|string|max:255',
            'aboutus_tittle' => 'nullable|string|max:255',
            'products_tittle' => 'nullable|string|max:255',
            'oem_manufacturing_tittle' => 'nullable|string|max:255',
            'manufacturing_process_tittle' => 'nullable|string|max:255',
            'gallery_tittle' => 'nullable|string|max:255',
            'export_markets_tittle' => 'nullable|string|max:255',
            'contact_tittle' => 'nullable|string|max:255',

            // SECTION DESCRIPTIONS

            'home_description' => 'nullable|string',
            'aboutus_discription' => 'nullable|string',
            'products_discription' => 'nullable|string',
            'oem_manufacturing_discription' => 'nullable|string',
            'manufacturing_process_discription' => 'nullable|string',
            'gallery_discription' => 'nullable|string',
            'export_markets_discription' => 'nullable|string',
            'contact_discription' => 'nullable|string',

            // FILES

            'logo' => 'nullable',
            'favicon' => 'nullable',

        ]);



        /*
        |--------------------------------------------------------------------------
        | GET FIRST SETTING
        |--------------------------------------------------------------------------
        */

        $setting = Setting::first();

        if (!$setting) {

            $setting = new Setting();

        }



        /*
        |--------------------------------------------------------------------------
        | COMPANY INFO
        |--------------------------------------------------------------------------
        */

        $setting->company_name = $request->company_name;
        $setting->email = $request->email;
        $setting->phone = $request->phone;
        $setting->address = $request->address;



        /*
        |--------------------------------------------------------------------------
        | HOME SECTION
        |--------------------------------------------------------------------------
        */

        $setting->home_tittle = $request->home_tittle;
        $setting->home_description = $request->home_description;



        /*
        |--------------------------------------------------------------------------
        | ABOUT SECTION
        |--------------------------------------------------------------------------
        */

        $setting->aboutus_tittle = $request->aboutus_tittle;
        $setting->aboutus_discription = $request->aboutus_discription;



        /*
        |--------------------------------------------------------------------------
        | PRODUCTS SECTION
        |--------------------------------------------------------------------------
        */

        $setting->products_tittle = $request->products_tittle;
        $setting->products_discription = $request->products_discription;



        /*
        |--------------------------------------------------------------------------
        | OEM MANUFACTURING
        |--------------------------------------------------------------------------
        */

        $setting->oem_manufacturing_tittle = $request->oem_manufacturing_tittle;
        $setting->oem_manufacturing_discription = $request->oem_manufacturing_discription;



        /*
        |--------------------------------------------------------------------------
        | MANUFACTURING PROCESS
        |--------------------------------------------------------------------------
        */

        $setting->manufacturing_process_tittle = $request->manufacturing_process_tittle;
        $setting->manufacturing_process_discription = $request->manufacturing_process_discription;



        /*
        |--------------------------------------------------------------------------
        | GALLERY
        |--------------------------------------------------------------------------
        */

        $setting->gallery_tittle = $request->gallery_tittle;
        $setting->gallery_discription = $request->gallery_discription;



        /*
        |--------------------------------------------------------------------------
        | EXPORT MARKETS
        |--------------------------------------------------------------------------
        */

        $setting->export_markets_tittle = $request->export_markets_tittle;
        $setting->export_markets_discription = $request->export_markets_discription;



        /*
        |--------------------------------------------------------------------------
        | CONTACT
        |--------------------------------------------------------------------------
        */

        $setting->contact_tittle = $request->contact_tittle;
        $setting->contact_discription = $request->contact_discription;



        /*
        |--------------------------------------------------------------------------
        | LOGO UPLOAD
        |--------------------------------------------------------------------------
        */

        if ($request->hasFile('logo')) {

            // OLD IMAGE DELETE

            if (!empty($setting->logo) && file_exists(public_path('uploads/settings/' . $setting->logo))) {

                unlink(public_path('uploads/settings/' . $setting->logo));

            }

            // NEW IMAGE

            $logo = time() . '_logo.' . $request->logo->extension();

            $request->logo->move(public_path('uploads/settings'), $logo);

            $setting->logo = $logo;

        }



        /*
        |--------------------------------------------------------------------------
        | FAVICON UPLOAD
        |--------------------------------------------------------------------------
        */

        if ($request->hasFile('favicon')) {

            // OLD IMAGE DELETE

            if (!empty($setting->favicon) && file_exists(public_path('uploads/settings/' . $setting->favicon))) {

                unlink(public_path('uploads/settings/' . $setting->favicon));

            }

            // NEW IMAGE

            $favicon = time() . '_favicon.' . $request->favicon->extension();

            $request->favicon->move(public_path('uploads/settings'), $favicon);

            $setting->favicon = $favicon;

        }



        /*
        |--------------------------------------------------------------------------
        | SAVE
        |--------------------------------------------------------------------------
        */

        $setting->save();



        /*
        |--------------------------------------------------------------------------
        | REDIRECT
        |--------------------------------------------------------------------------
        */

        return back()->with('success', 'Settings Updated Successfully');

    }
}