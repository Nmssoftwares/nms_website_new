<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (in_array(DB::getDriverName(), ['mysql', 'mariadb'], true)) {
            DB::statement('ALTER TABLE employees DROP FOREIGN KEY employees_team_category_id_foreign,
                ADD CONSTRAINT employees_team_category_restrict_fk FOREIGN KEY (team_category_id)
                REFERENCES team_categories (id) ON DELETE RESTRICT');

            return;
        }

        Schema::table('employees', function (Blueprint $table) {
            $table->dropForeign(['team_category_id']);
            $table->foreign('team_category_id')->references('id')->on('team_categories')->restrictOnDelete();
        });
    }

    public function down(): void
    {
        if (in_array(DB::getDriverName(), ['mysql', 'mariadb'], true)) {
            DB::statement('ALTER TABLE employees DROP FOREIGN KEY employees_team_category_restrict_fk,
                ADD CONSTRAINT employees_team_category_id_foreign FOREIGN KEY (team_category_id)
                REFERENCES team_categories (id) ON DELETE SET NULL');

            return;
        }

        Schema::table('employees', function (Blueprint $table) {
            $table->dropForeign(['team_category_id']);
            $table->foreign('team_category_id')->references('id')->on('team_categories')->nullOnDelete();
        });
    }
};
