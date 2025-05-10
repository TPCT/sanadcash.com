<?php

namespace App\Http\Controllers;

use App\Settings\Site;
use Illuminate\Http\Request;

class CalculatorsController extends Controller
{
    public function roiCalculator(Request $request){
        $analytics = [];

        $number_of_employees = \request('number_of_employees', 0);
        $reports_per_day = \request('reports_per_day', 0);
        $employees_salary = \request('employees_salary', 0);

        $analytics['reports'] = $number_of_employees * $reports_per_day * 22;
        $analytics['report_cost'] = $employees_salary * 20 / (22 * 8 * 60);
        $analytics['monthly_cost'] = $analytics['reports'] * $analytics['report_cost'];
        $analytics['correction_cost'] = $analytics['reports'] * app(Site::class)->errors_in_manual_expense_reports / 100 * $analytics['report_cost'] * app(Site::class)->additional_minutes_to_correct_single_expense_report / app(Site::class)->manual_report_submission_time;
        $analytics['total'] = $analytics['monthly_cost'] + $analytics['correction_cost'];

        return $this->view('Calculators.roi-calculator', $analytics);
    }
}
