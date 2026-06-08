<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules;
use Illuminate\Support\Facades\Mail;
use App\Models\User;
use App\Models\EmailVerification;
use Carbon\Carbon;
use Illuminate\Support\Facades\Log;
    

class UserController extends Controller
{
    public function user_register(Request $request)
    {
        $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'email', 'max:255', 'unique:users,email'],
            'password' => ['required', 'confirmed', Rules\Password::defaults()],
        ]);
    
        try {
            $user = User::create([
                'name' => $request->name,
                'email' => $request->email,
                'password' => Hash::make($request->password),
            ]);
    
            return redirect()->route('login')->with('message', 'Registration Successful.');
        } catch (\Exception $exception) {
            Log::error('User registration failed: ' . $exception->getMessage());
            return redirect()->back()->withInput()->with('error', 'Registration failed. Please try again later.');
        }
    }
       

    public function user_login(Request $request)
    {
        $request->validate([
            'email' => 'required|email',
            'password' => 'required|string'
        ]);
    
        $userData = User::where('email', $request->email)->first();
    
        if (!$userData) {
            return redirect()->back()->with('error', 'User not found.');
        }
    
        if ($userData->is_verified == 0) {
            $this->sendOtp($userData);
            return redirect("/verification/{$userData->id}");
        } elseif (Auth::attempt($request->only('email', 'password'), $request->has('remember'))) {
            return redirect()->back()->with('message', 'Login Successfully');
        }
    
        return redirect()->back()->with('error', 'Invalid email or password.');
    }    

    public function sendOtp($user)
    {
        $otp = rand(100000,999999);

        EmailVerification::updateOrCreate(
            ['email' => $user->email],
            [
                'email' => $user->email,
                'otp' => $otp,
                'created_at' => Carbon::now(),
            ]
        );

        $data['email'] = $user->email;
        $data['title'] = 'Mail Verification';
        $data['body'] = 'Your OTP is:- '.$otp;

        Mail::send('auth.mailVerification', ['data' => $data], function ($message) use ($data) {
            $message->to($data['email'])->subject($data['title']);
        });
    }

    public function verification($id)
    {
        $user = User::find($id);

        if (!$user || $user->is_verified == 1) {
            return redirect('/');
        }

        $email = $user->email;
        return view('auth.verification', compact('email'));
    }

    public function verifiedOtp(Request $request)
    {
        $user = User::where('email', $request->email)->first();
        $otpData = EmailVerification::where('otp', $request->otp)->first();

        if (!$otpData) {
            return redirect()->back()->with('error',  'You entered wrong OTP');
        } else {
            $currentTime = Carbon::now();
            $time = $otpData->created_at;

            if ($currentTime->gte($time) && $time->gte($currentTime->subSeconds(90))) {
                User::where('id',$user->id)->update([
                        'is_verified' => 1
                    ]);
                    
                    $users = User::find($user->id); // Refresh the user model
                    Auth::login($users);
    
                    return redirect()->back()->with('message', 'Mail has been verified');
                    
                } else {
                return redirect('/')->with('error', 'Your OTP has expired');
            }
        }
    }

    public function resendOtp(Request $request)
    {
        $user = User::where('email', $request->email)->first();
        $otpData = EmailVerification::where('email', $request->email)->first();

        $currentTime = Carbon::now();
        $time = $otpData->created_at;

        if ($currentTime->diffInSeconds($time) < 90) {
            return redirect()->back()->with('error', 'Please try after some time');
        } else {
            $this->sendOtp($user);
            return redirect()->back()->with('message', 'OTP has been sent');
        }
    }

    public function profile(Request $request){
        $user = auth()->user();

        if($user){
            $users = User::find(auth()->user()->id);
            $users->name = $request->billing_name;
            $users->email = $request->billing_email;
            $users->phoneno = $request->billing_tel;
            $users->address = $request->billing_address;
            $users->city = $request->billing_city;
            $users->state = $request->billing_state;
            $users->pincode = $request->billing_zip;
                $users->update();
            return redirect()->back()->with('message','Profile Updated Successfully...');
        }else{
            return redirect()->back()->with('error', 'Profile Update Failed');
        } 
    }
}
