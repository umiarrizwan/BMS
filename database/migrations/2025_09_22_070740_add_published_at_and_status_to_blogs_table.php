<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
public function up()
{
    Schema::table('blogs', function (Blueprint $table) {
        $table->timestamp('published_at')->nullable()->after('updated_at');
        $table->enum('status', ['draft','scheduled','published'])->default('draft')->after('published_at');
    });
}

public function down()
{
    Schema::table('blogs', function (Blueprint $table) {
        $table->dropColumn(['published_at','status']);
    });
}
};
