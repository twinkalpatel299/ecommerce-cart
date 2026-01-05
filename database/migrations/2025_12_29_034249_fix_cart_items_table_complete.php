<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::table('cart_items', function (Blueprint $table) {
            // ✅ ALL missing columns add karo
            if (!Schema::hasColumn('cart_items', 'cart_id')) {
                $table->unsignedBigInteger('cart_id')->nullable()->after('id');
                $table->foreign('cart_id')->references('id')->on('carts')->onDelete('cascade');
            }
            
            if (!Schema::hasColumn('cart_items', 'product_id')) {
                $table->unsignedBigInteger('product_id')->nullable()->after('cart_id');
                $table->foreign('product_id')->references('id')->on('products')->onDelete('cascade');
            }
            
            if (!Schema::hasColumn('cart_items', 'quantity')) {
                $table->integer('quantity')->default(1)->after('product_id');
            }
        });
    }

    public function down()
    {
        Schema::table('cart_items', function (Blueprint $table) {
            $table->dropForeign(['cart_id']);
            $table->dropForeign(['product_id']);
            $table->dropColumn(['cart_id', 'product_id', 'quantity']);
        });
    }
};
