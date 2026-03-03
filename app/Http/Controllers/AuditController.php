<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\AuditApprovisionnement;

class AuditController extends Controller
{
    public function index()
{
    $audits = AuditApprovisionnement::all();

    $nbInsert = AuditApprovisionnement::where('type_action', 'INSERT')->count();
    $nbUpdate = AuditApprovisionnement::where('type_action', 'UPDATE')->count();
    $nbDelete = AuditApprovisionnement::where('type_action', 'DELETE')->count();

        return view('audits.index', compact(
            'audits',
            'nbInsert',
            'nbUpdate',
            'nbDelete'
        ));
}
}
