<?php
namespace App\Models;
use Illuminate\Foundation\Auth\User as Authenticatable; use Illuminate\Notifications\Notifiable;
class User extends Authenticatable { use Notifiable; protected $fillable=['name','name_kanji','name_kana','email','password','company_id']; protected $hidden=['password','remember_token']; protected $casts=['email_verified_at'=>'datetime']; public function company(){return $this->belongsTo(Company::class);} public function products(){return $this->hasMany(Product::class);} public function sales(){return $this->hasMany(Sale::class);} public function likes(){return $this->hasMany(Like::class);} }
