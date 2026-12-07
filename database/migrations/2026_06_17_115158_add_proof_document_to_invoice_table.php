<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::table('invoice', function (Blueprint $table) {
            if (!Schema::hasColumn('invoice', 'Proof_Document_Path')) {
                $table->string('Proof_Document_Path')->nullable()->after('Reason');
            }
            if (!Schema::hasColumn('invoice', 'Paid_At')) {
                $table->timestamp('Paid_At')->nullable()->after('Created_At');
            }
        });
    }

    public function down()
    {
        Schema::table('invoice', function (Blueprint $table) {
            $table->dropColumn('Proof_Document_Path');
            $table->dropColumn('Paid_At');
        });
    }
};