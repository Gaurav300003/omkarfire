<?php
namespace App\Http\Controllers;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;
class HomeController extends Controller
{
    public function index() { return view('home'); }
    public function enquiry(Request $request)
    {
        $data = $request->validate([
            'name' => ['required','string','max:120'], 'phone' => ['required','string','max:30'],
            'email' => ['required','email','max:190'], 'service' => ['nullable','string','max:120'],
            'message' => ['required','string','max:5000'],
        ]);
        // Configure MAIL_* in the server environment before enabling email delivery.
        // Store or notify the team using the project's chosen mail/CRM integration.
        return back()->with('status', 'Thank you. Your enquiry has been received.');
    }
}
