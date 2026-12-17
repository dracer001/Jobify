<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreJobRequest;
use App\Http\Resources\JobResource;
use App\Models\Job;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\DB;

class JobController extends Controller
{
    public function store(StoreJobRequest $request): JsonResponse
    {
        $data = $request->validated();

        $job = DB::transaction(function () use ($request, $data): Job {
            $job = $request->user()->postedJobs()->create(Arr::except($data, ['skill_ids']));
            $job->skills()->sync($data['skill_ids']);

            return $job;
        });

        return JobResource::make($job->refresh()->load(['client', 'category', 'skills']))
            ->response()
            ->setStatusCode(201);
    }
}