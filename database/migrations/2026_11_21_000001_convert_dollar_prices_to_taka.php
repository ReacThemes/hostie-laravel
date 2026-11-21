<?php

use App\Cms\Cms;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

/**
 * The site uses a single currency (BDT). Saved content that still has "$10" style
 * prices is rewritten to the Taka sign. Only "$" directly followed by a digit is changed.
 */
return new class extends Migration
{
    public function up(): void
    {
        DB::table('cms_sections')->orderBy('id')->each(function ($row) {
            $new = preg_replace('/\$(?=\d)/u', '৳', (string) $row->data);
            if ($new !== $row->data) {
                DB::table('cms_sections')->where('id', $row->id)->update(['data' => $new]);
            }
        });

        Cms::flush();
    }

    public function down(): void
    {
        // not reversible
    }
};
