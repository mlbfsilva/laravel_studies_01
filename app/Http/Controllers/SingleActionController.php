<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class SingleActionController extends Controller
{
    public function __invoke(Request $request)
    {
        echo "single Action Controller";
        echo "<br>";
        echo $this->privateMethod();
    }

    private function privateMethod(): void
    {
        echo "Private Method";
    }
}
