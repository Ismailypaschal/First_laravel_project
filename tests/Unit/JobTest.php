<?php

namespace Tests\Unit;

use PHPUnit\Framework\TestCase;
use App\Models\Job;
use App\Models\Employer;
use Illuminate\Foundation\Testing\RefreshDatabase;

class JobTest extends TestCase
{

    use RefreshDatabase; // Automatically runs migrations and resets the database
    /**
     * A basic unit test example.
     */
    // public function test_example(): void
    // {
    //     $this->assertTrue(true);
    // }
    public function test_belongs_to_an_employer () {
        $employer = Employer::factory()->create();
        $job = Job::factory()->create([
            'employer_id' => $employer->id
        ]);
        dump($job->toArray()); // Debug the job
        $this->assertTrue($job->employer->is($employer));
    }
}
