@extends('layouts.app')

@section('content')
<div class="max-w-6xl mx-auto pb-24">
    <div class="flex justify-between items-center mb-8">
        <div>
            <h1 class="text-3xl font-bold text-gray-800">New Technology Application</h1>
            <p class="text-gray-500 mt-1">Register detailed IP and technology data</p>
        </div>
        <a href="/dashboard" class="text-gray-500 hover:text-blue-600 font-medium transition">
            <i class="fas fa-arrow-left mr-2"></i> Back to Dashboard
        </a>
    </div>

    <form action="{{ route('applications.store') }}" method="POST" enctype="multipart/form-data" class="bg-white rounded-xl shadow-lg border border-gray-200">
        @csrf

        {{-- Section 1: Identification --}}
        <div class="p-8 border-b border-gray-100">
            <h3 class="text-lg font-bold text-blue-800 mb-6 flex items-center">
                <span class="bg-blue-100 text-blue-600 w-8 h-8 rounded-full flex items-center justify-center mr-3 text-sm">1</span>
                Identification & Classification
            </h3>
            
            <div class="space-y-6">
                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-1">
                        Technology Title
                        <span class="relative group ml-1">
                            <i class="fas fa-question-circle text-gray-400 cursor-help hover:text-blue-500"></i>
                            <span class="hidden group-hover:block absolute bottom-full left-1/2 -translate-x-1/2 mb-2 w-64 p-3 bg-gray-900 text-white text-xs rounded-lg shadow-xl z-50 text-center">
                                The technical title of the technology
                                <svg class="absolute text-gray-900 h-2 w-full left-0 top-full" x="0px" y="0px" viewBox="0 0 255 255"><polygon class="fill-current" points="0,0 127.5,127.5 255,0"/></svg>
                            </span>
                        </span>
                    </label>
                    <input type="text" name="title" class="w-full border border-gray-300 rounded-lg p-3 focus:ring-2 focus:ring-blue-500 outline-none" required>
                </div>

                <div class="bg-gray-50 p-4 rounded-lg border border-gray-200">
                    <label class="block text-sm font-bold text-gray-700 mb-3">Industry & Commodity Classification</label>
                    <div id="classification-container" class="space-y-3"></div>
                    <button type="button" onclick="addClassificationRow()" class="mt-3 text-sm text-blue-600 hover:text-blue-800 font-semibold flex items-center">
                        <i class="fas fa-plus-circle mr-2"></i> Add Another Industry/Commodity
                    </button>
                </div>

                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-1">Technology Category</label>
                    <select name="category" class="w-full border border-gray-300 rounded-lg p-3 bg-white">
                        <option value="">Select Category...</option>
                        <optgroup label="CROPS">
                            <option>Crop production systems research - Smart farming approaches</option>
                            <option>Crop production systems research - Development of climate-resilient technologies</option>
                            <option>Crop production systems research - Off-season production and cultivation</option>
                            <option>Crop production systems research - Decision support systems</option>
                            <option>Cultural Management Practices - Soil health, nutrient and water management</option>
                            <option>Cultural Management Practices - Development of biofertilizers and soil fertility enhancers</option>
                            <option>Cultural Management Practices - Development of eco-friendly pest and disease management and control strategies</option>
                            <option>Cultural Management Practices - Organic Agriculture</option>
                            <option>Cultural Management Practices - Development of crop disease diagnostic kits/techniques and disease management protocols</option>
                            <option>Germplasm evaluation, conservation, utilization and management</option>
                            <option>Production of good quality seeds and planting materials</option>
                            <option>Postharvest, processing and product development</option>
                            <option>Varietal improvement and selection</option>
                        </optgroup>
                        <optgroup label="LIVESTOCK">
                            <option>Breed development and genetic improvement</option>
                            <option>Conservation and improvement of native animals</option>
                            <option>Detection of chemical residues and anti-microbial resistance</option>
                            <option>Nutrition, feeds and feeding system</option>
                            <option>Processing and product development</option>
                            <option>Production and management decision support systems</option>
                            <option>Reproductive biotechniques for priority livestock species</option>
                            <option>Vaccine, biologics and diagnostics development</option>
                        </optgroup>
                        <optgroup label="AQUATIC R&D AGENDA">
                            <option>Application of genomics in aquatic species</option>
                            <option>New cultivable species for culture</option>
                            <option>Development/Refinement of culture systems</option>
                            <option>Fish health, disease diagnostics and management</option>
                            <option>Nutrition, feeds and feeding systems</option>
                            <option>Postharvest handling and processing</option>
                            <option>Mechanization and automated systems</option>
                            <option>Fishkill warning and mitigation systems</option>
                            <option>Management of fisheries</option>
                        </optgroup>
                        <optgroup label="FORESTRY">
                            <option>Development and sustainable management practices</option>
                            <option>High yielding varieties (HYVs) of priority timber</option>
                            <option>Production protocols for timber materials</option>
                            <option>Sustainable harvesting and postharvest techniques</option>
                        </optgroup>
                    </select>
                </div>

                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-1">Year Developed</label>
                    <input type="number" name="year_developed" class="w-full border border-gray-300 rounded-lg p-3" placeholder="YYYY">
                </div>
            </div>
        </div>

        {{-- Section 2: Details --}}
        <div class="p-8 border-b border-gray-100 bg-gray-50">
            <h3 class="text-lg font-bold text-blue-800 mb-6 flex items-center">
                <span class="bg-blue-100 text-blue-600 w-8 h-8 rounded-full flex items-center justify-center mr-3 text-sm">2</span>
                Details & Documentation
            </h3>
            <div class="space-y-6">
                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-1">Technology Description</label>
                    <textarea name="description" rows="4" class="w-full border border-gray-300 rounded-lg p-3"></textarea>
                </div>
                <div class="bg-white p-6 rounded-lg border border-gray-200 shadow-sm">
                    <label class="block text-sm font-bold text-gray-800 mb-3">Tech Documents</label>
                    <div class="flex items-center space-x-6 mb-4">
                        <label class="flex items-center cursor-pointer">
                            <input type="radio" name="doc_type" value="link" checked onclick="toggleDocType('link')" class="form-radio text-blue-600 h-4 w-4">
                            <span class="ml-2 text-sm text-gray-700">Google Drive Link</span>
                        </label>
                        <label class="flex items-center cursor-pointer">
                            <input type="radio" name="doc_type" value="file" onclick="toggleDocType('file')" class="form-radio text-blue-600 h-4 w-4">
                            <span class="ml-2 text-sm text-gray-700">Upload File</span>
                        </label>
                    </div>
                    <div id="doc_link_input">
                        <input type="url" name="drive_link" class="w-full border border-gray-300 rounded-lg p-3" placeholder="https://drive.google.com/...">
                    </div>
                    <div id="doc_file_input" class="hidden">
                        <input type="file" name="document_file" class="w-full border border-gray-300 rounded-lg p-3 text-sm text-gray-500 file:mr-4 file:py-2 file:px-4 file:rounded-full file:border-0 file:text-sm file:font-semibold file:bg-blue-50 file:text-blue-700 hover:file:bg-blue-100">
                    </div>
                </div>
            </div>
        </div>

        {{-- Section 3: Status --}}
        <div class="p-8 border-b border-gray-100">
            <h3 class="text-lg font-bold text-blue-800 mb-6 flex items-center">
                <span class="bg-blue-100 text-blue-600 w-8 h-8 rounded-full flex items-center justify-center mr-3 text-sm">3</span>
                Status & Research
            </h3>
            <div class="space-y-6">
                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-1">Technology Status</label>
                    <select name="status" class="w-full border border-gray-300 rounded-lg p-3 bg-white">
                        <option>Laboratory experiment stage</option>
                        <option>Pilot Testing</option>
                        <option>Upscaled Testing stage</option>
                        <option>Commercialized technology</option>
                    </select>
                </div>
                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-1">Research Projects Conducted</label>
                    <div id="projects-container" class="space-y-2"></div>
                    <button type="button" onclick="addProjectRow()" class="mt-2 text-sm text-blue-600 hover:text-blue-800 font-semibold flex items-center">
                        <i class="fas fa-plus mr-1"></i> Add Project
                    </button>
                </div>
                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-1">Funding Agency</label>
                    <div id="funding-container" class="space-y-2"></div>
                    <button type="button" onclick="addFundingRow()" class="mt-2 text-sm text-blue-600 hover:text-blue-800 font-semibold flex items-center">
                        <i class="fas fa-plus mr-1"></i> Add Agency
                    </button>
                </div>
            </div>
        </div>

        {{-- Section 4: Personnel --}}
        <div class="p-8 border-b border-gray-100 bg-gray-50">
            <h3 class="text-lg font-bold text-blue-800 mb-6 flex items-center">
                <span class="bg-blue-100 text-blue-600 w-8 h-8 rounded-full flex items-center justify-center mr-3 text-sm">4</span>
                Personnel & Ownership
            </h3>
            <div class="space-y-6">
                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-3">Technology Generators / Inventors</label>
                    <div id="inventors-container" class="space-y-4"></div>
                    <button type="button" onclick="addInventorRow()" class="mt-3 text-sm text-blue-600 hover:text-blue-800 font-semibold flex items-center">
                        <i class="fas fa-user-plus mr-2"></i> Add Another Inventor
                    </button>
                </div>
                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-1">College/ Office/ Unit</label>
                    <input type="text" name="college_unit" class="w-full border border-gray-300 rounded-lg p-3">
                </div>
                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-1">Technology Owner/s</label>
                    <input type="text" name="owner" class="w-full border border-gray-300 rounded-lg p-3">
                </div>
            </div>
        </div>

        {{-- Section 5: Commercialization & Transfer (FIXED VISIBILITY) --}}
        <div class="p-8">
            <h3 class="text-lg font-bold text-blue-800 mb-6 flex items-center">
                <span class="bg-blue-100 text-blue-600 w-8 h-8 rounded-full flex items-center justify-center mr-3 text-sm">5</span>
                Commercialization & Transfer
            </h3>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-1">Technology Transfer Plan</label>
                    <select name="transfer_plan" id="transfer_plan" onchange="toggleTransferSections()" class="w-full border border-gray-300 rounded-lg p-3 bg-white">
                        <option value="Commercialization">Commercialization</option>
                        <option value="Extension">Extension</option>
                        <option value="Deployment">Deployment</option>
                    </select>
                </div>
                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-1">Existing or Potential Adopters</label>
                    <select name="adopters" class="w-full border border-gray-300 rounded-lg p-3 bg-white">
                        <option>Farmers</option>
                        <option>Manufacturers</option>
                        <option>Fisherfolks</option>
                        <option>LGUs</option>
                        <option>Others</option>
                    </select>
                </div>
            </div>

            <div id="extension_deployment_section" class="mt-6 p-5 border border-dashed border-gray-300 rounded-lg bg-gray-50 hidden">
                <h4 class="text-sm font-bold text-gray-700 mb-3 border-b pb-2">If for Extension or Deployment:</h4>
                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-1">Transfer Status (Include Adopters/Beneficiaries)</label>
                    <textarea name="transfer_status" rows="2" class="w-full border border-gray-300 rounded-lg p-3"></textarea>
                </div>
            </div>

            <div id="commercialization_section" class="mt-6 p-5 border border-dashed border-blue-300 rounded-lg bg-blue-50">
                <h4 class="text-sm font-bold text-blue-800 mb-3 border-b border-blue-200 pb-2">If for Commercialization:</h4>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-1">IP Type</label>
                        <select name="ip_type" class="w-full border border-gray-300 rounded-lg p-3 bg-white">
                            <option>Utility Model</option>
                            <option>Patent</option>
                            <option>Copyright & Related Rights</option>
                        </select>
                    </div>
                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-1">IP Status</label>
                        <select name="ip_status" class="w-full border border-gray-300 rounded-lg p-3 bg-white">
                            <option>Filed, not yet granted</option>
                            <option>Active</option>
                            <option>Expired</option>
                            <option>Withdrawn</option>
                            <option>Pending</option>
                            <option>Granted</option>
                            <option>Abandoned</option>
                        </select>
                    </div>
                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-1">Application/ Registration No.</label>
                        <input type="text" name="registration_no" class="w-full border border-gray-300 rounded-lg p-3">
                    </div>
                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-1">Commercialization Status</label>
                        <textarea name="commercialization_status" rows="2" class="w-full border border-gray-300 rounded-lg p-3"></textarea>
                    </div>
                </div>
            </div>
        </div>

        <div class="bg-gray-50 px-8 py-5 border-t border-gray-200 flex justify-end space-x-4">
            <a href="/dashboard" class="px-6 py-2 rounded-lg text-gray-600 hover:bg-gray-200 transition">Cancel</a>
            <button type="submit" class="px-6 py-2 bg-blue-700 text-white rounded-lg font-bold hover:bg-blue-800 shadow-md transition transform hover:-translate-y-0.5">
                Save Application
            </button>
        </div>
    </form>
