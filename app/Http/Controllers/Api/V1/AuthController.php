<?php

namespace App\Http\Controllers\Api\V1;

use App\Events\SendOtpCodeEvent;
use App\Helpers\ApiResponse;
use App\Http\ApiRequests\Auth\LoginApiRequest;
use App\Http\ApiRequests\Auth\VerifyApiRequest;
use App\Http\Controllers\Controller;
use App\Http\Resources\User\BlogResource;
use App\Models\Otp;
use App\Models\User;
use App\Services\AuthService;
use Carbon\Carbon;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Auth;

class AuthController extends Controller
{
    public function __construct(private readonly AuthService $authService)
    {
    }

    public function login(LoginApiRequest $request): JsonResponse
    {
       $user = $this->authService->login($request);

       $otp = Otp::createCode($user);

       event(new SendOtpCodeEvent($user,$otp->code));

       return  ApiResponse::success(data:BlogResource::make($this->authService->login($request)),message:'خوش آمدید',status:201);
    }

    public function verify(VerifyApiRequest $req): JsonResponse
    {
        $user = User::where('mobile',$req->mobile)->firstOrFail();
        $otp = Otp::where('user_id',$user->id)->where('code',$req->code)->where('used',0)->where('expired_at','>=',Carbon::now())->firstOrFail();
        if ($otp){
            $otp->expired_at = Carbon::now();
            $otp->used = 1;
            $otp->save();
            return ApiResponse::success(data:['token'=>$user->createToken('auth-token', ['*'])->plainTextToken],status:201);
        }
        return ApiResponse::error(message:'احراز هویت انجام نشد لطفا اطلاعات را درست وارد کنید',status:403);

    }
}
