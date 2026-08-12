<?php

namespace App\Http\Controllers;

use App\Services\SearchService;
use Illuminate\Http\Request;
use Illuminate\View\View;

class SearchController extends Controller
{
    public function __construct(
        protected SearchService $search
    ) {}

    public function index(Request $request): View
    {
        $query = $request->input('q', '');
        $type = $request->input('type');

        $results = $this->search->search($query, ['type' => $type]);

        return view('search.index', array_merge(
            ['query' => $query, 'type' => $type],
            $results
        ));
    }
}