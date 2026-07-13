<?php
namespace App\Http\Controllers\Profile;

use Illuminate\Support\Facades\DB;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use PragmaRX\Google2FA\Google2FA;
use Illuminate\Support\Facades\Session;
use SimpleSoftwareIO\QrCode\Facades\QrCode;
use App\Models\User;

class TwoFactorController extends Controller
{
    public function generate()
    {
        $user = Auth::user();

        $google2fa = new Google2FA();

        // Only generate a secret if user doesn't already have one
        if (!$user->two_factor_secret) {
            $secret = $google2fa->generateSecretKey();
            $user->two_factor_secret = $secret;
            $user->save();
        } else {
            $secret = $user->two_factor_secret;
        }

        $otpUrl = $google2fa->getQRCodeUrl(
            config('app.name'),
            $user->email,
            $secret
        );

        $qrCode = QrCode::size(250)->generate($otpUrl);

        return view('dashboard.2fasetup', compact('qrCode', 'secret'));
    }

    public function enable(Request $request)
    {
        $request->validate([
            'code' => 'required'
        ]);

        $user = Auth::user();
        $google2fa = new Google2FA();


        $valid = $google2fa->verifykey(
            $user->two_factor_secret,
            $request->code
        );

        if (!$valid) {
            return redirect()->route('2fa.generate')->withErrors(['code' => 'Invalid verification code']);
        }

        // Mark user as 2FA enabled
        $user->two_factor_enabled = true;
        $user->save();


        return redirect()->route('2fa.generate')->with('success', '2FA enabled successfully');
    }

    public function disable(Request $request)
{
    $user = Auth::user();

    DB::table('users')
        ->where('id', $user->id)
        ->update([
            'two_factor_secret' => null,
            'two_factor_enabled' => false,
        ]);

    return back()->with('success', '2FA disabled');
}

    public function show2faForm()
    {

        // Ensure we have a user ID in session
        if (!Session::has('2fa:user:id')) {
            return redirect()->route('login')->withErrors(['email' => 'Please login first']);
        }

        return view('auth.2fa');
    }

    public function verify2fa(Request $request)
    {
        $request->validate([
            'code' => 'required|digits:6'
        ]);

        $userId = Session::get('2fa:user:id');
        $user = User::find($userId);

        if (!$user) {
            return redirect()->route('login')->withErrors(['email' => 'User not found']);
        }

        $google2fa = new Google2FA();

        if ($google2fa->verifyKey($user->two_factor_secret, $request->code)) {
            // Successful verification
            Auth::login($user);
            Session::forget('2fa:user:id'); // Remove temp session

            return redirect()->intended('/dashboard');
        }
            return redirect()->route('2fa.form')->withErrors(['code' => 'Invalid Authentication Code']);

    
    }

     public function showLogin2fa()
    {
        return view('auth.2fa');
    }
}