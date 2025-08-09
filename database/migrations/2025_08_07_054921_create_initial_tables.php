<?php

use App\Helpers\SchemaHelper;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('user_personal_informations', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('user_id');
            $table->string('first_name');
            $table->string('middle_name')->nullable();
            $table->string('last_name');
            $table->date('date_of_birth')->nullable();
            $table->integer('age');
            $table->string('gender')->nullable();
            $table->string('address');

            SchemaHelper::addCommonColumns($table);
            $table->foreign('user_id')->references('id')->on('users')->onDelete('cascade');
        });

        Schema::create('user_contact_informations', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('user_id');
            $table->string('email')->unique();
            $table->string('phone_number')->nullable();

            SchemaHelper::addCommonColumns($table);
            $table->foreign('user_id')->references('id')->on('users')->onDelete('cascade');
        });

        Schema::create('role_permissions', function (Blueprint $table) {
            $table->id();
            $table->string('code');
            $table->string('name');

            SchemaHelper::addCommonColumns($table);
        });

        Schema::table('users', function (Blueprint $table) {
            $table->unsignedBigInteger('role_permission_id')->nullable();
        });

        Schema::create('access_modules', function (Blueprint $table) {
            $table->id();
            $table->text('role_permission_ids');
            $table->string('code');
            $table->string('name');
            $table->longText('is_enabled')->nullable();
            $table->longText('allow_create')->nullable();
            $table->longText('allow_view')->nullable();
            $table->longText('allow_update')->nullable();
            $table->longText('allow_delete')->nullable();

            SchemaHelper::addCommonColumns($table);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('role_permissions');
        Schema::dropIfExists('access_modules');
        Schema::dropIfExists('user_contact_informations');
        Schema::dropIfExists('user_personal_informations');

        Schema::table('users', function (Blueprint $table) {
            $table->dropForeign(['role_permission_id']);
            $table->dropColumn('role_permission_id');
        });
    }
};
