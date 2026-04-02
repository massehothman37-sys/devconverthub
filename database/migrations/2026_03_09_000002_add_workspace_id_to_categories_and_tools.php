<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class AddWorkspaceIdToCategoriesAndTools extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('categories', function (Blueprint $table) {
            $table->foreignId('workspace_id')->nullable()->after('id')->constrained()->onDelete('cascade');
        });

        Schema::table('tools', function (Blueprint $table) {
            $table->foreignId('workspace_id')->nullable()->after('id')->constrained()->onDelete('cascade');
        });

        // Backfill existing records into a default workspace.
        if (Schema::hasTable('workspaces')) {
            $workspaceId = DB::table('workspaces')->insertGetId([
                'name' => 'Default Workspace',
                'slug' => 'default',
                'created_at' => now(),
                'updated_at' => now(),
            ]);

            DB::table('categories')->update(['workspace_id' => $workspaceId]);
            DB::table('tools')->update(['workspace_id' => $workspaceId]);
        }
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('tools', function (Blueprint $table) {
            $table->dropConstrainedForeignId('workspace_id');
        });

        Schema::table('categories', function (Blueprint $table) {
            $table->dropConstrainedForeignId('workspace_id');
        });
    }
}

