@props([
    'categories' => [], // flat list with id, name, path, image_url
    'categoryTree' => [], // hierarchical tree [ { id, name, image_url, children: [ ... ] } ]
    'selectedId' => null,
    'inputName' => 'category_id',
    'required' => true,
])

@php
    $selectedCat = null;
    if ($selectedId) {
        $selectedCat = collect($categories)->firstWhere('id', (int) $selectedId);
    }
@endphp

<div 
    x-data="flipkartInlineCategorySelector({
        tree: @js($categoryTree),
        flat: @js($categories),
        initialId: @js($selectedId ?: ''),
        initialName: @js($selectedCat['name'] ?? ''),
        initialPath: @js(isset($selectedCat['path']) ? strip_tags(str_replace('&rarr;', '>', $selectedCat['path'])) : ''),
        initialImg: @js($selectedCat['image_url'] ?? asset('storage/categories/refrigerators-freezers.svg'))
    })"
    x-init="init()"
    class="rounded-2xl border border-slate-200/90 bg-white shadow-2xs overflow-hidden"
>
    <!-- Hidden input for standard form submission -->
    <input type="hidden" name="{{ $inputName }}" :value="selectedId" id="selected-category-input">

    <!-- Fallback standard select for automated tests / non-JS browsers (hidden visually) -->
    <select name="{{ $inputName }}_fallback" class="hidden" x-model="selectedId">
        <option value="">Select Category...</option>
        @foreach($categories as $c)
            <option value="{{ $c['id'] }}" {{ (string)$selectedId === (string)$c['id'] ? 'selected' : '' }}>
                {!! $c['path'] !!}
            </option>
        @endforeach
    </select>

    <!-- 1. Top Search Header -->
    <div class="p-3.5 border-b border-slate-100 bg-white space-y-2.5">
        <div class="flex items-center justify-between">
            <div class="flex items-center space-x-2 text-[#0056D2] font-bold text-sm">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 7v10a2 2 0 002 2h14a2 2 0 002-2V9a2 2 0 00-2-2h-6l-2-2H5a2 2 0 00-2 2z"/></svg>
                <span>Select Category</span>
            </div>
            <span class="text-[10px] font-bold text-slate-400 bg-slate-100 px-2 py-0.5 rounded-full" x-text="tree.length + ' Categories'"></span>
        </div>

        <!-- Global Search Bar -->
        <div class="relative">
            <input 
                type="text" 
                x-model="searchQuery" 
                @input.debounce.150ms="onSearchInput()"
                placeholder="Search category (e.g. Sarees, Mobiles, Cookware)..."
                class="w-full pl-9 pr-8 py-2 text-xs rounded-xl border border-slate-200 bg-slate-50/70 text-slate-900 placeholder:text-slate-400 focus:bg-white focus:border-[#0056D2] focus:ring-2 focus:ring-[#0056D2]/20 transition"
            >
            <svg class="w-4 h-4 text-slate-400 absolute left-3 top-2.5 pointer-events-none" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
            </svg>
            <button 
                type="button"
                x-show="searchQuery.length > 0"
                @click="searchQuery = ''; onSearchInput()"
                class="absolute right-3 top-2.5 text-slate-400 hover:text-slate-600 cursor-pointer"
            >
                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
            </button>
        </div>

        <!-- Breadcrumb / Active Status Banner -->
        <div class="flex items-center justify-between text-xs pt-1 border-t border-slate-100">
            <div class="flex items-center space-x-1.5 min-w-0">
                <span class="text-slate-400 font-bold uppercase tracking-wider text-[10px] shrink-0">Selected:</span>
                <span class="font-extrabold text-[#0056D2] truncate text-xs" x-text="currentBreadcrumb"></span>
            </div>

            <template x-if="selectedId">
                <div class="flex items-center space-x-1 text-emerald-600 text-[11px] font-bold shrink-0">
                    <svg class="w-3.5 h-3.5" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/></svg>
                    <span>Ready</span>
                </div>
            </template>
        </div>
    </div>

    <!-- 2. Live Search Results Dropdown -->
    <div x-show="searchQuery.trim().length >= 2" class="p-3 overflow-y-auto divide-y divide-slate-100 bg-white border-b border-slate-200" style="max-height: 400px; overflow-y: auto;">
        <div class="mb-2 text-xs font-bold text-slate-500 uppercase tracking-wider">
            Matching Categories (<span x-text="searchResults.length"></span> matches)
        </div>
        <template x-for="item in searchResults" :key="'sr-' + item.id">
            <button 
                type="button"
                @click="chooseFromSearch(item)"
                class="w-full text-left p-2.5 rounded-xl hover:bg-blue-50 border border-transparent hover:border-blue-200 transition flex items-center justify-between group cursor-pointer"
            >
                <div class="flex items-center space-x-2.5 min-w-0">
                    <div class="w-7 h-7 rounded-lg bg-slate-100 p-1 flex items-center justify-center shrink-0">
                        <img :src="item.image_url" class="w-full h-full object-contain" onerror="this.src='{{ asset('storage/categories/refrigerators-freezers.svg') }}'">
                    </div>
                    <div class="min-w-0">
                        <div class="text-xs font-bold text-slate-900 group-hover:text-[#0056D2]" x-text="item.name"></div>
                        <div class="text-[10px] text-slate-400 truncate" x-text="item.path"></div>
                    </div>
                </div>
                <span class="text-xs font-bold text-[#0056D2] opacity-0 group-hover:opacity-100 transition shrink-0">
                    &rarr;
                </span>
            </button>
        </template>
        <template x-if="searchResults.length === 0">
            <div class="text-center py-6 text-slate-400 text-xs">
                No matching categories found for "<span x-text="searchQuery"></span>".
            </div>
        </template>
    </div>

    <!-- 3. Side-by-Side Dual Inline Columns (Mobile drilldown back bar when category is chosen) -->
    <div x-show="activeRoot" x-cloak class="sm:hidden px-3 py-2 bg-blue-50 border-b border-blue-200 flex items-center justify-between text-xs">
        <button type="button" @click="activeRootId = null" class="font-bold text-[#0056D2] flex items-center gap-1 cursor-pointer">
            &larr; Choose Different Category
        </button>
        <span class="text-[11px] font-bold text-slate-700 truncate max-w-[150px]" x-text="activeRoot ? activeRoot.name : ''"></span>
    </div>

    <div class="grid grid-cols-1 divide-y divide-slate-200 bg-white" style="height: 480px; max-height: 480px; overflow: hidden;" :class="activeRoot ? 'sm:grid-cols-12 sm:divide-y-0 sm:divide-x' : ''">
        
        <!-- COLUMN 1: Category List (Hidden on mobile when subcategories are showing, visible on desktop) -->
        <div class="flex-col bg-white" style="height: 480px; max-height: 480px; overflow: hidden;" :class="activeRoot ? 'hidden sm:flex sm:col-span-5' : 'flex sm:col-span-12'">
            <div class="px-3 py-2 bg-slate-50 border-b border-slate-200 text-xs font-bold text-slate-700 flex items-center justify-between shrink-0" style="height: 40px;">
                <span>Category</span>
                <span class="text-[10px] font-semibold text-slate-400" x-text="filteredRoots.length + ' Categories'"></span>
            </div>

            <!-- Categories Scrollable List (Roots only) -->
            <div class="overflow-y-auto divide-y divide-slate-100" style="height: 440px; max-height: 440px; overflow-y: auto;">
                <template x-for="root in filteredRoots" :key="'root-' + root.id">
                    <button 
                        type="button" 
                        @click="selectRoot(root)"
                        class="w-full flex items-center justify-between p-2 text-left text-xs transition cursor-pointer group"
                        :class="activeRootId === root.id ? 'bg-[#EBF3FF] text-[#0056D2] font-bold border-l-4 border-[#0056D2]' : 'text-slate-700 hover:bg-slate-50'"
                    >
                        <div class="flex items-center space-x-2 min-w-0 truncate">
                            <div class="w-6 h-6 rounded-lg bg-white p-0.5 border border-slate-200/80 shrink-0 shadow-2xs flex items-center justify-center">
                                <img :src="root.image_url" class="w-full h-full object-contain" onerror="this.onerror=null; this.src='{{ asset('storage/categories/refrigerators-freezers.svg') }}'">
                            </div>
                            <span class="truncate text-xs" :class="activeRootId === root.id ? 'font-extrabold text-[#0056D2]' : 'font-semibold text-slate-800'" x-text="root.name"></span>
                        </div>
                        <svg class="w-3.5 h-3.5 text-slate-400 group-hover:text-slate-600 shrink-0 transform transition" :class="activeRootId === root.id ? 'text-[#0056D2] translate-x-0.5' : ''" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.2" d="M9 5l7 7-7 7"/></svg>
                    </button>
                </template>
            </div>
        </div>

        <!-- COLUMN 2: Subcategory List (Appears only when category is selected! NO search, NO verbose text) -->
        <div x-show="activeRoot" class="sm:col-span-7 flex flex-col bg-white" style="height: 480px; max-height: 480px; overflow: hidden;">
            <!-- Clean Header: Just Category name and Subcategory count -->
            <div class="px-2.5 py-2 bg-slate-50 border-b border-slate-200 text-xs font-bold text-slate-700 flex items-center justify-between shrink-0" style="height: 40px;">
                <div class="flex items-center space-x-1.5 truncate">
                    <span>Subcategory</span>
                    <span class="text-slate-300">&bull;</span>
                    <span class="text-[#0056D2] font-extrabold truncate" x-text="activeRoot ? activeRoot.name : ''"></span>
                </div>
                <span class="text-[10px] font-semibold text-slate-400 shrink-0" x-text="activeSubcategories.length + ' Items'"></span>
            </div>

            <!-- Subcategories Scrollable List ("slide kare to sari subcategory show ho", NO search bar) -->
            <div class="overflow-y-auto divide-y divide-slate-100 p-1.5 space-y-1" style="height: 440px; max-height: 440px; overflow-y: auto;">
                <template x-for="sub in activeSubcategories" :key="'sub-' + sub.id">
                    <button 
                        type="button"
                        @click="selectSub(sub)"
                        class="w-full text-left p-2 rounded-xl transition flex items-center justify-between border cursor-pointer group"
                        :class="String(selectedId) === String(sub.id) 
                            ? 'bg-[#E8F1FD] border-[#0056D2] text-[#0056D2] font-bold shadow-xs' 
                            : 'bg-slate-50/70 hover:bg-white border-slate-200 hover:border-blue-400 text-slate-800 hover:shadow-xs'"
                    >
                        <div class="min-w-0 pr-1.5">
                            <div class="text-xs truncate" :class="String(selectedId) === String(sub.id) ? 'font-extrabold text-[#0056D2]' : 'font-semibold text-slate-800'" x-text="sub.name"></div>
                            <div class="text-[10px] text-slate-400 mt-0.5">
                                <span x-text="sub.commission_rate ? sub.commission_rate + '% Fee' : 'Standard Rate'"></span>
                            </div>
                        </div>

                        <!-- Checkmark if selected -->
                        <template x-if="String(selectedId) === String(sub.id)">
                            <span class="w-5 h-5 rounded-full bg-[#0056D2] text-white flex items-center justify-center shrink-0 shadow-2xs font-bold text-[10px]">
                                ✓
                            </span>
                        </template>

                        <!-- Select button if not yet selected -->
                        <template x-if="String(selectedId) !== String(sub.id)">
                            <span class="text-[10px] font-bold text-slate-400 group-hover:text-[#0056D2] transition shrink-0">
                                Select &rarr;
                            </span>
                        </template>
                    </button>
                </template>

                <template x-if="activeSubcategories.length === 0">
                    <div class="text-center py-12 text-slate-400 text-xs">
                        No subcategories available.
                    </div>
                </template>
            </div>
        </div>
    </div>

    <!-- 4. Bottom Active Selection Confirmation Footer -->
    <div class="p-3 bg-slate-50 border-t border-slate-200 flex flex-col sm:flex-row sm:items-center justify-between gap-2 shrink-0">
        <div class="flex items-center space-x-2.5 min-w-0">
            <template x-if="selectedId">
                <div class="flex items-center space-x-2 min-w-0">
                    <span class="w-6 h-6 rounded-lg bg-emerald-100 text-emerald-700 flex items-center justify-center shrink-0 font-bold text-xs">
                        ✓
                    </span>
                    <div class="min-w-0">
                        <span class="text-[10px] font-black uppercase tracking-wider text-slate-400 block leading-tight">Selected Category:</span>
                        <div class="text-xs font-extrabold text-slate-900 truncate" x-text="selectedPath || selectedName"></div>
                    </div>
                </div>
            </template>
            <template x-if="!selectedId">
                <div class="text-xs text-slate-500 font-medium flex items-center space-x-1.5">
                    <span class="w-2 h-2 rounded-full bg-amber-400 shrink-0"></span>
                    <span>Please choose a category and subcategory above.</span>
                </div>
            </template>
        </div>

        <template x-if="selectedId">
            <div class="flex items-center space-x-2 shrink-0">
                <span class="text-[11px] font-mono font-bold text-slate-500 bg-white px-2 py-0.5 rounded-lg border border-slate-200" x-text="'ID: #' + selectedId"></span>
                <span class="text-[11px] font-bold text-emerald-700 bg-emerald-50 px-2 py-0.5 rounded-lg border border-emerald-200">Ready</span>
            </div>
        </template>
    </div>
