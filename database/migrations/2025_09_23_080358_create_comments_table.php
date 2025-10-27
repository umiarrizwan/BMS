<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
 public function up()
{
   Schema::create('comments', function (Blueprint $table) {
    $table->id();
    $table->unsignedBigInteger('blog_id'); // links to blogs table
    $table->unsignedBigInteger('user_id')->nullable(); // optional
    $table->text('content');
    $table->boolean('approved')->default(false);
    $table->timestamps();

    $table->foreign('blog_id')->references('id')->on('blogs')->onDelete('cascade');
    $table->foreign('user_id')->references('id')->on('users')->onDelete('set null');
});
}
    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('comments');
    }
};
