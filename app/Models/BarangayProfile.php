<?php

namespace App\Models;

use Database\Factories\BarangayProfileFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

/** Office details for one barangay, shown to residents beside its advisories. */
class BarangayProfile extends Model
{
    /** @use HasFactory<BarangayProfileFactory> */
    use HasFactory;

    protected $fillable = ['barangay', 'captain_name', 'contact_phone', 'contact_email', 'office_address', 'office_hours'];

    /** True once an official has filled in at least one contact detail. */
    public function hasContactDetails(): bool
    {
        return filled($this->contact_phone) || filled($this->contact_email) || filled($this->office_address) || filled($this->office_hours);
    }
}
