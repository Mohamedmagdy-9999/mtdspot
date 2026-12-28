<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

/**
 * Lets the admin add a review that has a typed name instead of a user account.
 * Safe to run on an existing database: it only adds what is missing.
 */
class AllowReviewsAddedByAdmin extends Migration
{
    public function up()
    {
        // Older migrations only create the id and timestamps of this table
        $columns = [
            'user_id' => 'unsignedBigInteger', 'product_id' => 'unsignedBigInteger',
            'comment' => 'text', 'rate' => 'unsignedTinyInteger', 'reviewer_name' => 'string',
        ];

        foreach ($columns as $column => $type) {
            if (!Schema::hasColumn('comments', $column)) {
                Schema::table('comments', function (Blueprint $table) use ($column, $type) {
                    $table->{$type}($column)->nullable();
                });
            }
        }

        // A review added by the admin has no user. Only the NULL rule changes; the column type stays.
        if (DB::getDriverName() === 'mysql') {
            $userId = DB::selectOne("SHOW COLUMNS FROM comments WHERE Field = 'user_id'");

            if ($userId && $userId->Null === 'NO') {
                DB::statement("ALTER TABLE comments MODIFY user_id {$userId->Type} NULL");
            }
        }
    }

    public function down()
    {
        if (Schema::hasColumn('comments', 'reviewer_name')) {
            Schema::table('comments', function (Blueprint $table) {
                $table->dropColumn('reviewer_name');
            });
        }
    }
}
