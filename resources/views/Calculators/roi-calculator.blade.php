@extends('layouts.main')

@section('title', __("site.Calculate your ROl with HyperSpend"))
@section('id', 'Calculate')

@section('content')
    <x-layout.header-image title="{{__('site.Calculate your ROl with HyperSpend')}}"></x-layout.header-image>
    <section>
        <div class="container joinUs-container">
            <div class="Calculate-form">
                <h2>@lang('site.Fill out the fields below'):</h2>
                <form class="Calculate-form-input-box" id="calculator-form">
                    <div>
                        <label for="number_of_employees">@lang('site.Number of employees (Hyper Spend users)')</label>
                        <input type="number" min="0" id="number_of_employees" name="number_of_employees" value="0" class="form-control">
                    </div>
                    <div>
                        <label for="reports_per_day">@lang('site.Estimated number of expense reports submitted per day per employee')</label>
                        <input type="number" min="0" id="reports_per_day" name="reports_per_day" value="0" class="form-control">
                    </div>
                    <div>
                        <label for="employees_salary">@lang('site.Average monthly salary for your employees')</label>
                        <input type="number" min="0" id="employees_salary" name= "employees_salary" value="0" class="form-control">
                    </div>
                </form>
                <div class="calculate-btn-box d-flex gap-2">
                    <button id="calculate" class="main-btn">@lang('site.Calculate')</button>
                    <button id="reset" type="reset" class="secondary-btn">@lang('site.Rest')</button>
                </div>
            </div>
            <div id="calculations">
                <div class="join-us-form">
                    <h2>@lang('site.CALCULATOR_TITLE')</h2>
                    <div class="container contactUs-Result">
                        <div class="contactUs-Result-box">
                            <div>
                                <p>@lang('site.Expected number of expense reports per month'):</p>
                                <h3>{{(int)$reports}} @lang('site.Reports')</h3>
                            </div>
                            <div>
                                <p>@lang('site.Cost of submitting one manual expense report'):</p>
                                <h3>{{Number::format($report_cost, 2)}} @lang('site.SAR')</h3>
                            </div>
                            <div>
                                <p>@lang('site.Monthly direct cost for manual expense reports submission')</p>
                                <h3>{{Number::format($monthly_cost, 2)}} @lang('site.SAR')</h3>
                            </div>
                            <div>
                                <p>@lang('site.Additional cost for correcting errors and re-submission')</p>
                                <h3>{{Number::format($correction_cost, 2)}} @lang('site.SAR')</h3>
                            </div>
                            <div>
                                <p>@lang('site.Total'):</p>
                                <h3>{{Number::format($total, 2)}} @lang('site.SAR')</h3>
                            </div>
                        </div>
                        <ul>
                            <li>@lang("site.This is a calculated estimate based on the details you've entered")</li>
                            <li>@lang("site.To recalculate, change the values above and click the Calculate button")</li>
                        </ul>
                        <p>@lang('site.For more analysis and depth calculation for the ROI please contact us'):</p>
                    </div>

                    <a href="{{route('forms.book-demo')}}">
                        <button class="main-btn">@lang('site.Join Us')</button>
                    </a>
                </div>

            </div>
        </div>
    </section>
@endsection

@push('script')
    <script>
        $("#calculator-form").on('submit', function(e){
            e.preventDefault();
            $("#calculations").load("{{route('calculators.roi-calculator')}}?" + $(this).serialize() + " #calculations");
        });

        $("#calculate").on('click', function(){
            $("#calculator-form").submit();
        });

        $("#reset").on('click', function(){
            $("#number_of_employees").val(0);
            $("#reports_per_day").val(0);
            $("#employees_salary").val(0);
            $("#calculator-form").submit();
        })
    </script>
@endpush
