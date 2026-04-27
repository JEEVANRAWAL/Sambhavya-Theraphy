<?php

namespace App\Http\Controllers;

use App\Models\Organization;
use Illuminate\Http\Request;

class OrganizationController extends Controller
{
     public function organization()
    {
        $organization = Organization::first();

        return view('admin.pages.organization.index', compact('organization'));
    }

    public function organizationEdit(Organization $organization)
    {
        return view('admin.pages.organization.edit', [
            'organization' => $organization,
        ]);
    }

    public function organizationUpdate(Request $request, Organization $organization)
    {
        $request->validate([
            'name' => 'required',
            'address' => 'sometimes',
            'phone' => 'required',
            'alt_phone' => 'nullable',
            'whatsapp_phone' => 'required',
            'email' => 'required',
            'facebook' => 'nullable|url',
            'linkedIn' => 'nullable|url',
            'twitter' => 'nullable|url',
            'instagram' => 'nullable|url',
            'youtube' => 'nullable|url',
            'pinterest' => 'nullable|url',
            'license_no' => 'nullable',
            'need_help_image' => 'nullable',
            'map' => 'nullable',
            'map_link' => 'nullable',
        ]);

        $extra = $organization->extra;
        $extra['map'] = $request->map;
        $extra['map_link'] = $request->map_link;

        $extra['need_help_image'] = $request->need_help_image ? $request->need_help_image->store('organization', 'public') : null;

        $organization->update([
            'name' => $request->name,
            'address' => $request->address,
            'phone' => $request->phone,
            'alt_phone' => $request->alt_phone,
            'whatsapp_phone' => $request->whatsapp_phone,
            'email' => $request->email,
            'facebook' => $request->facebook,
            'linkedIn' => $request->linkedIn,
            'twitter' => $request->twitter,
            'instagram' => $request->instagram,
            'pinterest' => $request->pinterest,
            'youtube' => $request->youtube,
            'license_no' => $request->license_no,
            'extra' => $extra,
        ]);

        return redirect()->route('organization.index')->with('success', 'Organization updated successfully');
    }
}
