<?php

namespace App\Core\Bank\Http\Controllers;

use App\Core\Bank\Http\Filters\BankFilter;
use App\Core\Bank\Http\Resources\BankResource;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class BankController extends Controller
{
    public function list(Request $request)
    {
        if ($request->ajax()) {
            $banks = (new BankFilter)
                ->select(['*'])
                ->search($request->get('s'))
                ->latest()
                ->paginate();

            return BankResource::collection($banks);
        }

    }
}
