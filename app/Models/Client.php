<?php

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class Client extends Model
{
    use HasFactory;

    /*
    |--------------------------------------------------------------
    | FILLABLE
    |--------------------------------------------------------------
    */
    protected $fillable = [
        'first_name', 'middle_name', 'last_name',
        'birthdate', 'gender', 'civil_status',
        'religion', 'nationality',

        'occupation', 'monthly_income', 'education',
        'employment_status', 'sector', 'household_size',

        'contact_number', 'email', 'address',

        'head_of_family', 'relationship', 'family_income',

        'assistance_type', 'case_description',

        'is_pwd', 'is_senior', 'is_pregnant',
        'is_solo_parent', 'is_4ps', 'is_indigenous',

        'uuid',
    ];

    /*
    |--------------------------------------------------------------
    | CASTS
    |--------------------------------------------------------------
    */
    protected $casts = [
        'birthdate' => 'date',
        'monthly_income' => 'float',
        'family_income' => 'float',
        'household_size' => 'integer',

        'is_pwd' => 'boolean',
        'is_senior' => 'boolean',
        'is_pregnant' => 'boolean',
        'is_solo_parent' => 'boolean',
        'is_4ps' => 'boolean',
        'is_indigenous' => 'boolean',
    ];

    /*
    |--------------------------------------------------------------
    | FULL NAME
    |--------------------------------------------------------------
    */
    public function getFullNameAttribute(): string
    {
        return trim(collect([
            $this->first_name,
            $this->middle_name,
            $this->last_name,
        ])->filter()->implode(' '));
    }

    /*
    |--------------------------------------------------------------
    | AGE
    |--------------------------------------------------------------
    */
    public function getAgeAttribute(): ?int
    {
        return $this->birthdate
            ? Carbon::parse($this->birthdate)->age
            : null;
    }

    /*
    |--------------------------------------------------------------
    | AGE GROUP (ONLY SOURCE OF AGE CLASSIFICATION)
    |--------------------------------------------------------------
    */
    public function getAgeGroupAttribute(): ?string
    {
        if (is_null($this->age)) {
            return null;
        }

        return match (true) {
            $this->age < 18 => 'Youth',
            $this->age < 60 => 'Adult',
            default => 'Senior Citizen',
        };
    }

    /*
    |--------------------------------------------------------------
    | TAGS (FIXED: NO DUPLICATION)
    |--------------------------------------------------------------
    */
    public function getTagsAttribute(): array
    {
        $tags = [];

        // AGE GROUP (ONLY ONE SOURCE)
        if ($this->age_group) {
            $tags[] = $this->age_group;
        }

        // SPECIAL FLAGS
        if ($this->is_pwd) {
            $tags[] = 'PWD';
        }

        if ($this->is_pregnant) {
            $tags[] = 'Pregnant';
        }

        if ($this->is_solo_parent) {
            $tags[] = 'Solo Parent';
        }

        if ($this->is_4ps) {
            $tags[] = '4Ps';
        }

        if ($this->is_indigenous) {
            $tags[] = 'Indigenous';
        }

        return array_values(array_unique($tags));
    }

    /*
    |--------------------------------------------------------------
    | CATEGORY OUTPUT
    |--------------------------------------------------------------
    */
    public function getCategoryAttribute(): string
    {
        return implode(', ', $this->tags ?: []);
    }

    /*
    |--------------------------------------------------------------
    | UUID
    |--------------------------------------------------------------
    */
    protected static function boot()
    {
        parent::boot();

        static::creating(function ($client) {
            if (empty($client->uuid)) {
                $client->uuid = (string) Str::uuid();
            }
        });
    }
}
