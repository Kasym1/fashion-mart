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
        // @review: Чисто мое предпочтение. Создавать смежную таблицу в одной миграции с созданием таблицы, с которой связвают
        Schema::create('product_tag', function (Blueprint $table) {
            // @review: Зачем id? Обычно не указывают
            $table->id();
            
            // @review: Все что ниже можно написать 2 строками (не считая timestamps())
            //          $table->foreignIdFor(Product::class)->constrained();
            //          $table->foreignIdFor(Tag::class)->constrained();
            $table->unsignedBigInteger('product_id');
            $table->unsignedBigInteger('tag_id');

            $table->index('product_id', 'product_tag_product_idx');
            $table->index('tag_id', 'product_tag_tag_idx');

            $table->foreign('product_id', 'product_tag_product_fk')->on('products')->references('id');
            $table->foreign('tag_id', 'product_tag_tag_fk')->on('tags')->references('id');

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('product_tag');
    }
};
