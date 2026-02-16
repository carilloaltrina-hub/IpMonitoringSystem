<?php

namespace App\Http\Controllers;

use App\Models\Application;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Carbon\Carbon;

class ApplicationController extends Controller
{
    // Show all applications with search and filtering
    public function index(Request $request)
    {
        $query = Application::with(['classifications', 'inventors']);

        // Search by title
        if ($request->filled('search')) {
            $query->where('title', 'like', '%' . $request->search . '%');
        }

        // Search by registration number
        if ($request->filled('registration_no')) {
            $query->where('registration_no', 'like', '%' . $request->registration_no . '%');
        }

        // Filter by IP status
        if ($request->filled('ip_status')) {
            $query->where('ip_status', $request->ip_status);
        }

        // Filter by category (IP type)
        if ($request->filled('category')) {
            $query->where('category', $request->category);
        }

        // Filter by IP type (new field from your form)
        if ($request->filled('ip_type')) {
            $query->where('ip_type', $request->ip_type);
        }

        // Filter by industry sector (via relationship)
        if ($request->filled('industry_sector')) {
            $query->whereHas('classifications', function($q) use ($request) {
                $q->where('industry_sector', $request->industry_sector);
            });
        }

        // Filter by commercialization status
        if ($request->filled('commercialization_status')) {
            $query->where('commercialization_status', $request->commercialization_status);
        }

        // Filter by transfer status
        if ($request->filled('transfer_status')) {
            $query->where('transfer_status', $request->transfer_status);
        }

        // Filter by college unit
        if ($request->filled('college_unit')) {
            $query->where('college_unit', $request->college_unit);
        }

        // Filter by date range
        if ($request->filled('date_range')) {
            $now = Carbon::now();
            switch ($request->date_range) {
                case 'today':
                    $query->whereDate('created_at', $now->toDateString());
                    break;
                case 'week':
                    $query->whereBetween('created_at', [
                        $now->startOfWeek(),
                        $now->endOfWeek()
                    ]);
                    break;
                case 'month':
                    $query->whereMonth('created_at', $now->month)
                          ->whereYear('created_at', $now->year);
                    break;
                case 'quarter':
                    $query->whereBetween('created_at', [
                        $now->startOfQuarter(),
                        $now->endOfQuarter()
                    ]);
                    break;
                case 'year':
                    $query->whereYear('created_at', $now->year);
                    break;
                case 'last_year':
                    $query->whereYear('created_at', $now->subYear()->year);
                    break;
            }
        }

        // Filter by year developed
        if ($request->filled('year_developed')) {
            $query->where('year_developed', $request->year_developed);
        }

        // Quick status filter
        if ($request->filled('quick_status')) {
            switch ($request->quick_status) {
                case 'active':
                    $query->where('ip_status', 'Active');
                    break;
                case 'filed':
                    $query->where('ip_status', 'like', '%Filed%');
                    break;
                case 'expired':
                    $query->where('ip_status', 'Expired');
                    break;
                case 'commercialized':
                    $query->where('commercialization_status', 'Commercialized');
                    break;
                case 'transferred':
                    $query->where('transfer_status', 'Transferred');
                    break;
            }
        }

        // Sort options
        $sortBy = $request->get('sort_by', 'created_at');
        $sortOrder = $request->get('sort_order', 'desc');
        
        $validSorts = ['created_at', 'title', 'year_developed', 'updated_at'];
        $sortBy = in_array($sortBy, $validSorts) ? $sortBy : 'created_at';
        $sortOrder = in_array($sortOrder, ['asc', 'desc']) ? $sortOrder : 'desc';
        
        $query->orderBy($sortBy, $sortOrder);

        // Paginate results (20 per page)
        $applications = $query->paginate(20)->withQueryString();

        // Get filter options for the view dropdowns
        $filterOptions = [
            'ip_statuses' => Application::distinct()->pluck('ip_status')->filter()->values(),
            'categories' => Application::distinct()->pluck('category')->filter()->values(),
            'ip_types' => Application::distinct()->pluck('ip_type')->filter()->values(),
            'commercialization_statuses' => Application::distinct()->pluck('commercialization_status')->filter()->values(),
            'transfer_statuses' => Application::distinct()->pluck('transfer_status')->filter()->values(),
            'college_units' => Application::distinct()->pluck('college_unit')->filter()->values(),
            'years_developed' => Application::distinct()->pluck('year_developed')->filter()->sortDesc()->values(),
        ];

        return view('applications.index', compact('applications', 'filterOptions'));
    }

