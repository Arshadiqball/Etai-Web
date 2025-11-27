<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class RemoveHeadingAndBadgeFromHomePageBanner extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
         Schema::table('home_page_banner', function (Blueprint $table) {
            $table->dropColumn(['heading', 'badge']);
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
       Schema::table('home_page_banner', function (Blueprint $table) {
            $table->string('heading', 255);
            $table->string('badge', 100)->nullable();
        });
    }
}
