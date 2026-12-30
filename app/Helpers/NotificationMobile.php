<?php
namespace App\Helpers;

use Cryptommer\Smsir\Smsir;
use Illuminate\Support\Facades\Http;
use Illuminate\Http\Client\ConnectionException;
class NotificationMobile{

    public static function sendOtpCode($otp)
    {


        try {
            $response = Http::timeout(30)
                ->connectTimeout(5)
                ->withHeaders(['Content-Type', 'application/json','ACCEPT'=>'application/json','X-API-KEY'=>config('sms.api_key')])
                ->retry(3, 500)
                ->post('https://api.sms.ir/v1/send/verify', [
                    'mobile' => $otp->user->mobile,
                    'TemplateId' => 663774,
                    'Parameters'=>[
                       [
                        "name"=>"VERIFICATIONCODE",
                        "value"=>(string)$otp->code
                        ]
                    ]
                ]);

            $response->throw();

            return $response->json();

        } catch (ConnectionException|\Illuminate\Http\Client\RequestException $e) {
            report($e);

            return null;

        }
    }

    public static function SendSms($mobile,$parameters,$templateId)
    {
        $send = smsir::Send();
        $send->Verify($mobile, $templateId, $parameters);
    }

}
