<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class EnrollmentRequirement extends Model
{
    public const TYPES = [
        'freshmen' => [
            'label' => 'Freshmen',
            'heading' => 'Freshmen Requirements',
            'subtitle' => 'For incoming first-year students applying to NSC',
        ],
        'transferee' => [
            'label' => 'Transferee',
            'heading' => 'Transferee Requirements',
            'subtitle' => 'For students transferring to NSC from another college or university',
        ],
        'cross_enrollee' => [
            'label' => 'Cross-Enrollee',
            'heading' => 'Cross-Enrollee Requirements',
            'subtitle' => 'For students from another institution taking subjects at NSC',
        ],
        'returnee' => [
            'label' => 'Returning / Continuing',
            'heading' => 'Returning Student Requirements',
            'subtitle' => 'For previous NSC students resuming their studies',
        ],
    ];

    protected $fillable = [
        'student_type',
        'title',
        'description',
        'sort_order',
    ];
}
