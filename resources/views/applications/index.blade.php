@extends('layouts.app')

@section('content')
<div class="space-y-6 pb-12">
    <div class="flex justify-between items-end">
        <div>
            <h1 class="text-3xl font-bold text-gray-800">Applications / IP Records</h1>
            <p class="text-gray-500 mt-1">Complete database of all technology applications</p>
        </div>
        <div>
            <a href="{{ route('applications.create') }}" class="inline-flex items-center px-4 py-2 bg-blue-700 text-white rounded-lg font-bold shadow-sm hover:bg-blue-800 transition">
                <i class="fas fa-plus-circle mr-2"></i> New Application
            </a>
        </div>
    </div>

    {{-- Success/Error Messages --}}
    @if(session('success'))
        <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded relative" role="alert">
            <span class="block sm:inline">{{ session('success') }}</span>
        </div>
    @endif

    {{-- Search and Filter Section --}}
    <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-4">
        <form method="GET" action="{{ route('applications.index') }}" class="flex flex-col md:flex-row gap-3">
            
            {{-- Unified Search: Title or App Number --}}
            <div class="relative flex-grow">
                <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                    <i class="fas fa-search text-gray-400"></i>
                </div>
                <input 
                    type="text" 
                    name="search" 
                    id="search"
                    value="{{ request('search') }}"
                    placeholder="Search applications (Title or App No)..." 
                    class="block w-full pl-10 pr-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 text-sm"
                >
            </div>

            {{-- Filter by IP Status --}}
            <div class="w-full md:w-48">
                <select 
                    name="ip_status" 
                    onchange="this.form.submit()"
                    class="block w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 text-sm bg-white"
                >
                    <option value="">All Statuses</option>
                    @foreach(['Active', 'Filed, not yet granted', 'Pending', 'Granted', 'Expired', 'Abandoned'] as $status)
                        <option value="{{ $status }}" {{ request('ip_status') == $status ? 'selected' : '' }}>{{ $status }}</option>
                    @endforeach
                </select>
            </div>

            {{-- Filter by IP Type --}}
            <div class="w-full md:w-48">
                <select 
                    name="category" 
                    onchange="this.form.submit()"
                    class="block w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 text-sm bg-white"
                >
                    <option value="">All Types</option>
                    @foreach(['Patent', 'Trademark', 'Copyright', 'Trade Secret', 'Industrial Design', 'Utility Model'] as $type)
                        <option value="{{ $type }}" {{ request('category') == $type ? 'selected' : '' }}>{{ $type }}</option>
                    @endforeach
                </select>
            </div>

            {{-- Reset Button --}}
            @if(request()->anyFilled(['search', 'ip_status', 'category']))
                <a href="{{ route('applications.index') }}" class="inline-flex items-center px-4 py-2 text-sm font-medium text-gray-500 hover:text-red-600 transition border border-gray-200 rounded-lg bg-gray-50">
                    <i class="fas fa-redo mr-2"></i> Reset
                </a>
            @endif
        </form>
    </div>

    {{-- Applications Table --}}
    <div class="bg-white rounded-xl shadow-sm border border-gray-200 overflow-hidden">
        <div class="px-6 py-4 border-b border-gray-100 bg-gray-50 flex justify-between items-center">
            <h2 class="font-bold text-gray-700">All Applications ({{ $applications->total() }})</h2>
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
                        <th class="px-6 py-3 text-right">Actions</th>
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
                        </td>
                        <td class="px-6 py-4">
                            @if($application->classifications->first())
                                <span class="inline-flex items-center px-2 py-0.5 rounded text-xs font-bold bg-green-100 text-green-800 mb-1">
                                    {{ $application->classifications->first()->industry_sector ?? 'N/A' }}
                                </span>
                                <div class="text-gray-600 text-xs">
                                    {{ $application->classifications->first()->commodity ?? 'N/A' }}
                                </div>
                            @else
                                <span class="text-gray-400 text-xs">Not set</span>
                            @endif
                        </td>
                        <td class="px-6 py-4">
                            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-bold bg-blue-100 text-blue-800">
                                {{ $application->category ?? 'N/A' }}
                            </span>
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
                                $statusClasses = [
                                    'Active' => 'bg-green-100 text-green-800 border-green-200',
                                    'Filed, not yet granted' => 'bg-yellow-100 text-yellow-800 border-yellow-200',
                                    'Expired' => 'bg-red-100 text-red-800 border-red-200',
                                    'default' => 'bg-gray-100 text-gray-600 border-gray-200'
                                ];
                                $class = $statusClasses[$application->ip_status] ?? $statusClasses['default'];
                            @endphp
                            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-bold border {{ $class }}">
                                {{ $application->ip_status ?? 'Not Set' }}
                            </span>
                        </td>
                        <td class="px-6 py-4 text-right space-x-2">
                            <a href="{{ route('applications.show', $application->id) }}" class="text-blue-600 hover:text-blue-900 font-bold text-xs uppercase">View</a>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="6" class="px-6 py-8 text-center text-gray-500">
                            <i class="fas fa-inbox text-4xl mb-2"></i>
                            <p>No applications found.</p>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($applications->hasPages())
        <div class="px-6 py-4 border-t border-gray-100">
            {{ $applications->withQueryString()->links() }}
        </div>
        @endif
    </div>
</div>
@endsection