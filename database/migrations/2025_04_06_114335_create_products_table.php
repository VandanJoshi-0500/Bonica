<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('products', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('sku')->unique();
            $table->string('slug')->unique();
            $table->string('order_no');
            $table->integer('category_id')->nullable();
            $table->integer('collection_id')->nullable();
            $table->integer('occassion_id')->nullable();
            $table->integer('gender_id')->nullable();
            $table->integer('material_id')->nullable();
            $table->integer('purity_id')->nullable();
            $table->decimal('gross_weight', 10, 2);
            $table->decimal('gold_weight', 10, 2);
            $table->integer('no_of_diamond');
            $table->decimal('diamond_weight', 10, 2);
            $table->integer('no_of_stones');
            $table->decimal('stone_weight', 10, 2);
            $table->decimal('pendant_weight', 10, 2);
            $table->decimal('earring_weight', 10, 2);
            $table->string('diamond_cut');
            $table->string('diamond_clarity');
            $table->string('color');
            $table->string('meta_title')->nullable();
            $table->string('meta_description')->nullable();
            $table->string('keyword')->nullable();
            $table->text('long_description');
            $table->text('short_description')->nullable();
            $table->integer('image_type')->default(0)->nullable();
            $table->string('image1')->nullable();
            $table->string('image2')->nullable();
            $table->string('image3')->nullable();
            $table->string('image4')->nullable();
            $table->string('image5')->nullable();
            $table->integer('status')->default('1');
            $table->integer('active')->default('1');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('products');
    }
};
