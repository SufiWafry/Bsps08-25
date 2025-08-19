<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddMilkbankIdToOrderFormsTable extends Migration
{
    public function up()
    {
        Schema::table('order_forms', function (Blueprint $table) {
            $table->unsignedBigInteger('milkbank_id')->nullable();
            $table->foreign('milkbank_id')->references('id')->on('milk_bank')->onDelete('cascade');
        });
    }

    public function down()
    {
        Schema::table('order_forms', function (Blueprint $table) {
            $table->dropForeign(['milkbank_id']);
            $table->dropColumn('milkbank_id');
        });
    }
}

