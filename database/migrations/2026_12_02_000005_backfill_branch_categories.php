<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        $branchesByCategory = [
            'PNS' => ['PNS', 'CPNS', 'PPPK'],
            'TNI' => ['TNI AD', 'TNI AL', 'TNI AU'],
        ];

        foreach ($branchesByCategory as $category => $branches) {
            $categoryId = DB::table('categories')->where('name', $category)->value('id');

            if ($categoryId !== null) {
                DB::table('branches')->whereNull('category_id')->whereIn('name', $branches)
                    ->update(['category_id' => $categoryId]);
            }
        }
    }

    public function down(): void
    {
        // Preserve category assignments because they may have been confirmed or edited since the backfill.
    }
};
