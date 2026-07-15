<?php

namespace NextDevIT\NditDashboard\Http\Controllers;

use Illuminate\Routing\Controller;

class XComponentsController extends Controller {
    /**
     * Display the x-components demo page.
     *
     * @return \Illuminate\View\View
     */
    public function index() {
        return view('ndit-dashboard-components::x-components');
    }
}
