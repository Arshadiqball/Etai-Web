<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class RemovePercentageOffFromGiftSectionsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
         Schema::table('gift_sections', function (Blueprint $table) {
            $table->dropColumn('percentage_off');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('gift_sections', function (Blueprint $table) {
            $table->string('percentage_off')->nullable();
        });
    }
}
