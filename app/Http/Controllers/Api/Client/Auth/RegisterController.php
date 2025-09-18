<?php

namespace App\Http\Controllers\Api\Client\Auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\Api\Client\Auth\RegisterRequest;
use App\Mail\SendOtpMail;
use App\Models\Client;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;

class RegisterController extends Controller
{
    /**
     * Handle the incoming request.
     */
    public function __invoke(RegisterRequest $request)
    {
        $data = $request->validated();
        // $data['otp'] = otpRandomNumbers();
        $data['otp'] = '000000';
        $data['last_verification_code_sent_at'] = now();
        $data['verification_code_requests'] = 1;

        $client = Client::create($data);

        // Mail::to($client->email)->send(new SendOtpMail($client));

        return successResponse('تم انشاء الحساب بنجاح, ستصلك رسالة التاكيد ع الايميل');
    }
}
