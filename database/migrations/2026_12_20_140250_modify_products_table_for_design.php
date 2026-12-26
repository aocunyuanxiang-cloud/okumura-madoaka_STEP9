
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('products', function (Blueprint $table) {

            $table->foreignId('user_id')
                ->after('id')
                ->constrained('users');

            $table->foreignId('company_id')
                ->after('user_id')
                ->constrained('companies');

            $table->string('description', 255)->change();

            $table->string('img_path', 255)->after('description');

        });
    }

    public function down(): void
    {
        Schema::table('products', function (Blueprint $table) {

            $table->dropConstrainedForeignId('user_id');
            $table->dropConstrainedForeignId('company_id');

            $table->dropColumn('img_path');

            $table->text('description')->nullable()->change();

        });
    }
};
