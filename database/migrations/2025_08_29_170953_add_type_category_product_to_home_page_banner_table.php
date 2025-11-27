<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddTypeCategoryProductToHomePageBannerTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('home_page_banner', function (Blueprint $table) {
            $table->tinyInteger('type')->default(4)->after('id');       // applies_to (default 4)
            $table->unsignedBigInteger('category')->default(0)->after('type'); // category_id
            $table->unsignedBigInteger('product')->default(0)->after('category');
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
            $table->dropColumn(['type', 'category', 'product']);
        });
    }
}
