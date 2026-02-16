@extends('layouts.app')

@section('content')
<div class="max-w-6xl mx-auto pb-24">
    <div class="flex justify-between items-center mb-8">
        <div>
            <h1 class="text-3xl font-bold text-gray-800">Edit Technology Application</h1>
            <p class="text-gray-500 mt-1">Update IP and technology data</p>
        </div>
        <div class="flex gap-3">
            <a href="{{ route('applications.show', $application->id) }}" class="text-gray-500 hover:text-blue-600 font-medium transition">
                <i class="fas fa-arrow-left mr-2"></i> Cancel
            </a>
        </div>
    </div>

    {{-- Error Messages --}}
    @if(session('error'))
        <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded relative mb-6" role="alert">
            <span class="block sm:inline">{{ session('error') }}</span>
        </div>
    @endif

    <form action="{{ route('applications.update', $application->id) }}" method="POST" enctype="multipart/form-data" class="bg-white rounded-xl shadow-lg border border-gray-200">
        @csrf
        @method('PUT')

        <div class="p-8 border-b border-gray-100">
            <h3 class="text-lg font-bold text-blue-800 mb-6 flex items-center">
                <span class="bg-blue-100 text-blue-600 w-8 h-8 rounded-full flex items-center justify-center mr-3 text-sm">1</span>
                Identification & Classification
            </h3>
            
            <div class="space-y-6">
                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-1">Technology Title</label>
                    <input type="text" name="title" value="{{ old('title', $application->title) }}" class="w-full border border-gray-300 rounded-lg p-3 focus:ring-2 focus:ring-blue-500 outline-none" required>
                </div>

                <div class="bg-gray-50 p-4 rounded-lg border border-gray-200">
                    <label class="block text-sm font-bold text-gray-700 mb-3">Industry & Commodity Classification</label>
                    <div id="classification-container" class="space-y-3">
                        {{-- Existing classifications will be loaded here by JavaScript --}}
                    </div>
                    <button type="button" onclick="addClassificationRow()" class="mt-3 text-sm text-blue-600 hover:text-blue-800 font-semibold flex items-center">
                        <i class="fas fa-plus-circle mr-2"></i> Add Another Industry/Commodity
                    </button>
                </div>

                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-1">Technology Category</label>
                    <select name="category" class="w-full border border-gray-300 rounded-lg p-3 bg-white">
                        <option value="">Select Category...</option>
                        <optgroup label="CROPS">
                            <option {{ old('category', $application->category) == 'Crop production systems research' ? 'selected' : '' }}>Crop production systems research</option>
                            <option {{ old('category', $application->category) == 'Cultural Management Practices' ? 'selected' : '' }}>Cultural Management Practices</option>
                            <option {{ old('category', $application->category) == 'Postharvest, processing' ? 'selected' : '' }}>Postharvest, processing</option>
                        </optgroup>
                        <optgroup label="LIVESTOCK">
                            <option {{ old('category', $application->category) == 'Breed development' ? 'selected' : '' }}>Breed development</option>
                            <option {{ old('category', $application->category) == 'Nutrition, feeds' ? 'selected' : '' }}>Nutrition, feeds</option>
                        </optgroup>
                    </select>
                </div>

                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-1">Year Developed</label>
                    <input type="number" name="year_developed" value="{{ old('year_developed', $application->year_developed) }}" class="w-full border border-gray-300 rounded-lg p-3" placeholder="YYYY">
                </div>
            </div>
        </div>

        <div class="p-8 border-b border-gray-100 bg-gray-50">
            <h3 class="text-lg font-bold text-blue-800 mb-6 flex items-center">
                <span class="bg-blue-100 text-blue-600 w-8 h-8 rounded-full flex items-center justify-center mr-3 text-sm">2</span>
                Details & Documentation
            </h3>

            <div class="space-y-6">
                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-1">Technology Description</label>
                    <textarea name="description" rows="4" class="w-full border border-gray-300 rounded-lg p-3">{{ old('description', $application->description) }}</textarea>
                </div>

                <div class="bg-white p-6 rounded-lg border border-gray-200 shadow-sm">
                    <label class="block text-sm font-bold text-gray-800 mb-3">Tech Documents</label>
                    
                    @if($application->drive_link || $application->document_file)
                        <div class="mb-3 p-3 bg-blue-50 rounded border border-blue-200">
                            <p class="text-sm text-gray-700 font-semibold mb-1">Current Document:</p>
                            @if($application->drive_link)
                                <a href="{{ $application->drive_link }}" target="_blank" class="text-blue-600 hover:underline text-sm">
                                    <i class="fab fa-google-drive mr-1"></i> {{ $application->drive_link }}
                                </a>
                            @elseif($application->document_file)
                                <a href="{{ asset('storage/' . $application->document_file) }}" target="_blank" class="text-blue-600 hover:underline text-sm">
                                    <i class="fas fa-file mr-1"></i> {{ basename($application->document_file) }}
                                </a>
                            @endif
                        </div>
                    @endif

                    <div class="flex items-center space-x-6 mb-4">
                        <label class="flex items-center cursor-pointer">
                            <input type="radio" name="doc_type" value="link" checked onclick="toggleDocType('link')" class="form-radio text-blue-600 h-4 w-4">
                            <span class="ml-2 text-sm text-gray-700">Google Drive Link</span>
                        </label>
                        <label class="flex items-center cursor-pointer">
                            <input type="radio" name="doc_type" value="file" onclick="toggleDocType('file')" class="form-radio text-blue-600 h-4 w-4">
                            <span class="ml-2 text-sm text-gray-700">Upload New File</span>
                        </label>
                    </div>

                    <div id="doc_link_input">
                        <input type="url" name="drive_link" value="{{ old('drive_link', $application->drive_link) }}" class="w-full border border-gray-300 rounded-lg p-3" placeholder="https://drive.google.com/...">
                    </div>

                    <div id="doc_file_input" class="hidden">
                        <input type="file" name="document_file" class="w-full border border-gray-300 rounded-lg p-3 text-sm text-gray-500 file:mr-4 file:py-2 file:px-4 file:rounded-full file:border-0 file:text-sm file:font-semibold file:bg-blue-50 file:text-blue-700 hover:file:bg-blue-100">
                    </div>
                </div>
            </div>
        </div>

        <div class="p-8 border-b border-gray-100">
            <h3 class="text-lg font-bold text-blue-800 mb-6 flex items-center">
                <span class="bg-blue-100 text-blue-600 w-8 h-8 rounded-full flex items-center justify-center mr-3 text-sm">3</span>
                Status & Research
            </h3>

            <div class="space-y-6">
                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-1">Technology Status</label>
                    <select name="status" class="w-full border border-gray-300 rounded-lg p-3 bg-white">
                        <option {{ old('status', $application->status) == 'Laboratory experiment stage' ? 'selected' : '' }}>Laboratory experiment stage</option>
                        <option {{ old('status', $application->status) == 'Pilot Testing' ? 'selected' : '' }}>Pilot Testing</option>
                        <option {{ old('status', $application->status) == 'Upscaled Testing stage' ? 'selected' : '' }}>Upscaled Testing stage</option>
                        <option {{ old('status', $application->status) == 'Commercialized technology' ? 'selected' : '' }}>Commercialized technology</option>
                    </select>
                </div>

                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-1">Research Projects Conducted</label>
                    <div id="projects-container" class="space-y-2">
                        {{-- Will be loaded by JavaScript --}}
                    </div>
                    <button type="button" onclick="addProjectRow()" class="mt-2 text-sm text-blue-600 hover:text-blue-800 font-semibold flex items-center">
                        <i class="fas fa-plus mr-1"></i> Add Project
                    </button>
                </div>

                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-1">Funding Agency</label>
                    <div id="funding-container" class="space-y-2">
                        {{-- Will be loaded by JavaScript --}}
                    </div>
                    <button type="button" onclick="addFundingRow()" class="mt-2 text-sm text-blue-600 hover:text-blue-800 font-semibold flex items-center">
                        <i class="fas fa-plus mr-1"></i> Add Agency
                    </button>
                </div>
            </div>
        </div>

        <div class="p-8 border-b border-gray-100 bg-gray-50">
            <h3 class="text-lg font-bold text-blue-800 mb-6 flex items-center">
                <span class="bg-blue-100 text-blue-600 w-8 h-8 rounded-full flex items-center justify-center mr-3 text-sm">4</span>
                Personnel & Ownership
            </h3>

            <div class="space-y-6">
                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-3">Technology Generators / Inventors</label>
                    <div id="inventors-container" class="space-y-4">
                        {{-- Will be loaded by JavaScript --}}
                    </div>
                    <button type="button" onclick="addInventorRow()" class="mt-3 text-sm text-blue-600 hover:text-blue-800 font-semibold flex items-center">
                        <i class="fas fa-user-plus mr-2"></i> Add Another Inventor
                    </button>
                </div>

                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-1">College/ Office/ Unit</label>
                    <input type="text" name="college_unit" value="{{ old('college_unit', $application->college_unit) }}" class="w-full border border-gray-300 rounded-lg p-3">
                </div>

                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-1">Technology Owner/s</label>
                    <input type="text" name="owner" value="{{ old('owner', $application->owner) }}" class="w-full border border-gray-300 rounded-lg p-3">
                </div>
            </div>
        </div>

        <div class="p-8">
            <h3 class="text-lg font-bold text-blue-800 mb-6 flex items-center">
                <span class="bg-blue-100 text-blue-600 w-8 h-8 rounded-full flex items-center justify-center mr-3 text-sm">5</span>
                Commercialization & Transfer
            </h3>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-1">Technology Transfer Plan</label>
                    <select name="transfer_plan" class="w-full border border-gray-300 rounded-lg p-3 bg-white">
                        <option {{ old('transfer_plan', $application->transfer_plan) == 'Commercialization' ? 'selected' : '' }}>Commercialization</option>
                        <option {{ old('transfer_plan', $application->transfer_plan) == 'Extension' ? 'selected' : '' }}>Extension</option>
                        <option {{ old('transfer_plan', $application->transfer_plan) == 'Deployment' ? 'selected' : '' }}>Deployment</option>
                    </select>
                </div>

                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-1">Existing or Potential Adopters</label>
                    <select name="adopters" class="w-full border border-gray-300 rounded-lg p-3 bg-white">
                        <option {{ old('adopters', $application->adopters) == 'Farmers' ? 'selected' : '' }}>Farmers</option>
                        <option {{ old('adopters', $application->adopters) == 'Manufacturers' ? 'selected' : '' }}>Manufacturers</option>
                        <option {{ old('adopters', $application->adopters) == 'Fisherfolks' ? 'selected' : '' }}>Fisherfolks</option>
                        <option {{ old('adopters', $application->adopters) == 'LGUs' ? 'selected' : '' }}>LGUs</option>
                        <option {{ old('adopters', $application->adopters) == 'Others' ? 'selected' : '' }}>Others</option>
                    </select>
                </div>
            </div>

            <div class="mt-6 p-5 border border-dashed border-gray-300 rounded-lg bg-gray-50">
                <h4 class="text-sm font-bold text-gray-700 mb-3 border-b pb-2">If for Extension or Deployment:</h4>
                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-1">Transfer Status</label>
                    <textarea name="transfer_status" rows="2" class="w-full border border-gray-300 rounded-lg p-3">{{ old('transfer_status', $application->transfer_status) }}</textarea>
                </div>
            </div>

            <div class="mt-6 p-5 border border-dashed border-blue-300 rounded-lg bg-blue-50">
                <h4 class="text-sm font-bold text-blue-800 mb-3 border-b border-blue-200 pb-2">If for Commercialization:</h4>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-1">IP Type</label>
                        <select name="ip_type" class="w-full border border-gray-300 rounded-lg p-3 bg-white">
                            <option {{ old('ip_type', $application->ip_type) == 'Utility Model' ? 'selected' : '' }}>Utility Model</option>
                            <option {{ old('ip_type', $application->ip_type) == 'Patent' ? 'selected' : '' }}>Patent</option>
                            <option {{ old('ip_type', $application->ip_type) == 'Copyright & Related Rights' ? 'selected' : '' }}>Copyright & Related Rights</option>
                        </select>
                    </div>
                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-1">IP Status</label>
                        <select name="ip_status" class="w-full border border-gray-300 rounded-lg p-3 bg-white">
                            <option {{ old('ip_status', $application->ip_status) == 'Filed, not yet granted' ? 'selected' : '' }}>Filed, not yet granted</option>
                            <option {{ old('ip_status', $application->ip_status) == 'Active' ? 'selected' : '' }}>Active</option>
                            <option {{ old('ip_status', $application->ip_status) == 'Expired' ? 'selected' : '' }}>Expired</option>
                            <option {{ old('ip_status', $application->ip_status) == 'Withdrawn' ? 'selected' : '' }}>Withdrawn</option>
                            <option {{ old('ip_status', $application->ip_status) == 'Granted' ? 'selected' : '' }}>Granted</option>
                            <option {{ old('ip_status', $application->ip_status) == 'Pending' ? 'selected' : '' }}>Pending</option>
                            <option {{ old('ip_status', $application->ip_status) == 'Abandoned' ? 'selected' : '' }}>Abandoned </option>
                        </select>
                    </div>
                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-1">Application/ Registration No.</label>
                        <input type="text" name="registration_no" value="{{ old('registration_no', $application->registration_no) }}" class="w-full border border-gray-300 rounded-lg p-3">
                    </div>
                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-1">Commercialization Status</label>
                        <textarea name="commercialization_status" rows="2" class="w-full border border-gray-300 rounded-lg p-3">{{ old('commercialization_status', $application->commercialization_status) }}</textarea>
                    </div>
                </div>
            </div>
        </div>

        <div class="bg-gray-50 px-8 py-5 border-t border-gray-200 flex justify-end space-x-4">
            <a href="{{ route('applications.show', $application->id) }}" class="px-6 py-2 rounded-lg text-gray-600 hover:bg-gray-200 transition">Cancel</a>
            <button type="submit" class="px-6 py-2 bg-blue-700 text-white rounded-lg font-bold hover:bg-blue-800 shadow-md transition transform hover:-translate-y-0.5">
                <i class="fas fa-save mr-2"></i> Update Application
            </button>
        </div>
    </form>
