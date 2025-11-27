<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddVendorFlagsToVendorDetailsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('vendor_details', function (Blueprint $table) {
             $table->integer('artisan_flag')->default(0)->after('featured_flag');
            $table->integer('local_market_flag')->default(0)->after('artisan_flag');
            $table->integer('show_in_home_flag')->default(0)->after('local_market_flag');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('vendor_details', function (Blueprint $table) {
            $table->dropColumn(['artisan_flag', 'local_market_flag', 'show_in_home_flag']);
        });
    }
}
