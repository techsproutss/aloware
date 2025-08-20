<?php

namespace App\Http\Controllers;

use App\Models\Prospect;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Validator;

class ProspectController extends Controller
{
    public function index(Request $request)
    {
        $query = Prospect::with(['product', 'assignedUser'])->latest();

        // Apply filters
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        if ($request->filled('priority')) {
            $query->where('priority', $request->priority);
        }

        if ($request->filled('source')) {
            $query->where('source', $request->source);
        }

        if ($request->filled('date_from')) {
            $query->whereDate('created_at', '>=', $request->date_from);
        }

        if ($request->filled('date_to')) {
            $query->whereDate('created_at', '<=', $request->date_to);
        }

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('email', 'like', "%{$search}%")
                  ->orWhere('phone', 'like', "%{$search}%")
                  ->orWhere('company', 'like', "%{$search}%");
            });
        }

        $prospects = $query->paginate(15);

        // Get statistics
        $stats = [
            'total' => Prospect::count(),
            'new' => Prospect::where('status', 'new')->count(),
            'contacted' => Prospect::where('status', 'contacted')->count(),
            'qualified' => Prospect::where('status', 'qualified')->count(),
            'converted' => Prospect::where('status', 'converted')->count(),
            'this_week' => Prospect::where('created_at', '>=', now()->startOfWeek())->count(),
            'follow_ups' => Prospect::needsFollowUp()->count()
        ];

        return view('admin.pages.prospects.index', compact('prospects', 'stats'));
    }

    public function create()
    {
        $products = Product::select('id', 'name')->get();
        return view('admin.pages.prospects.create', compact('products'));
    }

    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'name' => 'required|string|max:255',
            'phone' => 'required|string|max:20',
            'email' => 'nullable|email|max:255',
            'company' => 'nullable|string|max:255',
            'subject' => 'nullable|string|max:500',
            'message' => 'nullable|string',
            'product_id' => 'nullable|exists:products,id',
            'quantity' => 'nullable|integer|min:1',
            'unit' => 'nullable|string|max:50',
            'source' => 'nullable|string|in:' . implode(',', array_keys(Prospect::getSourceOptions())),
            'priority' => 'nullable|string|in:' . implode(',', array_keys(Prospect::getPriorityOptions())),
            'newsletter_subscription' => 'nullable|boolean'
        ]);

        if ($validator->fails()) {
            return back()->withErrors($validator)->withInput();
        }

        try {
            $data = $validator->validated();
            
            // Add additional data
            $data['status'] = 'new';
            $data['priority'] = $data['priority'] ?? 'medium';
            $data['source'] = $data['source'] ?? 'website_contact';
            $data['ip_address'] = $request->ip();
            $data['user_agent'] = $request->userAgent();
            $data['newsletter_subscription'] = $request->boolean('newsletter_subscription');

            // Get product name if product_id is provided
            if ($data['product_id']) {
                $product = Product::find($data['product_id']);
                $data['product_name'] = $product ? $product->name : null;
            }

            $prospect = Prospect::create($data);

            // Log the prospect creation
            Log::info('New prospect created', [
                'prospect_id' => $prospect->id,
                'name' => $prospect->name,
                'source' => $prospect->source,
                'ip' => $request->ip()
            ]);

            if ($request->wantsJson()) {
                return response()->json([
                    'success' => true,
                    'message' => 'Thank you for your enquiry! We will contact you soon.',
                    'prospect_id' => $prospect->id
                ]);
            }

            return redirect()->back()->with('success', 'Thank you for your interest. We will contact you soon!');

        } catch (\Exception $e) {
            Log::error('Error creating prospect: ' . $e->getMessage());
            
            if ($request->wantsJson()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Something went wrong. Please try again.'
                ], 500);
            }

            return back()->with('error', 'Something went wrong. Please try again.')->withInput();
        }
    }

    public function show(Prospect $prospect)
    {
        $prospect->load(['product', 'assignedUser']);
        return view('admin.pages.prospects.show', compact('prospect'));
    }

    public function edit(Prospect $prospect)
    {
        $products = Product::select('id', 'name')->get();
        return view('admin.pages.prospects.edit', compact('prospect', 'products'));
    }

    public function update(Request $request, Prospect $prospect)
    {
        $validator = Validator::make($request->all(), [
            'name' => 'required|string|max:255',
            'phone' => 'required|string|max:20',
            'email' => 'nullable|email|max:255',
            'company' => 'nullable|string|max:255',
            'subject' => 'nullable|string|max:500',
            'message' => 'nullable|string',
            'product_id' => 'nullable|exists:products,id',
            'quantity' => 'nullable|integer|min:1',
            'unit' => 'nullable|string|max:50',
            'status' => 'required|string|in:' . implode(',', array_keys(Prospect::getStatusOptions())),
            'priority' => 'required|string|in:' . implode(',', array_keys(Prospect::getPriorityOptions())),
            'follow_up_date' => 'nullable|date|after:today',
            'notes' => 'nullable|string'
        ]);

        if ($validator->fails()) {
            return back()->withErrors($validator)->withInput();
        }

        try {
            $data = $validator->validated();

            // Get product name if product_id is provided
            if ($data['product_id']) {
                $product = Product::find($data['product_id']);
                $data['product_name'] = $product ? $product->name : null;
            } else {
                $data['product_name'] = null;
            }

            $prospect->update($data);

            return redirect()->route('admin.prospects.index')
                ->with('success', 'Prospect updated successfully.');

        } catch (\Exception $e) {
            Log::error('Error updating prospect: ' . $e->getMessage());
            return back()->with('error', 'Something went wrong. Please try again.')->withInput();
        }
    }

    public function destroy(Prospect $prospect)
    {
        try {
            $prospect->delete();
            return redirect()->route('admin.prospects.index')
                ->with('success', 'Prospect deleted successfully.');
        } catch (\Exception $e) {
            Log::error('Error deleting prospect: ' . $e->getMessage());
            return back()->with('error', 'Cannot delete prospect. Please try again.');
        }
    }

    // AJAX Methods for website forms
    public function storeFromWebsite(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'name' => 'required|string|max:255',
            'phone' => 'required|string|max:20',
            'email' => 'nullable|email|max:255',
            'company' => 'nullable|string|max:255',
            'subject' => 'nullable|string|max:500',
            'message' => 'nullable|string',
            'newsletter_subscription' => 'nullable|boolean',
            'source' => 'nullable|string'
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'errors' => $validator->errors()
            ], 422);
        }

        try {
            $data = $validator->validated();
            $data['status'] = 'new';
            $data['priority'] = 'medium';
            $data['source'] = $data['source'] ?? 'website_contact';
            $data['ip_address'] = $request->ip();
            $data['user_agent'] = $request->userAgent();
            $data['newsletter_subscription'] = $request->boolean('newsletter_subscription');

            $prospect = Prospect::create($data);

            Log::info('Website prospect created', [
                'prospect_id' => $prospect->id,
                'source' => $prospect->source
            ]);

            return redirect()->route('contact')->with('success', 'Thank you for your message! We will contact you within 2 hours.');

        } catch (\Exception $e) {
            Log::error('Error creating website prospect: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'Something went wrong. Please try again.'
            ], 500);
        }
    }

    public function storeProductEnquiry(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'name' => 'required|string|max:255',
            'phone' => 'required|string|max:20',
            'email' => 'nullable|email|max:255',
            'company' => 'nullable|string|max:255',
            'message' => 'nullable|string',
            'product_id' => 'required|exists:products,id',
            'quantity' => 'nullable|integer|min:1',
            'unit' => 'nullable|string|max:50'
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'errors' => $validator->errors()
            ], 422);
        }

        try {
            $data = $validator->validated();
            
            // Get product details
            $product = Product::find($data['product_id']);
            $data['product_name'] = $product->name;
            $data['subject'] = "Product Enquiry: {$product->name}";
            $data['status'] = 'new';
            $data['priority'] = 'high'; // Product enquiries are high priority
            $data['source'] = 'product_enquiry';
            $data['ip_address'] = $request->ip();
            $data['user_agent'] = $request->userAgent();

            // Format message with product details
            $enquiryMessage = "Product Enquiry for: {$product->name}\n";
            if ($data['quantity'] && $data['unit']) {
                $enquiryMessage .= "Quantity Required: {$data['quantity']} {$data['unit']}\n";
            }
            if ($data['message']) {
                $enquiryMessage .= "Additional Message: {$data['message']}";
            }
            $data['message'] = $enquiryMessage;

            $prospect = Prospect::create($data);

            Log::info('Product enquiry created', [
                'prospect_id' => $prospect->id,
                'product_id' => $product->id,
                'product_name' => $product->name
            ]);

            return response()->json([
                'success' => true,
                'message' => 'Thank you for your product enquiry! We will contact you soon with details.'
            ]);

        } catch (\Exception $e) {
            Log::error('Error creating product enquiry: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'Something went wrong. Please try again.'
            ], 500);
        }
    }

    public function quickEnquiry(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'name' => 'required|string|max:255',
            'phone' => 'required|string|max:20',
            'email' => 'nullable|email|max:255',
            'requirement' => 'required|string|max:500'
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'errors' => $validator->errors()
            ], 422);
        }

        try {
            $data = $validator->validated();
            $data['message'] = $data['requirement'];
            $data['subject'] = 'Quick Enquiry';
            $data['status'] = 'new';
            $data['priority'] = 'medium';
            $data['source'] = 'quick_enquiry';
            $data['ip_address'] = $request->ip();
            $data['user_agent'] = $request->userAgent();

            unset($data['requirement']);

            $prospect = Prospect::create($data);

            Log::info('Quick enquiry created', [
                'prospect_id' => $prospect->id
            ]);

            return response()->json([
                'success' => true,
                'message' => 'Thank you for your quick enquiry! We will contact you soon.'
            ]);

        } catch (\Exception $e) {
            Log::error('Error creating quick enquiry: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'Something went wrong. Please try again.'
            ], 500);
        }
    }

    // Bulk actions
    public function bulkAction(Request $request)
    {
        $request->validate([
            'action' => 'required|in:delete,mark_contacted,mark_qualified,assign_priority',
            'prospects' => 'required|array',
            'prospects.*' => 'exists:prospects,id',
            'priority' => 'required_if:action,assign_priority|in:low,medium,high'
        ]);

        try {
            $prospects = Prospect::whereIn('id', $request->prospects);

            switch ($request->action) {
                case 'delete':
                    $prospects->delete();
                    $message = 'Selected prospects deleted successfully.';
                    break;
                case 'mark_contacted':
                    $prospects->update(['status' => 'contacted']);
                    $message = 'Selected prospects marked as contacted.';
                    break;
                case 'mark_qualified':
                    $prospects->update(['status' => 'qualified']);
                    $message = 'Selected prospects marked as qualified.';
                    break;
                case 'assign_priority':
                    $prospects->update(['priority' => $request->priority]);
                    $message = "Priority updated to {$request->priority} for selected prospects.";
                    break;
            }

            return response()->json([
                'success' => true,
                'message' => $message
            ]);

        } catch (\Exception $e) {
            Log::error('Error performing bulk action: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'Something went wrong. Please try again.'
            ], 500);
        }
    }

    // Export prospects
    public function export(Request $request)
    {
        $query = Prospect::with(['product']);

        // Apply same filters as index
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }
        if ($request->filled('priority')) {
            $query->where('priority', $request->priority);
        }
        if ($request->filled('source')) {
            $query->where('source', $request->source);
        }

        $prospects = $query->get();

        $filename = 'prospects_' . now()->format('Y_m_d_H_i_s') . '.csv';
        
        $headers = [
            'Content-Type' => 'text/csv',
            'Content-Disposition' => "attachment; filename=\"$filename\"",
        ];

        $callback = function() use ($prospects) {
            $file = fopen('php://output', 'w');
            
            // CSV headers
            fputcsv($file, [
                'Name', 'Phone', 'Email', 'Company', 'Subject', 'Product', 
                'Priority', 'Status', 'Source', 'Created Date', 'Message'
            ]);

            foreach ($prospects as $prospect) {
                fputcsv($file, [
                    $prospect->name,
                    $prospect->phone,
                    $prospect->email,
                    $prospect->company,
                    $prospect->subject,
                    $prospect->product_name,
                    ucfirst($prospect->priority),
                    ucfirst($prospect->status),
                    ucfirst(str_replace('_', ' ', $prospect->source)),
                    $prospect->created_at->format('Y-m-d H:i:s'),
                    $prospect->message
                ]);
            }

            fclose($file);
        };

        return response()->stream($callback, 200, $headers);
    }
}