<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class Client extends Model
{
    use HasFactory;

    protected $fillable = [
        'name', 'email', 'contact'
    ];

    protected $keyType = 'string';
    public $incrementing = false;

    public static function booted() {
        static::creating(function ($model) {
            $model->id = Str::uuid();
        });
    }

    public function getClientById(string $id)
    {
        return self::query()->find($id);
    }

    public function getCustomerBySearch($search)
    {
        return self::query()
            ->select('id', 'name', 'contact')
            ->where('name', 'LIKE', '%'.$search['search'].'%')
            ->orWhere('contact', 'LIKE', '%'.$search['search'].'%')
            ->take(15)
            ->get();
    }

}
