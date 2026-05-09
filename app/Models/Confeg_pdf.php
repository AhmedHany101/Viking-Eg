<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Confeg_pdf extends Model
{
    use HasFactory;
    
    protected $fillable = [
        'user_id',
        'file_path',
        'phone',
        'city',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
