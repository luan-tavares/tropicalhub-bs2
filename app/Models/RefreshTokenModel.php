<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * @property-read int $id
 * @property int $hubspot_portal_id
 * @property string $refresh_token
 * @property string $domain
 */
class RefreshTokenModel extends Model
{
    const UPDATED_AT = null;

    protected $table = 'hubspot__refresh_token';

    protected $primaryKey = 'id';

    protected $casts = [];

    protected $fillable = [
        'hubspot_portal_id',
        'refresh_token',
        'domain',
    ];

    protected $hidden = [];
}
