<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddProfileImageAndDescriptionToUsersTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up(){
    Schema::table('users', function (Blueprint $table) {
        // Ubah ->default(...) menjadi ->nullable()
        $table->string('profile_image', 2083)->nullable()->after('email');

        // Ini adalah perbaikan utamanya:
        // Ubah ->default('None') menjadi ->nullable()
        $table->text('description')->nullable()->after('profile_image');
    });
}

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('users', function (Blueprint $table) {
            // Drop the columns
            $table->dropColumn(['profile_image', 'description']);
        });
    }
}
