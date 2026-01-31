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
    Schema::table('update_account_logs', function (Blueprint $table) {
      $table->string('old_password2')->nullable()->after('new_password');
      $table->string('new_password2')->nullable()->after('old_password2');
    });
  }

  /**
   * Reverse the migrations.
   *
   * @return void
   */
  public function down()
  {
    Schema::table('update_account_logs', function (Blueprint $table) {
      $table->dropColumn('old_password2');
      $table->dropColumn('new_password2');
    });
  }
};
