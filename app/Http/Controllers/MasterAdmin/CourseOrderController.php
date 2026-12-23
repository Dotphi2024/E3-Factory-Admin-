<?php

namespace App\Http\Controllers\MasterAdmin;

use App\Http\Controllers\Controller;
use App\Models\WebsiteCourseOrder;

class CourseOrderController extends Controller
{
    public function list()
    {
        $orders = WebsiteCourseOrder::with(['items', 'participant'])
            ->orderBy('id', 'desc')
            ->get();

        return view('master.course_orders.list', compact('orders'));
    }
}
