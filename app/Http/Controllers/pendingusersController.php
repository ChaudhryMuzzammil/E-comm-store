<?php

namespace App\Http\Controllers;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\User;
use App\Mail\RequestApproved;
use App\Mail\RequestDenied;
use Mail;


class pendingusersController extends Controller
{
    public function GetallUsers(){

        $users = User::where('id', '>', 1)->paginate(10);
        return view('admin.all_users',compact('users'));

    } // End Method 
   public function UserDetails($id){

        $user = User::findOrFail($id);
        return view('admin.user_details',compact('user'));


    } // End Method 

    public function Approved($id){

        User::findOrFail($id)->update(['approved' => 1]);
        $email=User::where('id',$id)->value('email');
        Mail::to($email)->send(new RequestApproved());
         $notification = array(
                'message' => 'User approved',
                'alert-type' => 'success'
            );
    
            return redirect()->route('dashboard')->with($notification);
    
    } // End Method 

    public function Deleteuser($id){

       $user= User::find($id);
       $email=User::where('id',$id)->value('email');
       Mail::to($email)->send(new RequestDenied());
       sleep(10);
       $user->delete();

       $notification = array(
                'message' => 'User deleted',
                'alert-type' => 'success'
            );
    
            return redirect()->back()->with($notification);
    
    } // End Method 
        
        
        
}

