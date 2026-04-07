<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('products', function (Blueprint $table) {

            $table->unsignedBigInteger('client_id')->nullable()->after('id');
            $table->foreign('client_id')->references('id')->on('clients')->onDelete('set null');

            // @review: В миграции 2026_04_07_041931_add_deleted_at_to_products_table уже добавляли sofrDeletes()
            //          поэтому тут при миграции ошибка. Вы точно запускали миграцию?
//            $table->softDeletes();
        });
    }

    public function down(): void
    {
        // @review: Когда удаляются колонки лучше проверить его наличии Schema::hasColumn()
        Schema::table('products', function (Blueprint $table) {
            $table->dropForeign(['client_id']);
            $table->dropColumn('client_id');
            $table->dropColumn('deleted_at');
        });
    }
};
