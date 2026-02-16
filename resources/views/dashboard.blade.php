@extends('layouts.app')

@section('content')
<div class="space-y-8 pb-12">
    <div class="flex justify-between items-end">
        <div>
            <h1 class="text-3xl font-bold text-gray-800">IP Dashboard Overview</h1>
            <p class="text-gray-500 mt-1">Real-time status of Intellectual Property applications</p>
        </div>
        <div>
            <a href="{{ route('applications.create') }}" class="inline-flex items-center px-4 py-2 bg-blue-700 text-white rounded-lg font-bold shadow-sm hover:bg-blue-800 transition">
                <i class="fas fa-plus-circle mr-2"></i> New Application
            </a>
        </div>
    </div>

    {{-- Success Message --}}
    @if(session('success'))
        <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded relative" role="alert">
            <span class="block sm:inline">{{ session('success') }}</span>
        </div>
    @endif

    <div class="grid grid-cols-1 md:grid-cols-4 gap-6">
        <div class="bg-white p-6 rounded-xl shadow-sm border-l-4 border-blue-600">
            <div class="flex justify-between items-start">
                <div>
                    <p class="text-xs font-bold text-gray-400 uppercase tracking-wider">Total Technologies</p>
                    <h3 class="text-3xl font-extrabold text-gray-800 mt-1">{{ \App\Models\Application::count() }}</h3>
                </div>
                <div class="p-2 bg-blue-50 rounded-lg text-blue-600">
                    <i class="fas fa-database"></i>
                </div>
            </div>
            <p class="text-xs text-gray-500 mt-4">Across all commodities</p>
        </div>

        <div class="bg-white p-6 rounded-xl shadow-sm border-l-4 border-indigo-500">
            <div class="flex justify-between items-start">
                <div>
                    <p class="text-xs font-bold text-gray-400 uppercase tracking-wider">Filed & Active IP</p>
                    <h3 class="text-3xl font-extrabold text-gray-800 mt-1">
                        {{ \App\Models\Application::whereIn('ip_status', ['Filed, not yet granted', 'Active'])->count() }}
                    </h3>
                </div>
                <div class="p-2 bg-indigo-50 rounded-lg text-indigo-600">
                    <i class="fas fa-file-contract"></i>
                </div>
            </div>
            <div class="mt-4 flex gap-2">
                 <span class="text-xs px-2 py-1 bg-green-100 text-green-700 rounded font-medium">
                     {{ \App\Models\Application::where('ip_status', 'Active')->count() }} Granted
                 </span>
                 <span class="text-xs px-2 py-1 bg-yellow-100 text-yellow-700 rounded font-medium">
                     {{ \App\Models\Application::where('ip_status', 'Filed, not yet granted')->count() }} Pending
                 </span>
            </div>
        </div>

        <div class="bg-white p-6 rounded-xl shadow-sm border-l-4 border-emerald-500">
            <div class="flex justify-between items-start">
                <div>
                    <p class="text-xs font-bold text-gray-400 uppercase tracking-wider">Commercialized</p>
                    <h3 class="text-3xl font-extrabold text-gray-800 mt-1">
                        {{ \App\Models\Application::where('transfer_plan', 'Commercialization')->count() }}
                    </h3>
                </div>
                <div class="p-2 bg-emerald-50 rounded-lg text-emerald-600">
                    <i class="fas fa-store"></i>
                </div>
            </div>
            <p class="text-xs text-gray-500 mt-4">Adopters: Farmers, LGUs</p>
        </div>

        <div class="bg-white p-6 rounded-xl shadow-sm border-l-4 border-red-500">
            <div class="flex justify-between items-start">
                <div>
                    <p class="text-xs font-bold text-gray-400 uppercase tracking-wider">Recent Entries</p>
                    <h3 class="text-3xl font-extrabold text-gray-800 mt-1">
                        {{ \App\Models\Application::where('created_at', '>=', now()->subDays(30))->count() }}
                    </h3>
                </div>
                <div class="p-2 bg-red-50 rounded-lg text-red-600">
                    <i class="fas fa-bell"></i>
                </div>
            </div>
            <p class="text-xs text-red-500 mt-4 font-bold">Last 30 days</p>
        </div>
    </div>

    <div class="bg-white rounded-xl shadow-sm border border-gray-200 overflow-hidden">
        <div class="px-6 py-4 border-b border-gray-100 flex justify-between items-center bg-gray-50">
            <h2 class="font-bold text-gray-700">Recent Technology Entries</h2>
            <a href="{{ route('applications.index') }}" class="text-blue-600 text-sm hover:underline font-medium">View Full Database</a>
        </div>
        
        <div class="overflow-x-auto">
            <table class="w-full text-left text-sm">
                <thead class="bg-gray-100 text-gray-500 uppercase font-semibold text-xs">
                    <tr>
                        <th class="px-6 py-3">Technology Title</th>
                        <th class="px-6 py-3">Industry & Commodity</th>
                        <th class="px-6 py-3">Category</th>
                        <th class="px-6 py-3">Inventors</th>
                        <th class="px-6 py-3">IP Status</th>
                        <th class="px-6 py-3 text-right">Action</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100">
                    @forelse($applications as $application)
                    <tr class="hover:bg-blue-50 transition">
                        <td class="px-6 py-4">
                            <div class="font-bold text-gray-800 text-base">{{ $application->title }}</div>
                            @if($application->registration_no)
                                <div class="text-xs text-gray-500 mt-0.5">App No: {{ $application->registration_no }}</div>
                            @endif
                            <div class="text-xs text-gray-400 mt-1 flex items-center">
                                <i class="far fa-clock mr-1"></i> {{ $application->created_at->format('M d, Y') }}
                            </div>
                        </td>
                        <td class="px-6 py-4">
                            @if($application->classifications->first())
                                <span class="inline-flex items-center px-2 py-0.5 rounded text-xs font-bold bg-green-100 text-green-800 mb-1">
                                    {{ $application->classifications->first()->industry_sector ?? 'N/A' }}
                                </span>
                                <div class="text-gray-600 text-xs">
                                    Commodity: {{ $application->classifications->first()->commodity ?? 'N/A' }}
                                </div>
                            @else
                                <span class="text-gray-400 text-xs">Not set</span>
                            @endif
                        </td>
                        <td class="px-6 py-4 text-gray-600 text-xs">
                            {{ $application->category ?? 'N/A' }}
                        </td>
                        <td class="px-6 py-4 text-gray-600 text-xs">
                            @if($application->inventors->count() > 0)
                                {{ $application->inventors->first()->name }}
                                @if($application->inventors->count() > 1)
                                    <span class="text-gray-400">+{{ $application->inventors->count() - 1 }} more</span>
                                @endif
                            @else
                                N/A
                            @endif
                        </td>
                        <td class="px-6 py-4">
                            @php
                                $statusClasses = match($application->ip_status) {
                                    'Active' => 'bg-green-100 text-green-800 border-green-200',
                                    'Pending', 'Filed, not yet granted' => 'bg-yellow-100 text-yellow-800 border-yellow-200',
                                    'Expired', 'Abandoned' => 'bg-red-100 text-red-800 border-red-200',
                                    'Withdrawn' => 'bg-orange-100 text-orange-800 border-orange-200',
                                    default => 'bg-gray-100 text-gray-600 border-gray-200',
                                };
                                
                                $statusLabel = $application->ip_status ?? 'Not Set';
                            @endphp

                            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-bold border {{ $statusClasses }}">
                                {{ $statusLabel }}
                            </span>
                    </td>
                        <td class="px-6 py-4 text-right">
                            <a href="{{ route('applications.show', $application->id) }}" class="text-blue-600 hover:text-blue-900 font-bold text-xs uppercase tracking-wide">View</a>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="6" class="px-6 py-8 text-center text-gray-500">
                            <i class="fas fa-inbox text-4xl mb-2"></i>
                            <p>No applications yet. Create your first one!</p>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection