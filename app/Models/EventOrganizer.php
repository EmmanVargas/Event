<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use App\Models\EventOrganizerStaff;
use App\Models\User;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Carbon\Carbon;
use Spatie\Permission\Traits\HasRoles;
use Illuminate\Foundation\Auth\User as Authenticatable;

class EventOrganizer extends Model
{
    /** @use HasFactory<\Database\Factories\EventOrganizerFactory> */
    use HasFactory, HasRoles;
    // protected $table = "eventorganizers";

    protected $fillable = [
        'gender', 'name',
        'contact_number',
        'company_name'

    ];



    public function eventorgstaff(): HasMany
    {

        return $this->hasMany(EventOrganizerStaff::class, 'eventorganizer_id');
    }


    public function users(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }
}
