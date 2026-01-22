<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\SoftDeletes;
use App\Trait\HasQuery;
class UserCatalogue extends Model
{
    use SoftDeletes, HasQuery;

    protected $fillable = [
    'name',
    'canonical',
    'description',
    'user_id',
    'deleted_at'
    ];

    //BelongsToMany
    protected $relationable = [
        'users'
    ];

    public function creators(){
        return $this->belongsTo(User::class, 'user_id', 'id');
    }
    public function users(): BelongsToMany{
        return $this->belongsToMany(User::class, 'user_catalogue_user');
    }

    public function getRelationable(){
        return $this->relationable;
    }
}
