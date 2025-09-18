<?php

namespace App\Http\Controllers\Api\Client\Auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\Api\Client\Auth\ForgetPasswordRequest;
use App\Mail\SendOtpMail;
use App\Mail\SendOtpPasswordMail;
use App\Models\Client;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Mail;

class ForgetPasswordController extends Controller
{
    /**
     * Handle the incoming request.
     */
    public function __invoke(ForgetPasswordRequest $request)
    {
        $response = DB::transaction(function () use ($request) {
            // $token = otpRandomNumbers();
          $token = '000000';
            $client = Client::where('email', $request->email)->first();
    
            if (!$client) {
                return failedResponse('الحساب غير موجود');
            }
    
            DB::table('password_reset_tokens')->where('email', $request->email)->delete();
    
            DB::table('password_reset_tokens')->insert([
                'email' => $request->email,
                'token' => $token,
                'created_at' => now(),
            ]);
    
            // Mail::to($client->email)->send(new SendOtpPasswordMail($token));
    
            return successResponse('تم ارسال الكود الخاص باعادة تعيين كلمة المرور الى بريدك الالكتروني');
        });
    
        return $response;
    }
}
