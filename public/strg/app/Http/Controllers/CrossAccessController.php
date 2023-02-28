<?php

namespace App\Http\Controllers;

class CrossAccessController
{
    public function options()
    {
        return response()->json(['success' => true]);
    }
}