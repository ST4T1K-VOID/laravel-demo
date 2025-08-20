<x-app-layout>
    <article class="max-w-2xl mx-auto p-4 sm:p6 lg:p8">
        <header class="">
            <h3 class="text-2xl text-sky-700">Welcome to Chirper</h3>
        </header>

        <form
            action="{{route('chirps.store')}}"
            method="post">

            @csrf

            <textarea
                name="message"
                placeholder="{{ __('What\'s on your mind?') }}"
                rows="4"
                class="block w-full p-2
                    bg-white
                    border-gray-300
                    focus:border-indigo-300 focus:ring-indigo-200
                    focus:ring-opacity-50
                    rounded-sm shadow-sm">
                {{ old('message')??null }}</textarea>

            <x-input-error :messages="$errors->get('message')" class="mt-2"/>
            <x-primary-button class="mt-4">{{ __('Chirp!') }}</x-primary-button>

        </form>

        <section>
            <p>The latest chirps!</p>
        </section>
    </article>
</x-app-layout>
