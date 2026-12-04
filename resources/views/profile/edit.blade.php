<x-app-layout>
    <section class="min-h-screen bg-[#5a0a0a] pt-10 pb-16">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <h1 class="text-4xl font-bold text-[#ffffff] mb-8 tracking-widest text-center sm:text-left">PROFILE</h1>
            @if (session('status') === 'password-updated')
                <div class="mb-6 rounded border border-green-300 bg-green-50 px-4 py-3 text-green-800">
                    Password updated successfully.
                </div>
            @endif
            <div class="space-y-6">
                <div class="p-4 sm:p-8 bg-white backdrop-blur shadow sm:rounded-lg">
                    <div class="max-w-xl">
                        @include('profile.partials.update-profile-information-form')
                    </div>
                </div>

                <div class="p-4 sm:p-8 bg-white backdrop-blur shadow sm:rounded-lg">
                    <div class="max-w-xl">
                        @include('profile.partials.update-password-form')
                    </div>
                </div>

                <div class="p-4 sm:p-8 bg-white shadow sm:rounded-lg">
                    <div class="max-w-xl">
                        @include('profile.partials.delete-user-form')
                    </div>
                </div>
            </div>
        </div>
    </section>
</x-app-layout>
