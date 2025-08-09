<?php

namespace App\Models\User;

use App\Models\User;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PersonalInformationModel extends Model
{
    use HasFactory;

    protected $table = 'user_personal_informations';

    protected $appends = ['gender_label'];
    protected $fillable = [
        'user_id',
        'first_name',
        'middle_name',
        'last_name',
        'date_of_birth',
        'age',
        'gender',
        'address',
    ];

    // Relationships
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function getGenderLabelAttribute()
    {
        $genderLabels = ['Male', 'Female', 'Rather not say'];
        return $genderLabels[$this->gender] ?? 'Other';
    }
}
