<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ContactMessage;
use App\Models\ServiceRequest;
use App\Models\Portfolio;
use App\Models\Service;

class AdminDashboardController extends Controller
{
    public function index()
    {
        $totalPesanMasuk = ContactMessage::count();
        $totalPermintaanLayanan = ServiceRequest::count();
        $totalPortofolio = Portfolio::count();
        $totalLayanan = Service::count();

        return view('admin.dashboard-admin', compact(
            'totalPesanMasuk',
            'totalPermintaanLayanan',
            'totalPortofolio',
            'totalLayanan'
        ));
    }
}