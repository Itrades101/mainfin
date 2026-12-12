<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddDateColumnToWithdrawalsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * The admin "Bulk Generate Transaction History" form writes the
     * admin-supplied date into a `date` column, but the original
     * create_withdrawals_table migration never declared that column,
     * so every generate-transaction call silently dropped it on save
     * while Eloquent still stamped `created_at` with `now()` — leaving
     * every row reading as "today" on the user dashboard.
     *
     * This migration back-fills the `date` column on the `withdrawals`
     * table so the value chosen in the admin form actually persists,
     * and seeds it with `created_at` so existing rows stay consistent.
     *
     * The migration is idempotent: if `date` already exists (re-run,
     * partially-applied environment), nothing is done.
     *
     * @return void
     */
    public function up()
    {
        if (!Schema::hasColumn('withdrawals', 'date')) {
            Schema::table('withdrawals', function (Blueprint $table) {
                $table->timestamp('date')
                    ->nullable()
                    ->after('updated_at');
            });

            // Back-fill existing rows so dashboard monthly stats
            // (ViewsController::dashboard -> whereMonth('date', ...))
            // keep working for legacy data.
            \Illuminate\Support\Facades\DB::statement(
                "UPDATE `withdrawals` SET `date` = `created_at` WHERE `date` IS NULL"
            );
        }
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        if (Schema::hasColumn('withdrawals', 'date')) {
            Schema::table('withdrawals', function (Blueprint $table) {
                $table->dropColumn('date');
            });
        }
    }
}
