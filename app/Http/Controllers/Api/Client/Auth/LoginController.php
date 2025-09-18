<?php

namespace App\Http\Controllers\Api\Client\Auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\Api\Client\Auth\LoginRequest;
use App\Http\Resources\Api\V1\Client\Trip\TripResource;
use App\Http\Resources\Client\ClientResource;
use App\Mail\SendOtpMail;
use App\Models\Client;
use App\Models\Trip;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;

use function PHPUnit\Framework\returnSelf;

class LoginController extends Controller
{
    /**
     * Handle the incoming request.
     */
   public function __invoke(LoginRequest $request)
{
    $client = Client::where('email', $request->email)->first();

    if(!$client){
         return failedResponse('الحساب غير موجود');
    }

    if (!Hash::check($request->password, $client->password)) {
        return failedResponse('البريد الإلكتروني أو كلمة المرور غير صحيحة');
    }

    // if (!$client->isVerified()) {
    //     $client->otp = otpRandomNumbers();
    //     $client->last_verification_code_sent_at = now();
    //     $client->verification_code_requests++;
    //     $client->saveQuietly();

    //     if (app()->environment('production')) {
    //         Mail::to($client->email)->send(new SendOtpMail($client));
    //     }

    //     return failedResponse('حسابك غير مفعل. تم إرسال رمز التفعيل إلى بريدك الإلكتروني.');
    // }

    // $client->otp = null;
    // $client->fcm_token = $request->fcm_token;
    // $client->saveQuietly();

    return ClientResource::make($client)->additional([
        'token' => $client->createToken($client->id)->plainTextToken,
    ]);
}

}
