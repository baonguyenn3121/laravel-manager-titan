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
    Schema::create('update_account_logs', function (Blueprint $table) {
      $table->id();
      $table->string('username')->nullable();
      $table->string('old_password')->nullable();
      $table->string('new_password')->nullable();
      $table->string('old_email')->nullable();
      $table->string('new_email')->nullable();
      $table->string('old_phone')->nullable();
      $table->string('new_phone')->nullable();
      $table->date('old_birthday')->nullable();
      $table->date('new_birthday')->nullable();
      $table->string('old_gender')->nullable();
      $table->string('new_gender')->nullable();
      $table->string('old_fullname')->nullable();
      $table->string('new_fullname')->nullable();
      $table->string('old_cccd_id')->nullable();
      $table->string('new_cccd_id')->nullable();
      $table->date('old_cccd_date')->nullable();
      $table->date('new_cccd_date')->nullable();
      $table->string('old_cccd_place')->nullable();
      $table->string('new_cccd_place')->nullable();
      $table->string('old_address')->nullable();
      $table->string('new_address')->nullable();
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
    Schema::dropIfExists('update_account_logs');
  }
};