</div>

<script>
function flipkartInlineCategorySelector(config) {
    return {
        tree: config.tree || [],
        flat: config.flat || [],
        selectedId: config.initialId || '',
        selectedName: config.initialName || '',
        selectedPath: config.initialPath || '',
        selectedImg: config.initialImg || '',
        
        searchQuery: '',
        searchResults: [],

        activeRootId: null,
        activeSubId: null,

        init() {
            if (this.selectedId) {
                this.locateCategoryInTree(this.selectedId);
            }
            // If selectedId is empty, activeRootId remains null so subcategory column only shows on category click!
        },

        get filteredRoots() {
            if (!this.searchQuery.trim()) return this.tree;
            const q = this.searchQuery.toLowerCase().trim();
            return this.tree.filter(r => r.name.toLowerCase().includes(q));
        },

        get activeRoot() {
            return this.tree.find(r => r.id === this.activeRootId) || null;
        },

        get activeSubcategories() {
            // STRICTLY returns ONLY the children of activeRoot (Never cross-category!)
            return this.activeRoot ? (this.activeRoot.children || []) : [];
        },

        get currentBreadcrumb() {
            if (!this.activeRoot) {
                return this.selectedPath || 'Please select category';
            }
            // Check if selected sub belongs to activeRoot
            const subUnderActiveRoot = this.activeSubcategories.find(s => String(s.id) === String(this.selectedId));
            if (subUnderActiveRoot) {
                return `${this.activeRoot.name} > ${subUnderActiveRoot.name}`;
            }
            return this.activeRoot.name;
        },

        locateCategoryInTree(catId) {
            const idNum = Number(catId);
            for (const root of this.tree) {
                if (root.id === idNum) {
                    this.activeRootId = root.id;
                    return;
                }
                for (const sub of (root.children || [])) {
                    if (sub.id === idNum) {
                        this.activeRootId = root.id;
                        this.activeSubId = sub.id;
                        return;
                    }
                }
            }
        },

        selectRoot(root) {
            this.activeRootId = root.id;

            // If the currently selected subcategory does NOT belong to this root, clear active sub ID
            const isSubUnderRoot = (root.children || []).some(s => String(s.id) === String(this.selectedId));
            if (!isSubUnderRoot) {
                this.activeSubId = null;
            }
        },

        selectSub(sub) {
            this.activeSubId = sub.id;
            const path = (this.activeRoot ? this.activeRoot.name + ' > ' : '') + sub.name;
            this.chooseCategory(sub.id, sub.name, path, this.activeRoot?.image_url);
        },

        chooseCategory(id, name, path, img) {
            this.selectedId = id;
            this.selectedName = name;
            this.selectedPath = path;
            if (img) this.selectedImg = img;
            this.searchQuery = '';
            this.searchResults = [];

            // Dispatch event to parent wizard / forms
            this.$dispatch('category-selected', {
                id: id,
                name: name,
                path: path,
                image_url: img
            });
        },

        chooseFromSearch(item) {
            this.locateCategoryInTree(item.id);
            this.chooseCategory(item.id, item.name, item.path, item.image_url);
        },

        onSearchInput() {
            if (!this.searchQuery || this.searchQuery.trim().length < 2) {
                this.searchResults = [];
                return;
            }
            const q = this.searchQuery.toLowerCase().trim();
            const matches = [];
            for (const item of this.flat) {
                const cleanPath = (item.path || '').replace(/&rarr;/g, '>').replace(/<[^>]*>/g, '');
                if (item.name.toLowerCase().includes(q) || cleanPath.toLowerCase().includes(q)) {
                    matches.push({
                        id: item.id,
                        name: item.name,
                        path: cleanPath,
                        image_url: item.image_url
                    });
                    if (matches.length >= 30) break;
                }
            }
            this.searchResults = matches;
        }
    };
}
</script>
