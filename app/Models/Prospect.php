<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Carbon\Carbon;

class Prospect extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'name',
        'phone', 
        'email',
        'company',
        'subject',
        'message',
        'product_id',
        'product_name',
        'quantity',
        'unit',
        'source',
        'priority',
        'status',
        'follow_up_date',
        'assigned_to',
        'notes',
        'ip_address',
        'user_agent',
        'newsletter_subscription'
    ];

    protected $casts = [
        'follow_up_date' => 'datetime',
        'newsletter_subscription' => 'boolean',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
        'deleted_at' => 'datetime'
    ];

    // Relationships
    public function product()
    {
        return $this->belongsTo(Product::class);
    }

    public function assignedUser()
    {
        return $this->belongsTo(User::class, 'assigned_to');
    }

    // Scopes
    public function scopeRecent($query)
    {
        return $query->where('created_at', '>=', now()->subDays(7));
    }

    public function scopeHighPriority($query)
    {
        return $query->where('priority', 'high');
    }

    public function scopeByStatus($query, $status)
    {
        return $query->where('status', $status);
    }

    public function scopeNeedsFollowUp($query)
    {
        return $query->where('follow_up_date', '<=', now())
                    ->where('status', '!=', 'closed');
    }

    // Accessors
    public function getFormattedPhoneAttribute()
    {
        return preg_replace('/(\d{5})(\d{5})/', '$1 $2', $this->phone);
    }

    public function getStatusBadgeAttribute()
    {
        $statusClasses = [
            'new' => 'badge-primary',
            'contacted' => 'badge-info',
            'qualified' => 'badge-warning',
            'converted' => 'badge-success',
            'closed' => 'badge-secondary'
        ];

        return $statusClasses[$this->status] ?? 'badge-secondary';
    }

    public function getPriorityBadgeAttribute()
    {
        $priorityClasses = [
            'low' => 'badge-success',
            'medium' => 'badge-warning',
            'high' => 'badge-danger'
        ];

        return $priorityClasses[$this->priority] ?? 'badge-secondary';
    }

    // Mutators
    public function setPhoneAttribute($value)
    {
        // Clean phone number - remove spaces, dashes, and country code
        $cleaned = preg_replace('/[^\d]/', '', $value);
        if (strlen($cleaned) > 10) {
            $cleaned = substr($cleaned, -10); // Take last 10 digits
        }
        $this->attributes['phone'] = $cleaned;
    }

    // Methods
    public function markAsContacted()
    {
        $this->update(['status' => 'contacted']);
    }

    public function setFollowUp($date, $notes = null)
    {
        $this->update([
            'follow_up_date' => $date,
            'notes' => $notes ? $this->notes . "\n" . $notes : $this->notes
        ]);
    }

    public function addNote($note)
    {
        $timestamp = now()->format('Y-m-d H:i:s');
        $formattedNote = "[$timestamp] $note";
        
        $this->update([
            'notes' => $this->notes ? $this->notes . "\n" . $formattedNote : $formattedNote
        ]);
    }

    // Static methods
    public static function getStatusOptions()
    {
        return [
            'new' => 'New',
            'contacted' => 'Contacted',
            'qualified' => 'Qualified',
            'converted' => 'Converted',
            'closed' => 'Closed'
        ];
    }

    public static function getPriorityOptions()
    {
        return [
            'low' => 'Low',
            'medium' => 'Medium',
            'high' => 'High'
        ];
    }

    public static function getSourceOptions()
    {
        return [
            'website_contact' => 'Website Contact Form',
            'product_enquiry' => 'Product Enquiry Modal',
            'quick_enquiry' => 'Quick Enquiry',
            'phone_call' => 'Phone Call',
            'whatsapp' => 'WhatsApp',
            'email' => 'Email',
            'social_media' => 'Social Media',
            'referral' => 'Referral',
            'trade_show' => 'Trade Show',
            'other' => 'Other'
        ];
    }
}