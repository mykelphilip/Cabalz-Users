<?php
namespace App\Models;

use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use App\Models\Transaction;
use Illuminate\Support\Facades\Crypt;


class User extends Authenticatable
{
    use HasFactory, Notifiable;

    // Fields that can be mass-assigned
    protected $fillable = [
        'name',
        'email',
        'password',
    ];

    // Hidden fields in JSON
    protected $hidden = [
        'password',
        'remember_token',
    ];

    // Casts
    protected $casts = [
        'email_verified_at' => 'datetime',
        'two_factor_secret' => 'encrypted',
    ];

    // Check if user is admin
    public function isAdmin()
    {
        return $this->role === 'admin';
    }

    //CHECKING TRABSACTION
    public function transactions()
{
    return $this->hasMany(Transaction::class);
}

// Check if user has made a deposit
public function hasDeposited()
{
    return $this->transactions()->where('status', 'success')->exists();
}

// Enable 2FA 
public function setTwoFactorSecretAttribute($value)
{
    $this->attributes['two_factor_secret'] = Crypt::encryptString($value);
}

public function getTwoFactorSecretAttribute($value)
{
    return $value ? Crypt::decryptString($value) : null;
}

public function enableTwoFactor()
{
    $this->update([
        'two_factor_enabled' => true
    ]);
}

public function disableTwoFactor()
{
    $this->update([
        'two_factor_enabled' => false,
        'two_factor_secret' => null,
    ]);
}

}