<?php

namespace App\Http\Controllers;

use App\Services\Seo\IndexNow;
use Illuminate\Http\Response;

/**
 * Serves the IndexNow verification key file at /{key}.txt —
 * the filename must equal the key value per the IndexNow spec.
 */
class IndexNowKeyController extends Controller
{
    public function __invoke(string $indexNowKey, IndexNow $indexNow): Response
    {
        abort_unless($indexNow->matchesKeyFile($indexNowKey), 404);

        return response($indexNow->key(), 200, ['Content-Type' => 'text/plain; charset=UTF-8']);
    }
}
