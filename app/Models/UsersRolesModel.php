<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class UsersRolesModel extends Model
{
    protected $table = "fuud_user_roles" ;
    protected $primaryKey = "id" ;
    protected $fillable = ['type'] ;
    use HasFactory;
}