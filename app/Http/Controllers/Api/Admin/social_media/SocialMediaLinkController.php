<?php

namespace App\Http\Controllers\Api\Admin\social_media;

use App\Http\Controllers\Controller;
use App\Http\Service\Admin\SocialMediaLink\SocialMediaLinkService;
use App\Models\SocialMediaLink;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class SocialMediaLinkController extends Controller
{

    private $socialMediaLink;

    public function __construct(SocialMediaLinkService $social)
    {
        $this->socialMediaLink = $social;
    }
    // عرض كل الروابط
    public function index()
    {
        return $this->socialMediaLink->index();
    }

    // عرض رابط واحد
    public function show(SocialMediaLink $socialMediaLink)
    {
        return $this->socialMediaLink->show($socialMediaLink);
    }

    // إنشاء رابط جديد مع رفع أيقونة
    public function store(Request $request)
    {

        return $this->socialMediaLink->store($request);
    }

    // تحديث رابط مع إمكانية تحديث الأيقونة
    public function update(Request $request, SocialMediaLink $socialMediaLink)
    {

        return $this->socialMediaLink->update($request, $socialMediaLink);
    }

    // حذف رابط
    public function destroy($socialMediaLink)
    {
        // حذف الأيقونة من التخزين

        return $this->socialMediaLink->destroy($socialMediaLink);
    }
}
