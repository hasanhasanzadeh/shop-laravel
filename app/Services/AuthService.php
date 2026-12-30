<?php
namespace App\Services;


use App\Models\User;

readonly class AuthService{
    public function login($request)
    {
        $first_name = $request->input('first_name');
        $last_name = $request->input('last_name');
        $gender = $request->input('gender');
        $birthday = $request->input('birthday');
        $national_code = $request->input('national_code');
        $mobile = $request->input('mobile');
        $password = $request->input('password');
        $email = $request->input('email');
        $user = User::where('mobile', $mobile)->first();
        if(!$user){
            $user = User::create([
                'first_name' => $first_name,
                'last_name' => $last_name,
                'gender' => (int) $gender,
                'birthday' => $birthday,
                'mobile' => $mobile,
                'email' => $email,
                'national_code' => $national_code,
                'password' => $password,
            ]);
        }
        return $user;
    }
}
