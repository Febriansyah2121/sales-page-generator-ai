<?php
// database/migrations/2025_01_01_000000_create_sales_pages_table.php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void {
        Schema::create('sales_pages', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->onDelete('cascade');

            // Raw product input
            $table->string('product_name');
            $table->text('description');
            $table->json('key_features');          // array
            $table->string('target_audience');
            $table->string('price');
            $table->text('unique_selling_points');

            // AI generated fields
            $table->string('headline');
            $table->string('subheadline');
            $table->text('generated_description');
            $table->json('benefits');               // array
            $table->json('features_breakdown');     // array
            $table->string('social_proof_placeholder');
            $table->string('pricing_display');
            $table->string('cta_text');

            $table->string('template')->default('classic');  // template choice
            $table->timestamps();
        });
    }

    public function down(): void {
        Schema::dropIfExists('sales_pages');
    }
};