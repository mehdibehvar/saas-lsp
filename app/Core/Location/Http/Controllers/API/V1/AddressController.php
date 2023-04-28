<?php

namespace App\Core\Location\Http\Controllers\API\V1;

use App\Core\Location\Http\Filters\AddressFilter;
use App\Core\Location\Http\Resources\API\V1\AddressResource;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class AddressController extends Controller
{
    public function list(Request $request)
    {
        $addresses = (new AddressFilter)
            ->select(['*'])
            ->search($request->get('s'))
            ->isVerified()
            ->latest()
            ->paginate();

        return AddressResource::collection($addresses);
    }

    public function create()
    {

    }

    public function edit()
    {

    }

    public function update()
    {

    }

    public function delete()
    {

    }
}
