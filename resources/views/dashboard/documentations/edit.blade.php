<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Edit Documentation') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 bg-white border-b border-gray-200">
                    <form method="POST" action="{{ route('documentations.update', [$project, $documentation]) }}">
                        @csrf
                        @method('PUT')

                        <div>
                            <x-label for="title" :value="__('Title')" />
                            <x-input id="title" class="block mt-1 w-full" type="text" name="title" value="{{ $documentation->title }}" required autofocus />
                        </div>

                        <div class="mt-4">
                            <x-label for="slug" :value="__('Slug')" />
                            <x-input id="slug" class="block mt-1 w-full" type="text" name="slug" value="{{ $documentation->slug }}" required />
                        </div>

                        <div class="mt-4">
                            <x-label for="content" :value="__('Content')" />
                            <textarea id="editor" name="content" class="block mt-1 w-full" rows="10">{{ $documentation->content }}</textarea>
                        </div>

                        <div class="mt-4">
                            <x-label for="status" :value="__('Status')" />
                            <select id="status" name="status" class="block mt-1 w-full">
                                <option value="draft" {{ $documentation->status === 'draft' ? 'selected' : '' }}>Draft</option>
                                <option value="published" {{ $documentation->status === 'published' ? 'selected' : '' }}>Published</option>
                            </select>
                        </div>

                        <div class="mt-4">
                            <x-button>
                                {{ __('Update Documentation') }}
                            </x-button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>