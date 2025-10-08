<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\GeneralSetting;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\URL;

class GeneralSettingController extends Controller
{
    public function index()
    {
        $settings = GeneralSetting::all();
        return view('admin.settings.index', compact('settings'));
    }

    public function store(Request $request)
    {
        $rules = [
            'key' => 'required|string|unique:general_settings,key',
            'type' => 'required|in:text,image,array',
        ];

        if ($request->type === 'image') {
            $rules['value'] = 'required|image|mimes:jpeg,png,jpg|max:2048';
        } else {
            $rules['value'] = 'required';
        }

        $validator = Validator::make($request->all(), $rules);
        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        $value = $request->value;
        if ($request->type === 'array') {
            $value = json_encode(explode(',', $value));
        } elseif ($request->type === 'image') {
            $file = $request->file('value');
            $path = $file->store('uploads/settings', 'public');
        $value = URL::to('storage/' . $path);
        }

        $setting = GeneralSetting::create([
            'key' => $request->key,
            'value' => $value,
            'type' => $request->type,
        ]);

        return response()->json(['success' => true, 'message' => 'Setting added successfully!', 'data' => $setting]);
    }

    public function update(Request $request, GeneralSetting $setting)
    {
        $rules = [
            'type' => 'required|in:text,image,array',
        ];

        if ($request->type === 'image') {
            $rules['value'] = 'nullable|image|mimes:jpeg,png,jpg|max:2048';
        } else {
            $rules['value'] = 'required';
        }

        $validator = Validator::make($request->all(), $rules);
        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        $value = $request->value;
        if ($request->type === 'array') {
            $value = json_encode(explode(',', $value));
        } elseif ($request->type === 'image' && $request->hasFile('value')) {

             if ($setting->value && file_exists(public_path(parse_url($setting->value, PHP_URL_PATH)))) {
            unlink(public_path(parse_url($setting->value, PHP_URL_PATH)));
        }
            $file = $request->file('value');
            $path = $file->store('uploads/settings', 'public');
        $value = URL::to('storage/' . $path);
        }

        $setting->update(attributes: [
            'value' => $value,
            'type' => $request->type,
        ]);

        return response()->json(['success' => true, 'message' => 'Setting updated successfully!', 'data' => $setting]);
    }
}
