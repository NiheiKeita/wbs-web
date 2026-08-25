<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Services\Mlb\TeamSlug;
use Inertia\Inertia;
use Inertia\Response;
use Symfony\Component\HttpKernel\Exception\NotFoundHttpException;

class MlbRosterController extends Controller
{
    public function index(string $team): Response
    {
        if (TeamSlug::toTeamId($team) === null) {
            throw new NotFoundHttpException();
        }

        return Inertia::render('Web/MlbRoster', ['team' => $team]);
    }
}
