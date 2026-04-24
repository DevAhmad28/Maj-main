<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddFeatureTitleArToProductProductFeatureTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('product_product_feature', function (Blueprint $table) {
            $table->string('feature_title_ar')->nullable()->after('feature_title');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('product_product_feature', function (Blueprint $table) {
            $table->dropColumn('feature_title_ar');
        });
    }
}
