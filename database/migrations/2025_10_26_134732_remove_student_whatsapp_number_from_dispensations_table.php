<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        // Perintah ini akan menghapus kolom 'student_whatsapp_number'
        Schema::table('dispensations', function (Blueprint $table) {
            $table->dropColumn('student_whatsapp_number');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        // Perintah ini akan mengembalikan kolomnya jika Anda melakukan rollback
        Schema::table('dispensations', function (Blueprint $table) {
            $table->string('student_whatsapp_number')->nullable()->after('student_class');
        });
    }
};
