<?php

namespace App\Http\Controllers;

use App\Exports\EmailsExport;
use App\Mail\DashboardTestMail;
use App\Models\Email;
use App\Models\Token;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Schema;
use Maatwebsite\Excel\Facades\Excel;
use Yajra\DataTables\Facades\DataTables;

class DashboardController extends Controller
{

    // public function get_data()
    // {
    //     $data = Email::select('email', 'ip_address');

    //     return DataTables::of($data)
    //     ->addColumn('email', function ($row) {
    //         $row->email
    //     })
    //     ->addColumn('ip_address', function ($row) {
    //         $row->ip_address
    //     })->make(true);
    // }

    public function get_data()
    {
        $data = Token::select('scenario', 'created_at')
            ->groupBy('scenario', 'created_at');

        return DataTables::of($data)
            ->addColumn('excel', function ($row) {
                return '<a href="' . route('dashboard.export', ['scenario' => $row->scenario, 'created_at' => $row->getRawOriginal('created_at')]) . '" class="btn btn-success btn-sm"><i class="fa-solid fa-file-excel me-1"></i><span>Export</span></a>';
            })
            ->addColumn('created_at', function ($row) {
                return $row->created_at ? Carbon::parse($row->created_at)->format('F d, Y - h:i:s A') : '';
            })
            ->rawColumns(['excel'])
            ->make(true);
    }

    public function export(Request $request)
    {
        $request->validate([
            'scenario' => 'required|string',
            'created_at' => 'required|date',
        ]);

        $createdAt = Carbon::parse($request->created_at)->format('Y-m-d H:i:s');

        return Excel::download(
            new EmailsExport($request->scenario, $createdAt),
            $request->scenario . ' ' . Carbon::parse($createdAt)->format('F d, Y - h-i-s A') . '.xlsx'
        );
    }

    public function phishing()
    {
        return view('phishing');
    }

}