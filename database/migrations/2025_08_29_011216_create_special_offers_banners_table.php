<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateSpecialOffersBannersTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('special_offers_banners', function (Blueprint $table) {
            $table->id();
            $table->string('banner_title', 255);
            $table->string('heading', 255);
            $table->string('percentage_off', 50);
            
            $table->tinyInteger('active')->default(1)->comment('1 = Active, 0 = Inactive');
            $table->string('banner_image')->nullable();

            $table->tinyInteger('type')->default(4)->comment('1=service,2=category,3=product,4=default');
            $table->unsignedBigInteger('category')->default(0);
            $table->unsignedBigInteger('product')->default(0);
            $table->unsignedBigInteger('service')->default(0);

            $table->tinyInteger('banner_type')->default(0);
            $table->tinyInteger('activity')->default(0);
            $table->unsignedBigInteger('store')->default(0);

            $table->string('url')->nullable();
            $table->boolean('is_type_gift')->default(0);

            $table->unsignedBigInteger('created_by')->nullable();
            $table->unsignedBigInteger('updated_by')->nullable();

            $table->timestamps(); // created_at, updated_at
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('special_offers_banners');
    }
}