    // Show the create form
    public function create()
    {
        return view('applications.create');
    }

    // Show single application details
    public function show($id)
    {
        $application = Application::with([
            'classifications',
            'researchProjects',
            'fundingAgencies',
            'inventors'
        ])->findOrFail($id);
        
        return view('applications.show', compact('application'));
    }

    // Show edit form
    public function edit($id)
    {
        $application = Application::with([
            'classifications',
            'researchProjects',
            'fundingAgencies',
            'inventors'
        ])->findOrFail($id);
        
        return view('applications.edit', compact('application'));
    }

    // Update application
    public function update(Request $request, $id)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'category' => 'nullable|string',
            'year_developed' => 'nullable|integer|min:1900|max:2100',
            'description' => 'nullable|string',
        ]);

        DB::beginTransaction();
        
        try {
            $application = Application::findOrFail($id);
            
            // Update main application
            $application->update([
                'title' => $request->title,
                'category' => $request->category,
                'year_developed' => $request->year_developed,
                'description' => $request->description,
                'drive_link' => $request->drive_link,
                'status' => $request->status,
                'college_unit' => $request->college_unit,
                'owner' => $request->owner,
                'transfer_plan' => $request->transfer_plan,
                'adopters' => $request->adopters,
                'transfer_status' => $request->transfer_status,
                'ip_type' => $request->ip_type,
                'ip_status' => $request->ip_status,
                'registration_no' => $request->registration_no,
                'commercialization_status' => $request->commercialization_status,
            ]);

            // Handle file upload if present
            if ($request->hasFile('document_file')) {
                // Delete old file if exists
                if ($application->document_file) {
                    Storage::disk('public')->delete($application->document_file);
                }
                $path = $request->file('document_file')->store('documents', 'public');
                $application->update(['document_file' => $path]);
            }

            // Delete existing related records and recreate them
            $application->classifications()->delete();
            $application->researchProjects()->delete();
            $application->fundingAgencies()->delete();
            $application->inventors()->delete();

            // Save classifications
            if ($request->has('industry_sector')) {
                foreach ($request->industry_sector as $index => $sector) {
                    if (!empty($sector)) {
                        $application->classifications()->create([
                            'industry_sector' => $sector,
                            'commodity' => $request->commodity[$index] ?? null,
                        ]);
                    }
                }
            }

            // Handle manual inputs
            if ($request->has('industry_sector_manual')) {
                foreach ($request->industry_sector_manual as $index => $sector) {
                    if (!empty($sector)) {
                        $application->classifications()->create([
                            'industry_sector' => $sector,
                            'commodity' => $request->commodity_manual[$index] ?? null,
                        ]);
                    }
                }
            }

            // Save research projects
            if ($request->has('research_projects')) {
                foreach ($request->research_projects as $project) {
                    if (!empty($project)) {
                        $application->researchProjects()->create([
                            'project_title' => $project,
                        ]);
                    }
                }
            }

            // Save funding agencies
            if ($request->has('funding_agency')) {
                foreach ($request->funding_agency as $agency) {
                    if (!empty($agency)) {
                        $application->fundingAgencies()->create([
                            'agency_name' => $agency,
                        ]);
                    }
                }
            }

            // Save inventors
            if ($request->has('inventors')) {
                foreach ($request->inventors as $index => $name) {
                    if (!empty($name)) {
                        $application->inventors()->create([
                            'name' => $name,
                            'contact_number' => $request->contact_number[$index] ?? null,
                            'email' => $request->email[$index] ?? null,
                        ]);
                    }
                }
            }

            DB::commit();

            return redirect()->route('applications.show', $application->id)
                ->with('success', 'Application updated successfully!');

        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with('error', 'Error updating application: ' . $e->getMessage());
        }
    }

    // Handle form submission (store method from before)
    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'category' => 'nullable|string',
            'year_developed' => 'nullable|integer|min:1900|max:2100',
            'description' => 'nullable|string',
        ]);

        DB::beginTransaction();
        
        try {
            $application = Application::create([
                'title' => $request->title,
                'category' => $request->category,
                'year_developed' => $request->year_developed,
                'description' => $request->description,
                'drive_link' => $request->drive_link,
                'status' => $request->status,
                'college_unit' => $request->college_unit,
                'owner' => $request->owner,
                'transfer_plan' => $request->transfer_plan,
                'adopters' => $request->adopters,
                'transfer_status' => $request->transfer_status,
                'ip_type' => $request->ip_type,
                'ip_status' => $request->ip_status,
                'registration_no' => $request->registration_no,
                'commercialization_status' => $request->commercialization_status,
                'user_id' => auth()->id(),
            ]);

            if ($request->hasFile('document_file')) {
                $path = $request->file('document_file')->store('documents', 'public');
                $application->update(['document_file' => $path]);
            }

            // Save classifications
            if ($request->has('industry_sector')) {
                foreach ($request->industry_sector as $index => $sector) {
                    if (!empty($sector)) {
                        $application->classifications()->create([
                            'industry_sector' => $sector,
                            'commodity' => $request->commodity[$index] ?? null,
                        ]);
                    }
                }
            }

            if ($request->has('industry_sector_manual')) {
                foreach ($request->industry_sector_manual as $index => $sector) {
                    if (!empty($sector)) {
                        $application->classifications()->create([
                            'industry_sector' => $sector,
                            'commodity' => $request->commodity_manual[$index] ?? null,
                        ]);
                    }
                }
            }

            if ($request->has('research_projects')) {
                foreach ($request->research_projects as $project) {
                    if (!empty($project)) {
                        $application->researchProjects()->create([
                            'project_title' => $project,
                        ]);
                    }
                }
            }

            if ($request->has('funding_agency')) {
                foreach ($request->funding_agency as $agency) {
                    if (!empty($agency)) {
                        $application->fundingAgencies()->create([
                            'agency_name' => $agency,
                        ]);
                    }
                }
            }

            if ($request->has('inventors')) {
                foreach ($request->inventors as $index => $name) {
                    if (!empty($name)) {
                        $application->inventors()->create([
                            'name' => $name,
                            'contact_number' => $request->contact_number[$index] ?? null,
                            'email' => $request->email[$index] ?? null,
                        ]);
                    }
                }
            }

            DB::commit();

            return redirect()->route('applications.index')
                ->with('success', 'Application created successfully!');

        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with('error', 'Error creating application: ' . $e->getMessage());
        }
    }

    // Delete application
    public function destroy($id)
    {
        try {
            $application = Application::findOrFail($id);
            
            // Delete file if exists
            if ($application->document_file) {
                Storage::disk('public')->delete($application->document_file);
            }
            
            $application->delete();
            
            return redirect()->route('applications.index')
                ->with('success', 'Application deleted successfully!');
        } catch (\Exception $e) {
            return back()->with('error', 'Error deleting application: ' . $e->getMessage());
        }
    }

    // Export applications to CSV (optional bonus feature)
    public function export(Request $request)
    {
        $query = Application::with(['classifications', 'inventors']);

        // Apply the same filters as index method
        if ($request->filled('search')) {
            $query->where('title', 'like', '%' . $request->search . '%');
        }
        // ... (add other filters as needed)

        $applications = $query->get();

        $fileName = 'applications_' . date('Y-m-d_H-i-s') . '.csv';
        $headers = [
            'Content-Type' => 'text/csv',
            'Content-Disposition' => 'attachment; filename="' . $fileName . '"',
        ];

        $callback = function() use ($applications) {
            $file = fopen('php://output', 'w');
            
            // Add CSV headers
            fputcsv($file, [
                'Title',
                'Registration No',
                'Category',
                'IP Type',
                'IP Status',
                'Year Developed',
                'College Unit',
                'Commercialization Status',
                'Transfer Status',
                'Created At'
            ]);

            // Add data rows
            foreach ($applications as $app) {
                fputcsv($file, [
                    $app->title,
                    $app->registration_no,
                    $app->category,
                    $app->ip_type,
                    $app->ip_status,
                    $app->year_developed,
                    $app->college_unit,
                    $app->commercialization_status,
                    $app->transfer_status,
                    $app->created_at->format('Y-m-d')
                ]);
            }

            fclose($file);
        };

        return response()->stream($callback, 200, $headers);
    }
}