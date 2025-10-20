<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Support\Facades\Hash;


class User extends Authenticatable
{
    /** @use HasFactory<\Database\Factories\UserFactory> */
    use HasFactory, Notifiable;

  protected $primaryKey = 'user_id';

  protected $fillable = ['name','email','dob','status'];

  public function getDobFormatedAttribute(){
    return date('d-M-Y',strtotime($this->dob));
  }
//   public getNameAttribute(){
//     return strtoupper($this->name);
//   }

  public function getStatusTextAttribute(){
    if($this->status == 1){
         return "Active";
        } else{
             return "Inactive";};
  }

  public function scopeActive($query){
    return $query->where('status',1);
  }

//   public function setDobAttribute($value){
//     return $this->attributes['dob'] = date('Y-M-d', strtotime($value));
//   }
//   public function setNameAttribute($value){
//     return $this->attributes['name'] = strtoupper($value);
//   }
  public function setPasswordAttribute($value){
    return $this->attributes['password'] = Hash::make($value);
  }

  protected $appends = ['dob_formated','status_text'];
}
