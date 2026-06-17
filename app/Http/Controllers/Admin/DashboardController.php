<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Enquiry;

class DashboardController extends Controller
{
    public function index()
    {
        $sellCount = Enquiry::query()->where('enquiry_type', 'sell')->count();
        $rentCount = Enquiry::query()->where('enquiry_type', 'rent')->count();
        $ticketCount = Enquiry::query()->where('enquiry_type', 'ticket')->count();
        $totalEnquiries = $sellCount + $rentCount + $ticketCount;

        return view('admin.dashboard.index', [
            'sellCount' => $sellCount,
            'rentCount' => $rentCount,
            'ticketCount' => $ticketCount,
            'sellPercentage' => $totalEnquiries > 0 ? round(($sellCount / $totalEnquiries) * 100) : 0,
            'rentPercentage' => $totalEnquiries > 0 ? round(($rentCount / $totalEnquiries) * 100) : 0,
            'ticketPercentage' => $totalEnquiries > 0 ? round(($ticketCount / $totalEnquiries) * 100) : 0,
            'chartTotal' => $sellCount + $rentCount,
            'allEnquiryTotal' => $totalEnquiries,
        ]);
    }
}
