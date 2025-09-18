<?php


namespace App\Http\Service\Admin\Auth;

use App\Http\Requests\Api\Client\Auth\RegisterRequest;
use App\Http\Requests\Api\Client\Auth\UserUpdateRequest;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class AuthService {
    // auth login admin

 public function login( $request)
    {
        $validated = $request->validated();

        if (!Auth::attempt($request->only('email', 'password'))) {
            return response()->json('Invalid credentials', 401);
        }

        $user = User::where('email', $validated['email'])->first();

        $tokenName = 'API Token for ' . $user->email;

       $token = $user->createToken($tokenName)->plainTextToken;
        return response()->json([
            'user'=>$user,
            'token'=>$token
        ],200);
    }

        public function profile(){
        return response()->json([
            'profile'=>Auth::user()
        ]);
    }

public function logout($request)
{
 
    $request->user()->currentAccessToken()->delete();

    return response()->json([
        'message' => 'تم تسجيل الخروج بنجاح',
    ], 200);
}




public function update( $request)
{
    $data = $request->validated();
    $user = Auth::user();

    // تأكد أن $user هو نموذج Eloquent
    if (!$user instanceof \App\Models\User) {
        $user = User::find(Auth::id());
    }

    // التحقق من كلمة المرور القديمة
    if (!Hash::check($request->Oldpassword, $user->password)) {
        return response()->json([
            'message' => "كلمة المرور خاطئة"
        ], 400);
    }

    // إذا أردت تحديث كلمة المرور الجديدة
    if (isset($data['password'])) {
        $data['password'] =bcrypt($data['password']);
    }

    // تحديث بيانات المستخدم
    $user->update($data);
 $token = $user->createToken('update')->plainTextToken;
    return response()->json([
        'message' => "تم التحديث بنجاح",
        'user' => $user,
        'token'=>$token
    ]);
}


}