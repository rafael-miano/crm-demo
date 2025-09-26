<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Customer extends Model
{
    protected $fillable = [
        // journal removed
        'email',
        'first_name',
        'business',
        'address_no',
        'address_suburb',
        'address_state',
        'address_postcode',
        // address_not_given retained in DB but not mass-filled
        'mailing_address',
        // mailing_same_as_above retained in DB but not mass-filled
        'level_of_support',
        'price',
        'custom_price',
        'personal_note',
        'authority_first_name',
        'authority_last_name',
        'landline',
        // no_landline retained in DB but not mass-filled
        'mobile',
        // no_mobile retained in DB but not mass-filled
        'website',
        'address_lookup',
        'mailing_same_as_above',
        'consent_token',
        'agreed',
    ];

    /**
     * Get the full authority name attribute
     */
    public function getAuthorityFullNameAttribute()
    {
        $firstName = $this->authority_first_name ?? '';
        $lastName = $this->authority_last_name ?? '';
        
        if (empty(trim($firstName)) && empty(trim($lastName))) {
            return '-';
        }
        
        return trim($firstName . ' ' . $lastName);
    }
}
