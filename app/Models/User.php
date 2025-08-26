<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use App\Models\GoldPurchase;

/**
 * Class User
 *
 * @property float $wallet_balance
 * @property float $gold_mg
 * @property-read array{value: float, unit: string} $gold_formatted
 *
 * @method static \Illuminate\Database\Eloquent\Builder|User query()
 * @method static User|null find($id, $columns = ['*'])
 */
class User extends Authenticatable
{
    use HasFactory, Notifiable;

    /**
     * @var array<int, string>
     */
    protected $fillable = [
        'name',
        'email',
        'password',
        'wallet_balance', // موجودی کیف پول
        'gold_mg',        // مقدار طلا به میلی‌گرم
    ];

    /**
     * @var array<int, string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * @var array<string, string>
     */
    protected $casts = [
        'email_verified_at' => 'datetime',
        'password' => 'hashed',
    ];

    /**
     * Accessor برای تبدیل میلی‌گرم به گرم یا کیلوگرم
     *
     * @return array{value: float, unit: string}
     */
    public function getGoldFormattedAttribute(): array
    {
        $mg = $this->gold_mg ?? 0;

        if ($mg >= 1_000_000) { // بیش از 1 کیلوگرم
            $value = $mg / 1_000_000;
            $unit = 'کیلوگرم';
        } else {
            $value = $mg / 1000;
            $unit = 'گرم';
        }

        return [
            'value' => $value,
            'unit'  => $unit,
        ];
    }

    /**
     * رابطه یک به چند با GoldPurchase
     *
     * @return \Illuminate\Database\Eloquent\Relations\HasMany<\App\Models\GoldPurchase>
     */
    public function goldPurchases()
    {
        return $this->hasMany(GoldPurchase::class, 'user_id', 'id');
    }

    /**
     * افزایش یا کاهش موجودی کیف پول
     */
    public function adjustWallet(float $amount): void
    {
        $this->wallet_balance += $amount;
        $this->save(); // Intelephense دیگه خطا نمی‌ده
    }

    /**
     * افزایش یا کاهش طلا (میلی‌گرم)
     */
    public function adjustGold(float $mgAmount): void
    {
        $this->gold_mg += $mgAmount;
        $this->save(); // Intelephense دیگه خطا نمی‌ده
    }
}
