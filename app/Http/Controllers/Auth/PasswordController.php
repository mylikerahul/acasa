<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Foundation\Auth\ResetsPasswords;
use Illuminate\Http\Request;
use Illuminate\Mail\Message;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Password;
use Symfony\Component\HttpKernel\Exception\NotFoundHttpException;

class PasswordController extends Controller
{
    /*
    |--------------------------------------------------------------------------
    | Password Reset Controller
    |--------------------------------------------------------------------------
    |
    | This controller is responsible for handling password reset requests
    | and uses a simple trait to include this behavior. You're free to
    | explore this trait and override any methods you wish to tweak.
    |
    */

    use ResetsPasswords;

    /**
     * Create a new password controller instance.
     *
     * @return void
     */
    public function __construct()
    {
        $this->middleware('guest');
    }
    
    public function getEmail()
    {
        return view('pages.forgot_password');
    }
    
    public function postEmail(Request $request){       
		if(getcong('recaptcha')==1){  	
		  $this->validate($request, ['email' => 'required|email', 'term'=>'required', 'g-recaptcha-response' => 'required|captcha']);
		}else{
			$this->validate($request, ['email' => 'required|email', 'term'=>'required']);
		}
       $response = Password::sendResetLink($request->only('email'), function (Message $message) {
           $message->subject('Your Password Reset Link');
		   $message->sender(getcong('site_email'));  	
       });
 
       
       switch ($response) {
           case Password::RESET_LINK_SENT:
               \Session::flash('flash_message', 'As per your request to change password, we have sent you the link to reset it.');
               return redirect()->back();

           case Password::INVALID_USER:
               return redirect()->back()->withErrors(['email' => trans($response)]);
       }
   }
   /**
     * Display the password reset view for the given token.
     *
     * @param  string  $token
     * @return \Illuminate\Http\Response
     */
    public function getReset($token = null)
    {
        if (is_null($token)) {
            throw new NotFoundHttpException;
        }

        return view('pages.reset_password')->with('token', $token);
    }
    
    /**
     * Reset the given user's password.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function postReset(Request $request)
    {
		//|regex:/^.*(?=.{3,})(?=.*[a-zA-Z])(?=.*[0-9])(?=.*[\d\x])(?=.*[!$#%]).*$/
        if(getcong('recaptcha')==1){  	
		//, at least one lowercase, at least one uppercase, at least one digit and must contain a special character
		  $this->validate($request, ['token' => 'required','email' => 'required|email', 'term'=>'required', 
		'password' => 'required|confirmed|min:8',
		  'g-recaptcha-response' => 'required|captcha'], ['password.regex'=>'Password must be at least 8 characters in length.']);
		}else{
			//|regex:/^.*(?=.{3,})(?=.*[a-zA-Z])(?=.*[0-9])(?=.*[\d\x])(?=.*[!$#%]).*$/
			$this->validate($request, ['token' => 'required',
			'password' => 'required|confirmed|min:8',
			'email' => 'required|email', 'term'=>'required'], ['password.regex'=>'Password must be at least 8 characters in length.']);
		}

        $credentials = $request->only(
            'email', 'password', 'password_confirmation', 'token'
        );

        $response = Password::reset($credentials, function ($user, $password) {
            $this->resetPassword($user, $password);
        });

        switch ($response) {
            case Password::PASSWORD_RESET:
                \Session::flash('success.message',  trans($response));
                return redirect('/login');

            default:
                \Session::flash('error.message',  trans($response));
                return redirect()->back()
                    ->withInput($request->only('email'));
        }
    }
    
    /**
     * Reset the given user's password.
     *
     * @param  \Illuminate\Contracts\Auth\CanResetPassword  $user
     * @param  string  $password
     * @return void
     */
    protected function resetPassword($user, $password)
    {
        $user->password = bcrypt($password);

        $user->save();
        
        //Auth::login($user);
        Auth::logout();
        \Session::flash('flash_message', 'New Password Updated');

        return redirect('/login');
    }
}