</div>

<script>
    // Same JavaScript from create.blade.php
    const commodities = {
        'CROPS': ['Abaca', 'Avocado', 'Banana', 'Blue pea', 'Cacao', 'Cashew', 'Citrus', 'Coconut', 'Coffee', 'Corn', 'Eggplant', 'Mango', 'Mushroom', 'Onion', 'Rice', 'Sugarcane', 'Vegetables'],
        'LIVESTOCK': ['Carabao-Dairy', 'Carabao-Meat', 'Cattle-Dairy', 'Cattle-Meat', 'Goat', 'Poultry-Chicken (meat)', 'Poultry-Chicken (eggs)', 'Swine', 'Native Animals-Chicken'],
        'INLAND_AQUATIC': ['Milkfish', 'Tilapia', 'Mangrove Crab', 'Shrimp', 'Freshwater fishes', 'Shellfish - Mussel'],
        'MARINE_AQUATIC': ['Tuna', 'Sardines', 'Seaweeds', 'Blue Swimming Crab', 'Sea cucumber', 'Abalone'],
        'FORESTRY': ['Bamboo', 'Rattan', 'Rubber', 'Tiger Grass', 'Industrial Tree Plantation'],
        'ENVIRONMENTAL_SERVICES': ['Biodiversity-Ecosystem', 'Biodiversity-Ecotourism', 'Climate Change', 'Watershed'],
        'OTHERS': ['Agricultural Waste', 'Animal Waste', 'Charcoal', 'Metal/Steel', 'Food Processing']
    };

    // Existing data from the database
    const existingClassifications = @json($application->classifications);
    const existingProjects = @json($application->researchProjects);
    const existingFunding = @json($application->fundingAgencies);
    const existingInventors = @json($application->inventors);

    document.addEventListener('DOMContentLoaded', function() {
        // Load existing classifications
        if (existingClassifications.length > 0) {
            existingClassifications.forEach(classification => {
                addClassificationRow(classification.industry_sector, classification.commodity);
            });
        } else {
            addClassificationRow();
        }

        // Load existing projects
        if (existingProjects.length > 0) {
            existingProjects.forEach(project => {
                addProjectRow(project.project_title);
            });
        } else {
            addProjectRow();
        }

        // Load existing funding
        if (existingFunding.length > 0) {
            existingFunding.forEach(funding => {
                addFundingRow(funding.agency_name);
            });
        } else {
            addFundingRow();
        }

        // Load existing inventors
        if (existingInventors.length > 0) {
            existingInventors.forEach(inventor => {
                addInventorRow(inventor.name, inventor.contact_number, inventor.email);
            });
        } else {
            addInventorRow();
        }
    });

    function addClassificationRow(sector = '', commodity = '') {
        const container = document.getElementById('classification-container');
        const rowId = 'class-row-' + Date.now();
        
        const html = `
            <div id="${rowId}" class="p-4 border border-blue-100 rounded-lg bg-blue-50 relative animate-fade-in">
                ${container.children.length > 0 ? `<button type="button" onclick="removeRow('${rowId}')" class="absolute top-2 right-2 text-red-400 hover:text-red-600"><i class="fas fa-times"></i></button>` : ''}
                
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div>
                        <label class="text-xs font-bold text-gray-500 uppercase mb-1 block">Industry / Sector</label>
                        <select name="industry_sector[]" onchange="handleSectorChange(this)" class="input-mode-select w-full border border-gray-300 rounded p-2 bg-white text-sm">
                            <option value="">Select Sector...</option>
                            <option value="CROPS" ${sector === 'CROPS' ? 'selected' : ''}>Crops</option>
                            <option value="LIVESTOCK" ${sector === 'LIVESTOCK' ? 'selected' : ''}>Livestock</option>
                            <option value="INLAND_AQUATIC" ${sector === 'INLAND_AQUATIC' ? 'selected' : ''}>Inland Aquatic</option>
                            <option value="MARINE_AQUATIC" ${sector === 'MARINE_AQUATIC' ? 'selected' : ''}>Marine Aquatic</option>
                            <option value="FORESTRY" ${sector === 'FORESTRY' ? 'selected' : ''}>Forestry</option>
                            <option value="ENVIRONMENTAL_SERVICES" ${sector === 'ENVIRONMENTAL_SERVICES' ? 'selected' : ''}>Environmental Services</option>
                            <option value="OTHERS" ${sector === 'OTHERS' ? 'selected' : ''}>Others</option>
                        </select>
                    </div>

                    <div>
                        <label class="text-xs font-bold text-gray-500 uppercase mb-1 block">Commodity</label>
                        <select name="commodity[]" class="commodity-select w-full border border-gray-300 rounded p-2 bg-white text-sm">
                            <option value="">Select Commodity...</option>
                        </select>
                    </div>
                </div>
            </div>
        `;
        container.insertAdjacentHTML('beforeend', html);
        
        // If sector is provided, populate commodities
        if (sector) {
            const row = document.getElementById(rowId);
            const sectorSelect = row.querySelector('select[name="industry_sector[]"]');
            const commoditySelect = row.querySelector('.commodity-select');
            
            if (commodities[sector]) {
                commodities[sector].forEach(item => {
                    const option = document.createElement('option');
                    option.value = item;
                    option.text = item;
                    if (item === commodity) option.selected = true;
                    commoditySelect.appendChild(option);
                });
            }
        }
    }

    function handleSectorChange(selectElement) {
        const row = selectElement.closest('div[id^="class-row-"]');
        const commoditySelect = row.querySelector('.commodity-select');
        const selectedSector = selectElement.value;

        commoditySelect.innerHTML = '<option value="">Select Commodity...</option>';

        if (selectedSector && commodities[selectedSector]) {
            commodities[selectedSector].forEach(item => {
                const option = document.createElement('option');
                option.value = item;
                option.text = item;
                commoditySelect.appendChild(option);
            });
        }
    }

    function addProjectRow(title = '') {
        const container = document.getElementById('projects-container');
        const html = `
            <div class="flex items-center space-x-2 animate-fade-in">
                <textarea name="research_projects[]" rows="1" class="w-full border border-gray-300 rounded p-2 text-sm" placeholder="Project Title">${title}</textarea>
                ${container.children.length > 0 ? `<button type="button" onclick="this.parentElement.remove()" class="text-red-400 hover:text-red-600"><i class="fas fa-trash"></i></button>` : ''}
            </div>`;
        container.insertAdjacentHTML('beforeend', html);
    }

    function addFundingRow(agency = '') {
        const container = document.getElementById('funding-container');
        const html = `
            <div class="flex items-center space-x-2 animate-fade-in">
                <input type="text" name="funding_agency[]" value="${agency}" class="w-full border border-gray-300 rounded p-2 text-sm" placeholder="Agency Name">
                ${container.children.length > 0 ? `<button type="button" onclick="this.parentElement.remove()" class="text-red-400 hover:text-red-600"><i class="fas fa-trash"></i></button>` : ''}
            </div>`;
        container.insertAdjacentHTML('beforeend', html);
    }

    function addInventorRow(name = '', contact = '', email = '') {
        const container = document.getElementById('inventors-container');
        const rowId = 'inv-row-' + Date.now();
        const html = `
            <div id="${rowId}" class="flex flex-wrap md:flex-nowrap items-start gap-2 p-3 bg-white border border-gray-200 rounded animate-fade-in">
                <div class="w-full md:w-1/2">
                    <input type="text" name="inventors[]" value="${name}" class="w-full border border-gray-300 rounded p-2 text-sm" placeholder="Full Name">
                </div>
                <div class="w-full md:w-1/4">
                    <input type="text" name="contact_number[]" value="${contact}" class="w-full border border-gray-300 rounded p-2 text-sm" placeholder="Contact #">
                </div>
                <div class="w-full md:w-1/4">
                    <input type="email" name="email[]" value="${email}" class="w-full border border-gray-300 rounded p-2 text-sm" placeholder="Email Address">
                </div>
                ${container.children.length > 0 ? `<button type="button" onclick="removeRow('${rowId}')" class="text-red-400 hover:text-red-600 mt-2"><i class="fas fa-trash"></i></button>` : ''}
            </div>`;
        container.insertAdjacentHTML('beforeend', html);
    }

    function removeRow(id) {
        document.getElementById(id).remove();
    }

    function toggleDocType(type) {
        const linkInput = document.getElementById('doc_link_input');
        const fileInput = document.getElementById('doc_file_input');
        if (type === 'link') {
            linkInput.classList.remove('hidden');
            fileInput.classList.add('hidden');
        } else {
            linkInput.classList.add('hidden');
            fileInput.classList.remove('hidden');
        }
    }
</script>

<style>
    @keyframes fade-in {
        from { opacity: 0; transform: translateY(-5px); }
        to { opacity: 1; transform: translateY(0); }
    }
    .animate-fade-in {
        animation: fade-in 0.3s ease-out;
    }
</style>
@endsection