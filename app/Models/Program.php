<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Support\Str;

class Program extends Model
{
    protected $fillable = [
        'code',
        'title',
        'description',
        'image_path',
    ];

    protected static function booted(): void
    {
        static::created(function (Program $program): void {
            $program->ensureProgramDetail();
        });
    }

    public function programDetail(): HasOne
    {
        return $this->hasOne(ProgramDetail::class);
    }

    public function courseGuideOptions(): BelongsToMany
    {
        return $this->belongsToMany(CourseGuideOption::class);
    }

    public function isUnitEarnerProgram(): bool
    {
        return mb_strtolower(trim($this->code)) === 'ptcp'
            || str_contains(mb_strtolower($this->title), 'ptcp');
    }

    public function ensureProgramDetail(): ProgramDetail
    {
        $detail = $this->programDetail()->firstOrCreate([], [
            'slug' => Str::slug($this->code ?: $this->title),
            'code' => strtoupper($this->code),
            'title' => $this->title,
            'banner_subtitle' => $this->description,
            'banner_image' => $this->image_path ?: 'images/nsc-people.jpg',
            'overview' => $this->description ?: 'Program information is being prepared by Northern Samar Colleges.',
            'majors_callout_title' => 'Northern Samar Colleges (NSC) offers the following majors and specializations:',
            'majors' => [],
            'program_faqs' => [],
            'updates' => [],
        ]);

        $this->setRelation('programDetail', $detail);

        return $detail;
    }
}
