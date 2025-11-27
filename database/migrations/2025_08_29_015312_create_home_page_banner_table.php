<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateHomePageBannerTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('home_page_banner', function (Blueprint $table) {
            $table->id();
            $table->string('title', 255);
            $table->string('heading', 255);
            $table->string('badge', 100)->nullable();
            $table->tinyInteger('active')->default(1)->comment('1 = Active, 0 = Inactive');
            $table->string('banner_image')->nullable();
            $table->unsignedBigInteger('created_by')->nullable();
             $table->unsignedBigInteger('updated_by')->nullable();
            $table->timestamps(); // created_at & updated_at
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('home_page_banner');
    }
}
