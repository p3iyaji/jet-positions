<?php

use App\Models\Employer;
use App\Models\Job;

test('it belongs to an Employer', function () {
    //arrange
    $employer = Employer::factory()->create();
    $job = Job::factory()->create([
        'employer_id' => $employer->id
    ]);

    //act and assert
    expect($job->employer->is($employer))->toBeTrue();
});

it('job can have tags', function () {
    $job = Job::factory()->create();

    $job->tag('Frontend');

    expect($job->tags)->toHaveCount(1);
});
