<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    private const DESCRIPTIONS = [
        'https://offnexa.com' => [
            'Offnexa brings HR, payroll, finance, inventory, visitors and helpdesk into one secure workspace. 24 connected modules (attendance, leave, payroll, recruitment, expense claims, invoicing, vendor payments, stock and assets, meeting rooms, CRM leads, BI reports) can be switched on per company. Role-based access for Super Admin, Company Admin and Employee, with the interface in English, Hindi and Gujarati.',
            'An office management platform that connects attendance, leave, payroll, finance, inventory and helpdesk workflows. Companies can enable the modules they need and manage access by role. The interface supports English, Hindi and Gujarati.',
        ],
        'https://omconstructionworks.in' => [
            'A lead-generating website for OM Construction, a Vadodara tile, kota stone, granite and epoxy flooring contractor serving clients since 2016. It includes service pages with quote requests, a filterable work gallery, a before/after comparison, client reviews, a flooring tips blog, FAQ and a WhatsApp enquiry form that sends leads straight to the owner.',
            'A website for a Vadodara tile, kota stone, granite and epoxy flooring contractor. Visitors can browse past work, compare before-and-after photos, and request a quote through WhatsApp.',
        ],
    ];

    public function up(): void
    {
        $this->updateDescriptions(0, 1);
    }

    public function down(): void
    {
        $this->updateDescriptions(1, 0);
    }

    private function updateDescriptions(int $from, int $to): void
    {
        foreach (self::DESCRIPTIONS as $url => $descriptions) {
            DB::table('projects')
                ->where('website_url', $url)
                ->where('description', $descriptions[$from])
                ->update(['description' => $descriptions[$to]]);
        }
    }
};
