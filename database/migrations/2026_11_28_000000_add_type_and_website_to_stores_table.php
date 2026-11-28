<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::table('stores', function (Blueprint $table) {
            $table->string('type', 16)->default('shop')->after('slug')->index();
            $table->string('website')->nullable()->after('map_link');
            // An online shop has no street to stand on.
            $table->string('city')->nullable()->change();
            $table->string('address')->nullable()->change();
        });
    }

    public function down(): void
    {
        Schema::table('stores', function (Blueprint $table) {
            $table->dropIndex(['type']);
            $table->dropColumn(['type', 'website']);
        });
    }
};
