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
        if (Schema::hasTable('news') && !Schema::hasColumn('news', 'category_id')) {
            Schema::table('news', function (Blueprint $table) {
                $table->uuid('category_id')->after('id')->nullable();
                $table->foreign('category_id')->references('id')->on('categories');
            });
        }
    }

   /**
    * Reverse the migrations.
    */
   public function down(): void
   {
       Schema::table('news', function (Blueprint $table) {
           $table->dropForeign(['category_id']);
           $table->dropColumn('category_id');
       });
   }
};
