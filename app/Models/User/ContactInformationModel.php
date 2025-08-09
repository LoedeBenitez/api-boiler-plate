<?php

namespace App\Models\User;

use App\Models\User;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ContactInformationModel extends Model
{
    use HasFactory;

    protected $table = 'user_contact_informations';

    protected $fillable = [
        'user_id',
        'email',
        'phone_number',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
