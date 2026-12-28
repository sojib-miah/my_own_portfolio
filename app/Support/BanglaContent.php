<?php

namespace App\Support;

use App\Models\Experience;
use App\Models\Profile;
use App\Models\Project;
use App\Models\Skill;

/**
 * Adds the Bangla that ships with the site (database/data/bn.json, English => Bangla)
 * wherever the English text is unchanged and no Bangla has been written yet.
 */
class BanglaContent
{
    public static function fill(): void
    {
        $bangla = json_decode(file_get_contents(database_path('data/bn.json')), true);

        foreach ([Profile::class, Project::class, Experience::class, Skill::class] as $model) {
            foreach ($model::all() as $item) {
                $texts = $item->bn ?? [];

                foreach ($model::BANGLA as $field) {
                    $english = $item->$field;

                    if (! $english || ! empty($texts[$field])) {
                        continue;
                    }

                    if (is_array($english)) {
                        $lines = array_map(fn ($line) => $bangla[$line] ?? $line, $english);
                        $lines === $english || $texts[$field] = $lines;
                    } elseif (isset($bangla[$english])) {
                        $texts[$field] = $bangla[$english];
                    }
                }

                $item->bn = $texts ?: null;
                $item->isDirty('bn') && $item->save();
            }
        }
    }
}
