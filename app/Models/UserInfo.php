<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class UserInfo extends Model
{
    protected $table = 'tbl_user_info';
    protected $primaryKey = 'user_id';
    public $timestamps = false;
    protected $fillable = [
        'first_name',
        'last_name',
        'address',
        'date_of_birth',
        'gender',
        'company',
        'phone_number',
        'profile_picture_path',
        'thumbnail',
        'cover_image_path',
        'location',
        'province_id',
        'district_id',
        'commune_id',
        'village_id',
        'longitude',
        'latitude',
    ];

    // Relationships
    public function province()
    {
        return $this->belongsTo(Province::class, 'province_id', 'id_geography');
    }

    public function district()
    {
        return $this->belongsTo(District::class, 'district_id', 'id_geography');
    }

    public function commune()
    {
        return $this->belongsTo(Commune::class, 'commune_id', 'id_geography');
    }

    public function village()
    {
        return $this->belongsTo(Village::class, 'village_id', 'id_geography');
    }
}
