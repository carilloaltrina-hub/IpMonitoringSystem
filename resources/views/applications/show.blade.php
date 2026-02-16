@extends('layouts.app')

@section('content')
<div class="max-w-6xl mx-auto pb-24">
    <div class="flex justify-between items-center mb-8">
        <div>
            <h1 class="text-3xl font-bold text-gray-800">Application Details</h1>
            <p class="text-gray-500 mt-1">View complete technology information</p>
        </div>
        <div class="flex gap-3">
            <a href="{{ route('applications.index') }}" class="text-gray-500 hover:text-blue-600 font-medium transition">
                <i class="fas fa-arrow-left mr-2"></i> Back to List
            </a>
        </div>
    </div>

    {{-- Success Message --}}
    @if(session('success'))
        <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded relative mb-6" role="alert">
            <span class="block sm:inline">{{ session('success') }}</span>
        </div>
    @endif

    <div class="bg-white rounded-xl shadow-lg border border-gray-200">
        
        {{-- Section 1: Identification & Classification --}}
        <div class="p-8 border-b border-gray-100">
            <h3 class="text-lg font-bold text-blue-800 mb-6 flex items-center">
                <span class="bg-blue-100 text-blue-600 w-8 h-8 rounded-full flex items-center justify-center mr-3 text-sm">1</span>
                Identification & Classification
            </h3>
            
            <div class="space-y-4">
                <div>
                    <label class="block text-sm font-semibold text-gray-500 mb-1">Technology Title</label>
                    <p class="text-gray-800 font-medium">{{ $application->title }}</p>
                </div>

                <div>
                    <label class="block text-sm font-semibold text-gray-500 mb-2">Industry & Commodity Classification</label>
                    @forelse($application->classifications as $classification)
                        <div class="inline-flex items-center gap-2 px-3 py-2 bg-blue-50 rounded-lg mr-2 mb-2">
                            <span class="font-bold text-blue-800">{{ $classification->industry_sector }}</span>
                            <span class="text-gray-400">→</span>
                            <span class="text-blue-600">{{ $classification->commodity ?? 'N/A' }}</span>
                        </div>
                    @empty
                        <p class="text-gray-400 italic">No classifications added</p>
                    @endforelse
                </div>

                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <label class="block text-sm font-semibold text-gray-500 mb-1">Technology Category</label>
                        <p class="text-gray-800">{{ $application->category ?? 'N/A' }}</p>
                    </div>
                    <div>
                        <label class="block text-sm font-semibold text-gray-500 mb-1">Year Developed</label>
                        <p class="text-gray-800">{{ $application->year_developed ?? 'N/A' }}</p>
                    </div>
                </div>
            </div>
        </div>

        {{-- Section 2: Details & Documentation --}}
        <div class="p-8 border-b border-gray-100 bg-gray-50">
            <h3 class="text-lg font-bold text-blue-800 mb-6 flex items-center">
                <span class="bg-blue-100 text-blue-600 w-8 h-8 rounded-full flex items-center justify-center mr-3 text-sm">2</span>
                Details & Documentation
            </h3>

            <div class="space-y-4">
                <div>
                    <label class="block text-sm font-semibold text-gray-500 mb-1">Technology Description</label>
                    <p class="text-gray-800 whitespace-pre-line">{{ $application->description ?? 'No description provided' }}</p>
                </div>

                <div>
                    <label class="block text-sm font-semibold text-gray-500 mb-1">Tech Documents</label>
                    @if($application->drive_link)
                        <a href="{{ $application->drive_link }}" target="_blank" class="text-blue-600 hover:underline flex items-center">
                            <i class="fab fa-google-drive mr-2"></i> View Google Drive Document
                        </a>
                    @elseif($application->document_file)
                        <a href="{{ asset('storage/' . $application->document_file) }}" target="_blank" class="text-blue-600 hover:underline flex items-center">
                            <i class="fas fa-file-download mr-2"></i> Download Uploaded File
                        </a>
                    @else
                        <p class="text-gray-400 italic">No documents uploaded</p>
                    @endif
                </div>
            </div>
        </div>

        {{-- Section 3: Status & Research --}}
        <div class="p-8 border-b border-gray-100">
            <h3 class="text-lg font-bold text-blue-800 mb-6 flex items-center">
                <span class="bg-blue-100 text-blue-600 w-8 h-8 rounded-full flex items-center justify-center mr-3 text-sm">3</span>
                Status & Research
            </h3>

            <div class="space-y-4">
                <div>
                    <label class="block text-sm font-semibold text-gray-500 mb-1">Technology Status</label>
                    <p class="text-gray-800">{{ $application->status ?? 'N/A' }}</p>
                </div>

                <div>
                    <label class="block text-sm font-semibold text-gray-500 mb-2">Research Projects Conducted</label>
                    @forelse($application->researchProjects as $project)
                        <div class="p-3 bg-gray-100 rounded-lg mb-2">
                            <p class="text-gray-800">{{ $project->project_title }}</p>
                        </div>
                    @empty
                        <p class="text-gray-400 italic">No research projects listed</p>
                    @endforelse
                </div>

                <div>
                    <label class="block text-sm font-semibold text-gray-500 mb-2">Funding Agencies</label>
                    @forelse($application->fundingAgencies as $agency)
                        <span class="inline-block px-3 py-1 bg-indigo-100 text-indigo-800 rounded-full text-sm font-medium mr-2 mb-2">
                            {{ $agency->agency_name }}
                        </span>
                    @empty
                        <p class="text-gray-400 italic">No funding agencies listed</p>
                    @endforelse
                </div>
            </div>
        </div>

        {{-- Section 4: Personnel & Ownership --}}
        <div class="p-8 border-b border-gray-100 bg-gray-50">
            <h3 class="text-lg font-bold text-blue-800 mb-6 flex items-center">
                <span class="bg-blue-100 text-blue-600 w-8 h-8 rounded-full flex items-center justify-center mr-3 text-sm">4</span>
                Personnel & Ownership
            </h3>

            <div class="space-y-4">
                <div>
                    <label class="block text-sm font-semibold text-gray-500 mb-2">Technology Generators / Inventors</label>
                    @forelse($application->inventors as $inventor)
                        <div class="p-4 bg-white border border-gray-200 rounded-lg mb-3">
                            <p class="font-bold text-gray-800">{{ $inventor->name }}</p>
                            @if($inventor->contact_number || $inventor->email)
                                <div class="text-sm text-gray-600 mt-2 space-y-1">
                                    @if($inventor->contact_number)
                                        <p><i class="fas fa-phone mr-2"></i>{{ $inventor->contact_number }}</p>
                                    @endif
                                    @if($inventor->email)
                                        <p><i class="fas fa-envelope mr-2"></i>{{ $inventor->email }}</p>
                                    @endif
                                </div>
                            @endif
                        </div>
                    @empty
                        <p class="text-gray-400 italic">No inventors listed</p>
                    @endforelse
                </div>

                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <label class="block text-sm font-semibold text-gray-500 mb-1">College / Office / Unit</label>
                        <p class="text-gray-800">{{ $application->college_unit ?? 'N/A' }}</p>
                    </div>
                    <div>
                        <label class="block text-sm font-semibold text-gray-500 mb-1">Technology Owner/s</label>
                        <p class="text-gray-800">{{ $application->owner ?? 'N/A' }}</p>
                    </div>
                </div>
            </div>
        </div>

        {{-- Section 5: Commercialization & Transfer --}}
        <div class="p-8">
            <h3 class="text-lg font-bold text-blue-800 mb-6 flex items-center">
                <span class="bg-blue-100 text-blue-600 w-8 h-8 rounded-full flex items-center justify-center mr-3 text-sm">5</span>
                Commercialization & Transfer
            </h3>

            <div class="space-y-4">
                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <label class="block text-sm font-semibold text-gray-500 mb-1">Technology Transfer Plan</label>
                        <p class="text-gray-800">{{ $application->transfer_plan ?? 'N/A' }}</p>
                    </div>
                    <div>
                        <label class="block text-sm font-semibold text-gray-500 mb-1">Existing or Potential Adopters</label>
                        <p class="text-gray-800">{{ $application->adopters ?? 'N/A' }}</p>
                    </div>
                </div>

                @if($application->transfer_plan !== 'Commercialization')
                <div class="mt-4 p-5 border border-dashed border-gray-300 rounded-lg bg-gray-50">
                    <h4 class="text-sm font-bold text-gray-700 mb-2">Extension/Deployment Details</h4>
                    <div>
                        <label class="block text-sm font-semibold text-gray-500 mb-1">Transfer Status</label>
                        <p class="text-gray-800">{{ $application->transfer_status ?? 'N/A' }}</p>
                    </div>
                </div>
                @endif

                @if($application->transfer_plan === 'Commercialization')
                <div class="mt-4 p-5 border border-dashed border-blue-300 rounded-lg bg-blue-50">
                    <h4 class="text-sm font-bold text-blue-800 mb-3">Commercialization Details</h4>
                    <div class="grid grid-cols-2 gap-4">
                        <div>
                            <label class="block text-sm font-semibold text-gray-500 mb-1">IP Type</label>
                            <p class="text-gray-800">{{ $application->ip_type ?? 'N/A' }}</p>
                        </div>
                        <div>
                            <label class="block text-sm font-semibold text-gray-500 mb-1">IP Status</label>
                            <p class="text-gray-800">{{ $application->ip_status ?? 'N/A' }}</p>
                        </div>
                        <div>
                            <label class="block text-sm font-semibold text-gray-500 mb-1">Application / Registration No.</label>
                            <p class="text-gray-800">{{ $application->registration_no ?? 'N/A' }}</p>
                        </div>
                        <div>
                            <label class="block text-sm font-semibold text-gray-500 mb-1">Commercialization Status</label>
                            <p class="text-gray-800">{{ $application->commercialization_status ?? 'N/A' }}</p>
                        </div>
                    </div>
                </div>
                @endif
            </div>
        </div>

        {{-- Footer Actions --}}
        <div class="bg-gray-50 px-8 py-5 border-t border-gray-200 flex justify-between items-center">
            <form action="{{ route('applications.destroy', $application->id) }}" method="POST" onsubmit="return confirm('Are you sure you want to delete this application?');">
                @csrf
                @method('DELETE')
                <button type="submit" class="px-6 py-2 bg-red-600 text-white rounded-lg font-bold hover:bg-red-700 transition">
                    <i class="fas fa-trash mr-2"></i> Delete Application
                </button>
            </form>
            
            <div class="flex gap-3">
                <a href="{{ route('applications.index') }}" class="px-6 py-2 rounded-lg text-gray-600 hover:bg-gray-200 transition">Back to List</a>
                <a href="{{ route('applications.edit', $application->id) }}" class="px-6 py-2 bg-green-600 text-white rounded-lg font-bold hover:bg-green-700 transition">
                    <i class="fas fa-edit mr-2"></i> Edit Application
                </a>
            </div>
        </div>
    </div>
</div>
@endsection