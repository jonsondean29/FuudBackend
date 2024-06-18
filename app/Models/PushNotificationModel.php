<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PushNotificationModel extends Model
{
    protected $table = 'fuud_push_notification' ;
    protected $primaryKey =  'id' ;
    protected $fillable = ['msg_title' , 'msg_body' , 'user_type_selected' , 'users_id' , 'users_id' , 'added_by_super' ,'added_by','sent_ip_addr' ,'country'] ;

    use HasFactory;
}
