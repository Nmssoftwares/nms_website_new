<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    private const OFFNEXA_DESCRIPTION = 'An office management platform that connects attendance, leave, payroll, finance, inventory and helpdesk workflows. Companies can enable the modules they need and manage access by role. The interface supports English, Hindi and Gujarati.';

    private const OFFNEXA_MOBILE = ' We also developed the Offnexa mobile application.';

    public function up(): void
    {
        foreach (require database_path('data/live-portfolio.php') as $project) {
            if (DB::table('projects')->where('title', $project['title'])->doesntExist()) {
                DB::table('projects')->insert($project + ['created_at' => now(), 'updated_at' => now()]);
            }
        }

        $this->updateExisting(self::OFFNEXA_DESCRIPTION, self::OFFNEXA_DESCRIPTION . self::OFFNEXA_MOBILE, 2, 4);
    }

    public function down(): void
    {
        foreach (require database_path('data/live-portfolio.php') as $project) {
            DB::table('projects')->where($project)->delete();
        }

        $this->updateExisting(self::OFFNEXA_DESCRIPTION . self::OFFNEXA_MOBILE, self::OFFNEXA_DESCRIPTION, 4, 2);
    }

    private function updateExisting(string $oldDescription, string $newDescription, int $oldOrder, int $newOrder): void
    {
        DB::table('projects')->where('website_url', 'https://offnexa.com')
            ->where('description', $oldDescription)->update(['description' => $newDescription]);

        DB::table('projects')->where('website_url', 'https://omconstructionworks.in')
            ->where('image_path', 'projects/omconstruction.png')->where('sort_order', $oldOrder)
            ->update(['sort_order' => $newOrder]);
    }
};
