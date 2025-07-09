<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Foundation\Auth\SendsPasswordResetEmails;
use Illuminate\Http\Request; // Ensure Request is imported if you plan to add custom logic

/**
 * Class ForgotPasswordController
 * @package App\Http\Controllers\Auth
 *
 * This controller is responsible for handling password reset requests.
 * It uses Laravel's built-in `SendsPasswordResetEmails` trait to provide
 * the functionality for sending password reset links to users.
 */
class ForgotPasswordController extends Controller
{
    /*
    |--------------------------------------------------------------------------
    | Password Reset Controller
    |--------------------------------------------------------------------------
    |
    | This controller handles sending password reset links and
    | includes a trait to assist with this functionality. You're free to
    | explore this trait and override any methods you wish to tweak.
    |
    */

    use SendsPasswordResetEmails; // This trait provides the sendResetLinkEmail method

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

    // You can override methods from SendsPasswordResetEmails here if needed,
    // for example, to customize the response after sending the email.
    // public function sendResetLinkEmail(Request $request)
    // {
    //     // Custom logic before or after sending the email
    //     return $this->sendResetLinkEmail($request);
    // }
}
