<?php

namespace Database\Seeders;

use App\Cms\Cms;
use App\Models\CmsSection;
use Illuminate\Database\Seeder;

class CmsSeeder extends Seeder
{
    /** Write every template default into the database so the admin starts with the live content. */
    public function run(): void
    {
        foreach (Cms::pages() as $page) {
            foreach (array_keys(Cms::definition($page)['sections']) as $section) {
                // Never overwrite something an admin already edited.
                if (CmsSection::where(compact('page', 'section'))->exists()) {
                    continue;
                }
                Cms::save($page, $section, Cms::defaults($page, $section));
            }
        }
    }
}
