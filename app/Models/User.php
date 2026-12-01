<?php

namespace App\Models;

use App\Casts\Ucfirst;
use App\Models\Branch\Branch;
use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Support\Facades\Hash;
use Spatie\Permission\Traits\HasRoles;

class User extends Authenticatable
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, HasRoles, Notifiable, SoftDeletes;

    protected string $field = 'field';

    protected string $header = 'header';

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'avatar',
        'name',
        'surname',
        'middleName',
        'phone',
        'comment',
        'birthday',
        'email',
        'branch_id',
        'password',
        'role_ids',
        'requires_password_change',
    ];

    protected $guarded = [];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var list<string>
     */
    protected $hidden = [
        'password',
        'remember_token',
        'email_verified_at',
    ];

    /**
     * Получить филиал, которому принадлежит пользователь.
     */
    public function branch(): BelongsTo
    {
        return $this->belongsTo(Branch::class, 'branch_id', 'id');
    }

    /**
     * Если значение не передано или пусто — используем дефолтное
     *
     * @param  $value
     */
    /*public function setPasswordAttribute($value): void
    {
        $default = config('auth.defaults.password', 'password');
        $hashed = Hash::make(empty($value) ? $default : $value);

        $this->attributes['password'] = $hashed;
        $this->syncOriginal('password'); // важно для сохранения
    }*/

    /**
     * Услуги, которые оказывает мастер, с индивидуальными ценами.
     */
    public function masterServices(): HasMany
    {
        return $this->hasMany(UserMasterService::class, 'user_id');
    }

    /**
     * Скидки, привязанные к этому мастеру.
     */
    public function discounts(): HasMany
    {
        return $this->hasMany(Discount::class, 'user_id');
    }

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            // 'password' => 'hashed',
            'created_at' => 'datetime:Y/m/d H:i',
            'birthday' => 'date:Y-m-d',
            'name' => Ucfirst::class,
            'middleName' => Ucfirst::class,
            'surname' => Ucfirst::class,
        ];
    }
}
