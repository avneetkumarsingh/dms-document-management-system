<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <div>
                <h2 class="font-semibold text-2xl text-gray-900">
                    {{ __('Create Project') }}
                </h2>
                <p class="text-gray-600 text-sm mt-1">Start a new project and assign team members</p>
            </div>
        </div>
    </x-slot>

    <x-breadcrumb :items="['My Projects' => route('user.projects.index'), 'Create' => '']" />

    <div class="py-12">
        <div class="max-w-3xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white rounded-2xl shadow-sm border border-gray-200 overflow-hidden">
                <div class="p-8">
                    <form method="POST" action="{{ route('user.projects.store') }}" class="space-y-6">
                        @csrf

                        <!-- Project Name -->
                        <div>
                            <label for="name" class="block text-sm font-semibold text-gray-900 mb-2">Project Name</label>
                            <input type="text" name="name" id="name" value="{{ old('name') }}" 
                                class="w-full px-4 py-3 rounded-lg border border-gray-300 focus:border-indigo-500 focus:ring-2 focus:ring-indigo-200 outline-none transition" 
                                placeholder="Enter project name" required>
                            @error('name')
                                <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                            @enderror
                        </div>

                        <!-- Description -->
                        <div>
                            <label for="description" class="block text-sm font-semibold text-gray-900 mb-2">Description</label>
                            <textarea name="description" id="description" rows="4" 
                                class="w-full px-4 py-3 rounded-lg border border-gray-300 focus:border-indigo-500 focus:ring-2 focus:ring-indigo-200 outline-none transition"
                                placeholder="Describe your project...">{{ old('description') }}</textarea>
                            @error('description')
                                <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                            @enderror
                        </div>

                        

                        <!-- Status -->
                        <div>
                            <label for="status" class="block text-sm font-semibold text-gray-900 mb-2">Status</label>
                            <select name="status" id="status" value="{{ old('status', 'active') }}"
                                class="w-full px-4 py-3 rounded-lg border border-gray-300 focus:border-indigo-500 focus:ring-2 focus:ring-indigo-200 outline-none transition">
                                <option value="active">Active</option>
                                <option value="on_hold">On Hold</option>
                                <option value="completed">Completed</option>
                            </select>
                            @error('status')
                                <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                            @enderror
                        </div>

                        <!-- Actions -->
                        <div class="flex items-center gap-4 pt-4 border-t border-gray-200">
                            <button type="submit" class="px-6 py-3 bg-indigo-600 hover:bg-indigo-700 text-white font-medium rounded-lg transition-colors">
                                Create Project
                            </button>
                            <a href="{{ route('user.projects.index') }}" class="px-6 py-3 text-gray-700 hover:text-gray-900 font-medium rounded-lg hover:bg-gray-100 transition-colors">
                                Cancel
                            </a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
