<?php

namespace Database\Seeders;

use App\Models\Jobs;
use App\Models\Tag;
use Illuminate\Database\Eloquent\Factories\Sequence;
use Illuminate\Database\Seeder;

class JobsSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run (): void
    {
//
//        $tags = Tag::factory (3)->create ();
//
//        Jobs::factory (20)
//            ->hasAttached ($tags) // attach multiple tags to each job
//            ->create ();
        $tag = Tag::factory (3)->create ();
        Jobs::factory (20)->hasAttached ($tag)->create (new Sequence(
            [
                'featured' => false,
                'schedule' => "full time"
            ], [
                'featured' => true,
                'schedule' => "part time"
            ]
        ));
    }
}
