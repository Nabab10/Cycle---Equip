<?php

namespace App\Http\Controllers;
use App\Models\Societe;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AdminController extends Controller
{
    public function index()
{
    $societes = Societe::latest()->paginate(10); // ou paginate()

    return view('pages.admin.dashboard', compact('societes'));
}
}