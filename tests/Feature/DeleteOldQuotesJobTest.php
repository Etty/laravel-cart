<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;
use App\Jobs\DeleteOldQuotesJob;
use Tests\TestCase;

class DeleteOldQuotesJobTest extends TestCase
{
    use RefreshDatabase;

    /**
     * DeleteOldQuotesJob should remove quotes updated more than 30 days ago.
     */
    public function test_delete_old_quotes_job_deletes_old_quotes(): void
    {
        $now = Carbon::now();
        $threshold = $now->copy()->subDays(30);

        // Prepare 3 recent and 2 old quotes
        $rows = [];
        for ($i = 0; $i < 3; $i++) {
            $rows[] = [
                'is_active' => true,
                'order_id' => null,
                'created_at' => $now,
                'updated_at' => $now,
            ];
        }
        for ($i = 0; $i < 2; $i++) {
            // older than 30 days
            $rows[] = [
                'is_active' => true,
                'order_id' => null,
                'created_at' => $threshold->copy()->subDay(),
                'updated_at' => $threshold->copy()->subDay(),
            ];
        }

        DB::table('quotes')->insert($rows);

        // Ensure initial count is 5
        $this->assertDatabaseCount('quotes', 5);

        // Run the job
        (new DeleteOldQuotesJob())->handle();

        // After job runs, only the recent (3) quotes must remain
        $this->assertDatabaseCount('quotes', 3);

        // No quotes older than 30 days must remain
        $this->assertEquals(
            0,
            DB::table('quotes')->where('updated_at', '<', $threshold)->count()
        );
    }
}
