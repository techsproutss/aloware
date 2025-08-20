<?php

namespace App\Http\Controllers;

use App\Models\Prospect;
use App\Models\Product;
use App\Models\ProductCategory;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Validator;

class ContactController extends Controller
{
    public function index()
    {
        // Get popular products for contact page suggestions
        $popularProducts = Product::orderBy('views', 'desc')->take(6)->get();
        
        // Get categories for contact form suggestions
        $categories = ProductCategory::where('status', true)->get();
        
        return view('website.pages.contact', compact('popularProducts', 'categories'));
    }

    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255',
            'mobile' => 'required|string|max:20',
            'company' => 'nullable|string|max:255',
            'subject' => 'required|string|max:500',
            'message' => 'required|string|max:2000',
            'newsletter' => 'nullable|boolean',
            'g-recaptcha-response' => 'nullable|string' // Add if using reCAPTCHA
        ], [
            'name.required' => 'Please enter your full name.',
            'email.required' => 'Please enter your email address.',
            'email.email' => 'Please enter a valid email address.',
            'mobile.required' => 'Please enter your mobile number.',
            'subject.required' => 'Please select a subject.',
            'message.required' => 'Please enter your message.',
            'message.max' => 'Message cannot exceed 2000 characters.'
        ]);

        if ($validator->fails()) {
            return back()->withErrors($validator)->withInput();
        }

        try {
            // Validate mobile number format
            $mobile = preg_replace('/[^\d]/', '', $request->mobile);
            if (strlen($mobile) === 11 && substr($mobile, 0, 1) === '0') {
                $mobile = substr($mobile, 1); // Remove leading 0
            }
            if (strlen($mobile) > 10) {
                $mobile = substr($mobile, -10); // Take last 10 digits
            }

            // Validate Indian mobile number
            if (!preg_match('/^[6-9]\d{9}$/', $mobile)) {
                return back()->withErrors(['mobile' => 'Please enter a valid Indian mobile number.'])->withInput();
            }

            // Determine priority based on subject
            $priority = $this->determinePriority($request->subject);
            
            // Create prospect entry
            $prospectData = [
                'name' => $request->name,
                'phone' => $mobile,
                'email' => $request->email,
                'company' => $request->company,
                'subject' => $request->subject,
                'message' => $request->message,
                'source' => 'website_contact',
                'priority' => $priority,
                'status' => 'new',
                'ip_address' => $request->ip(),
                'user_agent' => $request->userAgent(),
                'newsletter_subscription' => $request->boolean('newsletter')
            ];

            $prospect = Prospect::create($prospectData);

            // Log the contact form submission
            Log::info('Contact form submitted', [
                'prospect_id' => $prospect->id,
                'name' => $prospect->name,
                'subject' => $prospect->subject,
                'ip' => $request->ip()
            ]);

            // Send notification emails (optional)
            $this->sendNotificationEmails($prospect);

            // Auto-response email to customer (optional)
            $this->sendAutoResponse($prospect);

            return back()->with('success', 'Thank you for contacting us! We have received your message and will get back to you within 24 hours.');

        } catch (\Exception $e) {
            Log::error('Contact form submission error: ' . $e->getMessage(), [
                'request_data' => $request->all(),
                'error' => $e->getTraceAsString()
            ]);
            
            return back()->with('error', 'Something went wrong while sending your message. Please try again or contact us directly.')->withInput();
        }
    }

    private function determinePriority($subject)
    {
        $highPrioritySubjects = ['Bulk Order', 'Export Enquiry', 'Business Partnership'];
        $mediumPrioritySubjects = ['Custom Manufacturing', 'Product Enquiry'];
        
        if (in_array($subject, $highPrioritySubjects)) {
            return 'high';
        } elseif (in_array($subject, $mediumPrioritySubjects)) {
            return 'medium';
        }
        
        return 'low';
    }

    private function sendNotificationEmails($prospect)
    {
        try {
            // Send notification to admin/sales team
            $adminEmails = config('mail.admin_emails', ['info.exvoraelite@gmail.com']);
            
            foreach ($adminEmails as $adminEmail) {
                Mail::send('emails.contact-notification', compact('prospect'), function ($message) use ($adminEmail, $prospect) {
                    $message->to($adminEmail)
                           ->subject('New Contact Form Submission - ' . $prospect->subject)
                           ->replyTo($prospect->email, $prospect->name);
                });
            }
        } catch (\Exception $e) {
            Log::error('Failed to send notification email: ' . $e->getMessage());
        }
    }

    private function sendAutoResponse($prospect)
    {
        try {
            if ($prospect->email) {
                Mail::send('emails.contact-auto-response', compact('prospect'), function ($message) use ($prospect) {
                    $message->to($prospect->email, $prospect->name)
                           ->subject('Thank you for contacting Exvora Elights')
                           ->from('info.exvoraelite@gmail.com', 'Exvora Elights');
                });
            }
        } catch (\Exception $e) {
            Log::error('Failed to send auto-response email: ' . $e->getMessage());
        }
    }

    public function quickEnquiry(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'name' => 'required|string|max:255',
            'phone' => 'required|string|max:20',
            'email' => 'nullable|email|max:255',
            'requirement' => 'required|string|max:1000'
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'errors' => $validator->errors()
            ], 422);
        }

        try {
            // Clean phone number
            $mobile = preg_replace('/[^\d]/', '', $request->phone);
            if (strlen($mobile) > 10) {
                $mobile = substr($mobile, -10);
            }

            $prospect = Prospect::create([
                'name' => $request->name,
                'phone' => $mobile,
                'email' => $request->email,
                'message' => $request->requirement,
                'subject' => 'Quick Enquiry',
                'source' => 'quick_enquiry',
                'priority' => 'medium',
                'status' => 'new',
                'ip_address' => $request->ip(),
                'user_agent' => $request->userAgent()
            ]);

            Log::info('Quick enquiry submitted', ['prospect_id' => $prospect->id]);

            return response()->json([
                'success' => true,
                'message' => 'Thank you for your enquiry! We will contact you shortly.'
            ]);

        } catch (\Exception $e) {
            Log::error('Quick enquiry error: ' . $e->getMessage());
            
            return response()->json([
                'success' => false,
                'message' => 'Something went wrong. Please try again.'
            ], 500);
        }
    }

    public function newsletter(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'email' => 'required|email|max:255',
            'name' => 'nullable|string|max:255'
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'errors' => $validator->errors()
            ], 422);
        }

        try {
            // Check if email already exists
            $existingProspect = Prospect::where('email', $request->email)
                                      ->where('newsletter_subscription', true)
                                      ->first();

            if ($existingProspect) {
                return response()->json([
                    'success' => false,
                    'message' => 'You are already subscribed to our newsletter.'
                ]);
            }

            // Create or update prospect
            $prospect = Prospect::updateOrCreate(
                ['email' => $request->email],
                [
                    'name' => $request->name ?: 'Newsletter Subscriber',
                    'newsletter_subscription' => true,
                    'source' => 'newsletter',
                    'status' => 'new',
                    'subject' => 'Newsletter Subscription',
                    'ip_address' => $request->ip(),
                    'user_agent' => $request->userAgent()
                ]
            );

            Log::info('Newsletter subscription', [
                'prospect_id' => $prospect->id,
                'email' => $prospect->email
            ]);

            return response()->json([
                'success' => true,
                'message' => 'Thank you for subscribing to our newsletter!'
            ]);

        } catch (\Exception $e) {
            Log::error('Newsletter subscription error: ' . $e->getMessage());
            
            return response()->json([
                'success' => false,
                'message' => 'Something went wrong. Please try again.'
            ], 500);
        }
    }
}