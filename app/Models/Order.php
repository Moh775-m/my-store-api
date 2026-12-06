<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
class Order extends Model
{
    protected $fillable = ['customer_name','phone','total','items','status'];
    protected $casts = ['items' => 'array'];
}
