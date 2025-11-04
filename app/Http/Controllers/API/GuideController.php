<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use App\Http\Resources\API\GuideResource;
use App\Models\Guide;
use App\Filters\API\GuideFilter;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;

class GuideController extends Controller
{
    /**
     * Display a listing of active guides with optional filters.
     *
     * @param Request $request
     * @param GuideFilter $filter
     * @return AnonymousResourceCollection
     */
    public function index(Request $request, GuideFilter $filter) : AnonymousResourceCollection
    {
        $guides = $filter->apply(Guide::query(), $request)->get();

        return GuideResource::collection($guides);
    }
}
