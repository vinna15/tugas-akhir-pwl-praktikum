<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
            {{ __('Edit Mahasiswa') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg p-6">
                <form method="post" action="{{ route('students.update', $student->npm) }}" enctype="multipart/form-data"
                    class="mt-6 space-y-6">
                    @csrf
                    @method('PATCH')
                    <div class="max-w-xl">
                        <x-input-label for="npm" value="NPM" />
                        <x-text-input id="npm" type="number" name="npm" class="mt-1 block w-full"
                            value="{{ old('npm', $student->npm) }}" readonly/>
                        <x-input-error class="mt-2" :messages="$errors->get('npm')" />
                    </div>

                    <div class="max-w-xl">
                        <x-input-label for="first_name" value="Nama Depan" />
                        <x-text-input id="first_name" type="text" name="first_name" class="mt-1 block w-full"
                            value="{{ old('first_name', $student->first_name) }}" required />
                        <x-input-error class="mt-2" :messages="$errors->get('first_name')" />
                    </div>

                    <div class="max-w-xl">
                        <x-input-label for="last_name" value="Nama Belakang" />
                        <x-text-input id="last_name" type="text" name="last_name" class="mt-1 block w-full"
                            value="{{ old('last_name', $student->last_name) }}" required />
                        <x-input-error class="mt-2" :messages="$errors->get('last_name')" />
                    </div>

                    <div class="max-w-xl">
                        <x-input-label for="username" value="Username" />
                        <x-text-input id="username" type="text" name="username" class="mt-1 block w-full"
                            value="{{ old('username', $student->username) }}" required />
                        <x-input-error class="mt-2" :messages="$errors->get('username')" />
                    </div>

                    <div class="max-w-xl">
                        <x-input-label for="email" value="Email" />
                        <x-text-input id="email" type="email" name="email" class="mt-1 block w-full"
                            value="{{ old('email', $student->email) }}" required />
                        <x-input-error class="mt-2" :messages="$errors->get('email')" />
                    </div>

                    <div class="max-w-xl">
                        <x-input-label for="password" value="Password Baru" />
                        <x-text-input id="password" type="text" name="password" class="mt-1 block w-full"
                        placeholder="Kosongkan jika tidak ingin mengubah password" />
                        <x-input-error class="mt-2" :messages="$errors->get('password')" />
                    </div>

                    <div class="flex items-center gap-4">
                        <x-secondary-button tag="a"
                            href="{{ route('students.index') }}">Cancel</x-secondary-button>
                        <x-primary-button name="save" value="true">Edit</x-primary-button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>
