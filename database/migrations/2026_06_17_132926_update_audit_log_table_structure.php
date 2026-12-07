<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::table('audit_log', function (Blueprint $table) {
            // Add new columns
            if (!Schema::hasColumn('audit_log', 'Username')) {
                $table->string('Username')->nullable()->after('User_ID');
            }
            if (!Schema::hasColumn('audit_log', 'Module')) {
                $table->string('Module')->nullable()->after('Username');
            }
            if (!Schema::hasColumn('audit_log', 'Description')) {
                $table->text('Description')->nullable()->after('Action');
            }
            if (!Schema::hasColumn('audit_log', 'Status')) {
                $table->string('Status')->default('Success')->after('Description');
            }
        });
    }

    public function down()
    {
        Schema::table('audit_log', function (Blueprint $table) {
            $table->dropColumn(['Username', 'Module', 'Description', 'Status']);
        });
    }
};