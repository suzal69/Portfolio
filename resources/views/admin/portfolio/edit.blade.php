<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-stone-900 leading-tight">
            {{ __('Edit Project') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white shadow-sm sm:rounded-lg p-6 border border-[#d8d0c3]">

                @if ($errors->any())
                    <div class="mb-4 p-4 bg-[#b47b56]/10 border border-[#b47b56]/20 rounded-md text-[#b47b56]">
                        <ul>
                            @foreach ($errors->all() as $error)
                                <li>• {{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <form action="{{ route('portfolio.update', $portfolioItem->id) }}" method="POST" enctype="multipart/form-data" class="space-y-6">
                    @csrf
                    @method('PUT')

                    <div>
                        <x-input-label for="title" :value="__('Project Title')" />
                        <x-text-input id="title" type="text" name="title" :value="old('title', $portfolioItem->title)" required />
                    </div>

                    <div>
                        <x-input-label for="tech_stack" :value="__('Tech Stack')" />
                        <x-text-input id="tech_stack" type="text" name="tech_stack" :value="old('tech_stack', $portfolioItem->tech_stack)" placeholder="e.g. Laravel, Tailwind CSS, MySQL" required />
                        <p class="mt-1 text-xs text-stone-500 italic">Comma-separated list of technologies used.</p>
                    </div>

                    <div>
                        <x-input-label for="description" :value="__('Description')" />
                        <textarea id="description" name="description" rows="4" required>{{ old('description', $portfolioItem->description) }}</textarea>
                        <p class="mt-1 text-xs text-stone-500 italic">A short description shown on the portfolio card.</p>
                    </div>

                    <div class="border-t border-[#e5dfd5] pt-6">
                        <h3 class="text-sm font-semibold uppercase tracking-wider text-[#9a6240]">QA Case Study (Optional)</h3>
                        <p class="mt-1 mb-4 text-xs text-stone-500 italic">Fill these in to turn the project detail page into a structured case study.</p>

                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                            <div>
                                <x-input-label for="category" :value="__('Category')" />
                                <select id="category" name="category">
                                    @foreach(['qa' => 'QA Case Study', 'full-stack' => 'Full-Stack', 'data' => 'Python & Data'] as $value => $label)
                                        <option value="{{ $value }}" @selected(old('category', $portfolioItem->category ?? 'qa') === $value)>{{ $label }}</option>
                                    @endforeach
                                </select>
                                <p class="mt-1 text-xs text-stone-500 italic">Used by the homepage filter pills.</p>
                            </div>
                            <div>
                                <x-input-label for="testing_types" :value="__('Testing Types')" />
                                <x-text-input id="testing_types" type="text" name="testing_types" :value="old('testing_types', $portfolioItem->testing_types)" placeholder="Functional, Exploratory, RBAC, API" />
                            </div>
                        </div>

                        <div class="mt-4">
                            <x-input-label for="testing_scope" :value="__('Testing Scope')" />
                            <textarea id="testing_scope" name="testing_scope" rows="3" placeholder="Modules, roles, and areas you tested.">{{ old('testing_scope', $portfolioItem->testing_scope) }}</textarea>
                        </div>

                        <div class="mt-4">
                            <x-input-label for="coverage_matrix" :value="__('Coverage Matrix')" />
                            <textarea id="coverage_matrix" name="coverage_matrix" rows="4" placeholder="Functional | Passed | Core CRUD and validation&#10;API | Passed | Contract checks on 12 endpoints&#10;Security | Partial | RBAC matrix + OWASP ZAP baseline">{{ old('coverage_matrix', $portfolioItem->coverageMatrixAsText()) }}</textarea>
                            <p class="mt-1 text-xs text-stone-500 italic">One row per line: Area | Status | Notes</p>
                        </div>

                        <div class="mt-4">
                            <x-input-label for="outcome" :value="__('Final Outcome')" />
                            <textarea id="outcome" name="outcome" rows="3" placeholder="Summary of findings and recommendations.">{{ old('outcome', $portfolioItem->outcome) }}</textarea>
                        </div>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div>
                            <x-input-label for="live_url" :value="__('Live Demo URL (Optional)')" />
                            <x-text-input id="live_url" type="url" name="live_url" :value="old('live_url', $portfolioItem->live_url)" placeholder="https://example.com" />
                            <p class="mt-1 text-xs text-stone-500 italic">The public URL where this project is live (if deployed).</p>
                        </div>
                        <div>
                            <x-input-label for="github_url" :value="__('GitHub Repository URL (Optional)')" />
                            <x-text-input id="github_url" type="url" name="github_url" :value="old('github_url', $portfolioItem->github_url)" placeholder="https://github.com/..." />
                            <p class="mt-1 text-xs text-stone-500 italic">The public GitHub repository for this project.</p>
                        </div>
                    </div>

                    <div>
                        <x-input-label for="image_url" :value="__('External Image URL (Optional)')" />
                        <x-text-input id="image_url" type="url" name="image_url" :value="old('image_url', Str::startsWith($portfolioItem->image_path, 'http') ? $portfolioItem->image_path : '')" placeholder="https://imgur.com/..." />
                        <p class="mt-1 text-xs text-stone-500 italic">Pasting a URL here will replace the current image and take priority over the file upload.</p>
                    </div>

                    <div class="relative flex items-center">
                        <div class="flex-grow border-t border-[#d8d0c3]"></div><span class="flex-shrink mx-4 text-stone-400 text-sm">OR</span><div class="flex-grow border-t border-[#d8d0c3]"></div>
                    </div>

                    <div>
                        <x-input-label for="image" :value="__('Upload New Project Image (Optional)')" />
                        <input id="image" type="file" name="image" class="block mt-1 w-full text-sm text-stone-500 file:mr-4 file:py-2 file:px-4 file:rounded-md file:border-0 file:text-sm file:font-semibold file:bg-[#b47b56] file:text-white hover:file:bg-[#9a6240]">
                        @if ($portfolioItem->image_path)
                            <div class="mt-4">
                                <label class="block font-medium text-sm text-stone-500">Current Image:</label>
                                @php $imageUrl = Str::startsWith($portfolioItem->image_path, 'http') ? $portfolioItem->image_path : asset('storage/' . $portfolioItem->image_path); @endphp
                                <img src="{{ $imageUrl }}" alt="{{ $portfolioItem->title }}" class="mt-2 h-32 w-auto rounded-md border border-[#d8d0c3]">
                            </div>
                        @endif
                    </div>

                    <div class="flex items-center gap-4">
                        <x-primary-button>{{ __('Update Project') }}</x-primary-button>
                        <a href="{{ route('portfolio.index') }}" class="text-sm text-stone-600 hover:text-[#b47b56] hover:underline">Cancel</a>
                    </div>
                </form>

            </div>
        </div>
    </div>
</x-app-layout>