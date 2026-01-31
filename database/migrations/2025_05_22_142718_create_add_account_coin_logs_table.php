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
    Schema::create('add_account_coin_logs', function (Blueprint $table) {
      $table->id();
      $table->string('username')->nullable();
      $table->integer('game_id')->nullable();
      $table->string('game_name')->nullable();
      $table->string('old_coin')->nullable();
      $table->string('new_coin')->nullable();
      $table->string('old_all_coin')->nullable();
      $table->string('new_all_coin')->nullable();
      $table->string('created_by')->nullable();
      $table->string('ip')->nullable();
      $table->timestamps();
    });
  }

  /**
   * Reverse the migrations.
   *
   * @return void
   */
  public function down()
  {
    Schema::dropIfExists('add_account_coin_logs');
  }
};
