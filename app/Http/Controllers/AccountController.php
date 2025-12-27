<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Account;

class AccountController extends Controller
{
    /**
     * Display chart of accounts grouped by type
     */
    public function index()
    {
        $accounts = Account::orderBy('code')->get()->groupBy('type');
        
        return view('accounts.index', compact('accounts'));
    }
}
