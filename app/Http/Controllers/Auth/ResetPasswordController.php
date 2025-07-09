<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Foundation\Auth\ResetsPasswords;
use Illuminate\Http\Request; // Ensure Request is imported if you plan to add custom logic

/**
 * Class ResetPasswordController
 * @package App\Http\Controllers\Auth
 *
 * This controller is responsible for handling password reset requests after a user
 * has clicked the password reset link. It uses Laravel's built-in `ResetsPasswords`
 * trait to provide the functionality for resetting the user's password.
 */
class ResetPasswordController extends Controller
{
    /*
    |--------------------------------------------------------------------------
    | Password Reset Controller
    |--------------------------------------------------------------------------
    |
    | This controller handles the reset of the user's password and
    | includes a trait which assists in this behavior. You are free to
    | explore this trait and override any methods you wish to tweak.
    |
    */

    use ResetsPasswords; // This trait provides the reset method

    /**
     * Where to redirect users after resetting their password.
     *
     * @var string
     */
    protected $redirectTo = '/dashboard'; // You can change this to your desired redirect path

    /**
     * Create a new password controller instance.
     *
     * @return void
     */
    public function __construct()
    {
        // Apply the 'guest' middleware to prevent authenticated users from accessing
        // the password reset functionality.
        $this->middleware('guest');
    }

    // You can override methods from ResetsPasswords here if needed,
    // for example, to customize the response after resetting the password.
    // public function reset(Request $request)
    // {
    //     // Custom logic before or after resetting the password
    //     return $this->reset($request);
    // }
}

