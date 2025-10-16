<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Auth;
use App\Models\User;
use App\Http\Requests\RegisterRequest;
use DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Auth\Events\Registered;
use Image;
use Stripe\Stripe;
use Stripe\PaymentIntent;

class AuthController extends Controller
{
     public function Login(Request $request){
         $approved = DB::table('users')->where('email',$request->email)->value('approved');
        if($request->email==''){
             return response([
                'message' => 'Please Enter Valid Email Address' 
            ],400);
        }
        elseif($approved==NULL){
            return response([
                'message' => 'Your Request Needs Admin Approval' 
            ],400);
        }else
        {
         try{
            if (Auth::attempt($request->only('email','password'))) {
                $user = Auth::user();                           
                $token = $user->createToken('app')->accessToken;

                return response([
                    'message' => "Successfully Login",
                    'token' => $token,
                    'user' => $user
                ],200); // States Code
            }
            }
        catch(Exception $exception){
            return response([
                'message' => $exception->getMessage()
            ],400);
        }
        return response([
            'message' => 'Invalid Email Or Password' 
        ],401);
        }
    }

     // end method 


 public function Register(RegisterRequest $request){

        try{
            $user = User::create([
                'name' => $request->name,
                'email' => $request->email,
                'password' => Hash::make($request->password)
              
            ]);
            $accessToken= $user->createToken('authToken')->accessToken;
            event(new Registered($user));

            return response([
                'user'=>$user,
                'accessToken'=>$accessToken,
                'message' => "Registration Successfull",
            ],200);
            }
            
        catch(Exception $exception){
                            return response([
                                'message' => $exception->getMessage()
                            ],400);
                                    } 
                                            } // end mehtod 

    public function UserImage(Request $request) {
        try{
            $user_email = $request->email;

            $image = $request->file('image');
            $filename =hexdec(uniqid()). '.' . $image->getClientOriginalExtension();
            Image::make($image)->resize(300,200)->save('upload/user/'.$filename);
            $save_url = 'http://127.0.0.1:8000/upload/user/'.$filename;
           
            // User::findOrFail($user_email)->update(['profile_photo_path' => $save_url]);      
            DB::table('users')
             ->where('email',$user_email)
                ->update(['profile_photo_path' => $save_url]);

            return response([
                'message' => "Profile Photo Uploaded Successfully"
            ],200);
        }
        catch(Exception $exception){
            return response([
                'message' => $exception->getMessage()
            ],400);}

        }

        public function Pkey(){

            $pkey=env('STRIPE_KEY');
            return $pkey;
        }

        public function PaymentMethod(Request $request){

            
            try{
                $user_email = $request->email;
                $user_name=$request->name;
                $token=$request->token;
            \Stripe\Stripe::setApiKey(env('STRIPE_SECRET'));
           $paymentIntent = \Stripe\PaymentIntent::create ([
                "currency" => "usd",
                "amount" => 5 * 100,
                "automatic_payment_methods"=>['enabled'=>true],
                
        ]);
     
        return response([
            'client_secret' => $paymentIntent->client_secret,
        ],200);
            } 
            catch(Exception $exception){
                return response([
                    'message' => $exception->getMessage()
                ],400);}
           
    
        }
}