</div>

<script>
    const commodities = {
        'CROPS': ['Abaca', 'Avocado', 'Banana', 'Blue pea', 'Cacao', 'Cashew', 'Citrus', 'Coconut', 'Coffee', 'Corn', 'Rice', 'Sugarcane', 'Vegetables'],
        'LIVESTOCK': ['Carabao-Dairy', 'Carabao-Meat', 'Cattle-Dairy', 'Cattle-Meat', 'Goat', 'Swine', 'Native Animals-Chicken'],
        'INLAND_AQUATIC': ['Milkfish', 'Tilapia', 'Mangrove Crab', 'Shrimp', 'Freshwater fishes', 'Shellfish - Mussel'],
        'MARINE_AQUATIC': ['Tuna', 'Sardines', 'Seaweeds', 'Blue Swimming Crab', 'Sea cucumber', 'Abalone'],
        'FORESTRY': ['Bamboo', 'Rattan', 'Rubber', 'Tiger Grass', 'Industrial Tree Plantation'],
        'ENVIRONMENTAL_SERVICES': ['Biodiversity-Ecosystem', 'Biodiversity-Ecotourism', 'Climate Change', 'Watershed'],
        'OTHERS': ['Agricultural Waste', 'Animal Waste', 'Charcoal', 'Metal/Steel', 'Food Processing']
    };

    document.addEventListener('DOMContentLoaded', function() {
        addClassificationRow();
        addProjectRow();
        addFundingRow();
        addInventorRow();
        toggleTransferSections(); // Initialize Section 5 visibility
    });

    // Toggle logic for Section 5
    function toggleTransferSections() {
        const plan = document.getElementById('transfer_plan').value;
        const extSection = document.getElementById('extension_deployment_section');
        const commSection = document.getElementById('commercialization_section');

        if (plan === 'Extension' || plan === 'Deployment') {
            extSection.classList.remove('hidden');
            commSection.classList.add('hidden');
        } else if (plan === 'Commercialization') {
            extSection.classList.add('hidden');
            commSection.classList.remove('hidden');
        }
    }

    function addClassificationRow() {
        const container = document.getElementById('classification-container');
        const rowId = 'class-row-' + Date.now();
        const html = `
            <div id="${rowId}" class="p-4 border border-blue-100 rounded-lg bg-blue-50 relative animate-fade-in">
                ${container.children.length > 0 ? `<button type="button" onclick="removeRow('${rowId}')" class="absolute top-2 right-2 text-red-400 hover:text-red-600"><i class="fas fa-times"></i></button>` : ''}
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div>
                        <div class="flex justify-between items-center mb-1">
                            <label class="text-xs font-bold text-gray-500 uppercase">Industry / Sector</label>
                            <button type="button" onclick="toggleManualInput(this, 'industry')" class="text-xs text-blue-600 hover:underline">Manual Type</button>
                        </div>
                        <select name="industry_sector[]" onchange="handleSectorChange(this)" class="input-mode-select w-full border border-gray-300 rounded p-2 bg-white text-sm">
                            <option value="">Select Sector...</option>
                            <option value="CROPS">Crops</option>
                            <option value="LIVESTOCK">Livestock</option>
                            <option value="INLAND_AQUATIC">Inland Aquatic</option>
                            <option value="MARINE_AQUATIC">Marine Aquatic</option>
                            <option value="FORESTRY">Forestry</option>
                            <option value="ENVIRONMENTAL_SERVICES">Environmental Services</option>
                            <option value="OTHERS">Others</option>
                        </select>
                        <div class="input-mode-manual hidden flex items-center">
                            <input type="text" name="industry_sector_manual[]" class="w-full border border-gray-300 rounded p-2 text-sm" placeholder="Type Sector here...">
                            <button type="button" onclick="toggleManualInput(this, 'industry')" class="ml-2 text-gray-400"><i class="fas fa-undo"></i></button>
                        </div>
                    </div>
                    <div>
                        <div class="flex justify-between items-center mb-1">
                            <label class="text-xs font-bold text-gray-500 uppercase">Commodity</label>
                            <button type="button" onclick="toggleManualInput(this, 'commodity')" class="text-xs text-blue-600 hover:underline">Manual Type</button>
                        </div>
                        <select name="commodity[]" class="commodity-select input-mode-select w-full border border-gray-300 rounded p-2 bg-gray-100 text-sm text-gray-500" disabled>
                            <option value="">Select Sector First</option>
                        </select>
                        <div class="input-mode-manual hidden flex items-center">
                            <input type="text" name="commodity_manual[]" class="w-full border border-gray-300 rounded p-2 text-sm" placeholder="Type Commodity here...">
                            <button type="button" onclick="toggleManualInput(this, 'commodity')" class="ml-2 text-gray-400"><i class="fas fa-undo"></i></button>
                        </div>
                    </div>
                </div>
            </div>`;
        container.insertAdjacentHTML('beforeend', html);
    }

    function handleSectorChange(selectElement) {
        const row = selectElement.closest('div[id^="class-row-"]');
        const commoditySelect = row.querySelector('.commodity-select');
        const selectedSector = selectElement.value;
        commoditySelect.innerHTML = '<option value="">Select Commodity...</option>';
        if (selectedSector && commodities[selectedSector]) {
            commoditySelect.disabled = false;
            commoditySelect.classList.remove('bg-gray-100', 'text-gray-500');
            commoditySelect.classList.add('bg-white', 'text-gray-900');
            commodities[selectedSector].forEach(item => {
                const option = document.createElement('option');
                option.value = item;
                option.text = item;
                commoditySelect.appendChild(option);
            });
        } else {
            commoditySelect.disabled = true;
            commoditySelect.classList.add('bg-gray-100', 'text-gray-500');
        }
    }

    function toggleManualInput(btn, type) {
        const container = btn.closest('div').parentElement;
        const selectMode = container.querySelector('.input-mode-select');
        const manualMode = container.querySelector('.input-mode-manual');
        const linkText = container.querySelector('button.text-xs');
        if (manualMode.classList.contains('hidden')) {
            manualMode.classList.remove('hidden');
            selectMode.classList.add('hidden');
            if(linkText) linkText.classList.add('hidden');
            selectMode.disabled = true;
        } else {
            manualMode.classList.add('hidden');
            selectMode.classList.remove('hidden');
            if(linkText) linkText.classList.remove('hidden');
            selectMode.disabled = false;
        }
    }

    function addProjectRow() {
        const container = document.getElementById('projects-container');
        const html = `<div class="flex items-center space-x-2 animate-fade-in"><textarea name="research_projects[]" rows="1" class="w-full border border-gray-300 rounded p-2 text-sm" placeholder="Project Title"></textarea>${container.children.length > 0 ? `<button type="button" onclick="this.parentElement.remove()" class="text-red-400"><i class="fas fa-trash"></i></button>` : ''}</div>`;
        container.insertAdjacentHTML('beforeend', html);
    }

    function addFundingRow() {
        const container = document.getElementById('funding-container');
        const html = `<div class="flex items-center space-x-2 animate-fade-in"><input type="text" name="funding_agency[]" class="w-full border border-gray-300 rounded p-2 text-sm" placeholder="Agency Name">${container.children.length > 0 ? `<button type="button" onclick="this.parentElement.remove()" class="text-red-400"><i class="fas fa-trash"></i></button>` : ''}</div>`;
        container.insertAdjacentHTML('beforeend', html);
    }

    function addInventorRow() {
        const container = document.getElementById('inventors-container');
        const rowId = 'inv-row-' + Date.now();
        const html = `<div id="${rowId}" class="flex flex-wrap md:flex-nowrap items-start gap-2 p-3 bg-white border border-gray-200 rounded animate-fade-in"><div class="w-full md:w-1/2"><input type="text" name="inventors[]" class="w-full border border-gray-300 rounded p-2 text-sm" placeholder="Full Name"></div><div class="w-full md:w-1/4"><input type="text" name="contact_number[]" class="w-full border border-gray-300 rounded p-2 text-sm" placeholder="Contact #"></div><div class="w-full md:w-1/4"><input type="email" name="email[]" class="w-full border border-gray-300 rounded p-2 text-sm" placeholder="Email Address"></div>${container.children.length > 0 ? `<button type="button" onclick="removeRow('${rowId}')" class="text-red-400 mt-2"><i class="fas fa-trash"></i></button>` : ''}</div>`;
        container.insertAdjacentHTML('beforeend', html);
    }

    function removeRow(id) { document.getElementById(id).remove(); }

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
    @keyframes fade-in { from { opacity: 0; transform: translateY(-5px); } to { opacity: 1; transform: translateY(0); } }
    .animate-fade-in { animation: fade-in 0.3s ease-out; }
</style>
@endsection