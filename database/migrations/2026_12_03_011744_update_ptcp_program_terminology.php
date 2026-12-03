<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        $legacyCopy = 'Professional teaching coursework offered through the PTCP unit earner program.';
        $updatedCopy = 'Professional Teaching Certificate Program (PTCP) coursework offered by Northern Samar Colleges (NSC).';

        DB::table('programs')
            ->where('code', 'PTCP')
            ->where('description', $legacyCopy)
            ->update(['description' => $updatedCopy]);

        DB::table('program_details')
            ->where('code', 'PTCP')
            ->where('banner_subtitle', $legacyCopy)
            ->update(['banner_subtitle' => $updatedCopy]);

        DB::table('program_details')
            ->where('code', 'PTCP')
            ->where('overview', $legacyCopy)
            ->update(['overview' => $updatedCopy]);
    }

    public function down(): void
    {
        $legacyCopy = 'Professional teaching coursework offered through the PTCP unit earner program.';
        $updatedCopy = 'Professional Teaching Certificate Program (PTCP) coursework offered by Northern Samar Colleges (NSC).';

        DB::table('programs')
            ->where('code', 'PTCP')
            ->where('description', $updatedCopy)
            ->update(['description' => $legacyCopy]);

        DB::table('program_details')
            ->where('code', 'PTCP')
            ->where('banner_subtitle', $updatedCopy)
            ->update(['banner_subtitle' => $legacyCopy]);

        DB::table('program_details')
            ->where('code', 'PTCP')
            ->where('overview', $updatedCopy)
            ->update(['overview' => $legacyCopy]);
    }
};
