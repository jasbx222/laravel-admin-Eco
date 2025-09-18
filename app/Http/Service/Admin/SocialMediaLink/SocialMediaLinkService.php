<?php

namespace App\Http\Service\Admin\SocialMediaLink;

use App\Models\SocialMediaLink;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class SocialMediaLinkService
{
    // عرض كل الروابط
    public function index()
    {
        $links = SocialMediaLink::all();
        return response()->json([
            'data' => $links
        ]);
    }

    // عرض رابط واحد
    public function show($socialMediaLink)
    {
        return response()->json([
            'data' => $socialMediaLink
        ]);
    }

    // إنشاء رابط جديد مع رفع أيقونة
    public function store($request)
    {
        $validated = $request->validate([
            'platform' => 'required|string|max:255|unique:social_media_links,platform',
            'link'     => 'required|string|max:255',
            'icon'     => 'required|image|mimes:jpg,jpeg,png,svg|max:2048',
        ]);

        // حفظ الأيقونة في storage/app/public/icons
        $path = $request->file('icon')->store('icons', 'public');

        $socialMediaLink = SocialMediaLink::create([
            'platform' => $validated['platform'],
            'link'     => $validated['link'],
            'icon'     => $path,
        ]);

        return response()->json([
            'message' => 'تمت الإضافة بنجاح',
            'data'    => $socialMediaLink
        ], 201);
    }

    // تحديث رابط مع إمكانية تحديث الأيقونة
    public function update(Request $request, SocialMediaLink $socialMediaLink)
    {
        $validated = $request->validate([
            'platform' => 'required|string|max:255|unique:social_media_links,platform,' . $socialMediaLink->id,
            'link'     => 'required|string|max:255',
            'icon'     => 'nullable|image|mimes:jpg,jpeg,png,svg|max:2048',
        ]);

        $data = [
            'platform' => $validated['platform'],
            'link'     => $validated['link'],
        ];

        // إذا أرسل أيقونة جديدة نحفظها
        if ($request->hasFile('icon')) {
            // حذف الأيقونة القديمة لو موجودة
            if ($socialMediaLink->icon && Storage::disk('public')->exists($socialMediaLink->icon)) {
                Storage::disk('public')->delete($socialMediaLink->icon);
            }

            $data['icon'] = $request->file('icon')->store('icons', 'public');
        }

        $socialMediaLink->update($data);

        return response()->json([
            'message' => 'تم التحديث بنجاح',
            'data'    => $socialMediaLink
        ]);
    }

    // حذف رابط
    public function destroy(SocialMediaLink $socialMediaLink)
    {
        // حذف الأيقونة من التخزين
        if ($socialMediaLink->icon && Storage::disk('public')->exists($socialMediaLink->icon)) {
            Storage::disk('public')->delete($socialMediaLink->icon);
        }

        $socialMediaLink->delete();

        return response()->json([
            'message' => 'تم الحذف بنجاح'
        ]);
    }
}
