<?php

namespace App\Http\Controllers;

use App\Helpers\BigInForms;
use App\Models\ContactUsForm;
use App\Models\DemoBookingForm;
use App\Models\Dropdown;
use App\Settings\Site;
use Illuminate\Http\Request;

class FormsController extends Controller
{
    public function bookDemo(Request $request){
        $where_did_you_heard_about_us = Dropdown::whereCategory(Dropdown::WHERE_DID_YOUR_HEARD_ABOUT_US)->get();
        if ($request->method() == "POST"){
            $data = $request->validate([
                'company_name' => 'required|regex:/^[^0-9]*$/',
                'first_name' => 'required|regex:/^[^0-9]*$/',
                'last_name' => 'required|regex:/^[^0-9]*$/',
                'email' => 'required|email',
                'mobile' => 'required|regex:/^([0-9\s\-\+\(\)]*)$/',
                'where_did_you_heard_about_us' => 'required|exists:dropdowns,id',
                'g-recaptcha-response' => app(Site::class)->enable_captcha ? 'required|captcha' : 'nullable'
            ]);
            DemoBookingForm::create(\Arr::except($data, ['g-recaptcha-response']));
            return redirect()->route('forms.book-demo')->with('success', __("site.BOOKING_DEMO_SUCCESS_MESSAGE"));
        }

        return $this->view('Forms.book-a-demo', [
            'where_did_you_heard_about_us' => $where_did_you_heard_about_us
        ]);
    }

    public function contactUs(Request $request){
        $where_did_you_heard_about_us = Dropdown::whereCategory(Dropdown::WHERE_DID_YOUR_HEARD_ABOUT_US)->get();

        if ($request->method() == "POST"){
            $data = $request->validate([
                'company_name' => 'required|regex:/^[^0-9]*$/',
                'first_name' => 'required|regex:/^[^0-9]*$/',
                'last_name' => 'required|regex:/^[^0-9]*$/',
                'email' => 'required|email',
                'mobile' => 'required|regex:/^([0-9\s\-\+\(\)]*)$/',
                'where_did_you_heard_about_us' => 'required|exists:dropdowns,id',
                'g-recaptcha-response' => app(Site::class)->enable_captcha ? 'required|captcha' : 'nullable'
            ]);
            $data = \Arr::except($data, ['g-recaptcha-response']);
            ContactUsForm::create($data);
            $lead_data = [
                'Potential Name' => $data['company_name'],
                'Contacts.First Name' => $data['first_name'],
                'Contacts.Last Name' => $data['last_name'],
                'Contacts.Email' => $data['email'],
                'Contacts.Mobile' => $data['mobile'],
                'Lead Source' => Dropdown::find($data['where_did_you_heard_about_us'])->title,
                'privacyTool' => "on",
                'Pipeline' => '2024 Pipeline Standard',
                'Stage' => 'Prospecting'
            ];

            $lead_data = array_merge(
                BigInForms::generateFormInputs('https://us.bigin.online/org798892501/forms/new-form-with-source'),
                $lead_data
            );

            BigInForms::submitFormInputs('https://us.bigin.online/org798892501/forms/new-form-with-source', $lead_data);

            return redirect()->route('forms.contact-us')->with('success', __("site.CONTACT_US_FORM_SUCCESS_MESSAGE"));
        }

        return $this->view('Forms.contact-us', [
            'where_did_you_heard_about_us' => $where_did_you_heard_about_us
        ]);
    }

    public function thank_you(){
        return $this->view('Forms.thank-you');
    }
}
