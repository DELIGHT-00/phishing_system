<?php

namespace App\Http\Controllers;

use App\Exports\EmailsExport;
use App\Mail\DashboardTestMail;
use App\Models\Email;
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
        $data = Email::select('email', 'ip_address');

        return DataTables::of($data)
        ->make(true);
    }

    public function export()
    {
        return Excel::download(new EmailsExport, 'Emails.xlsx');
    }

    public function phishing()
    {
        return view('phishing');
    }

}