<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
            {{ __('Daftar Mahasiswa') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900 dark:text-gray-100">
                    <x-primary-button tag="a" href="{{ route('students.create')}}">
                        Tambah Data Mahasiswa
                    </x-primary-button>
                    <x-primary-button tag="a" href="{{ route('students.print') }}" target="blank">
                        Print
                    </x-primary-button>
                    <x-primary-button tag="a" href="{{ route('students.export') }}" target="blank">
                        Export Excel
                    </x-primary-button>


                    <x-primary-button x-data="" x-on:click.prevent="$dispatch('open-modal','import-student')">
                        Import Data Mahasiswa
                    </x-primary-button>

                    <x-modal name="import-student" focusable maxWidth="xl">
                        <form method="post" action="{{ route('students.import') }}" class="p-6" enctype="multipart/form-data">
                            @csrf
                            <h2 class="text-lg font-medium text-gray-900 dark:text-gray-100">
                                {{ __('Import Data Mahasiswa') }}
                            </h2>
                            <div class="max-w-xl">
                                <x-input-label for="cover" class="sr-only" value="File Import" />
                                <x-file-input id="cover" name="file" class="mt-1 block w-full" required />
                            </div>
                            <div class="mt-6 flex justify-end">
                                <x-secondary-button x-on:click="$dispatch('close')">
                                    {{ __('Cancel') }}
                                </x-secondary-button>

                                <x-primary-button class="ml-3">
                                    {{ __('Upload') }}
                                </x-primary-button>
                            </div>
                        </form>
                    </x-modal>

                    <br /><br />
                    <x-table>
                        <x-slot name="header">
                            <tr>
                                <th>#</th>
                                <th>NPM</th>
                                <th>Nama Depan</th>
                                <th>Nama Belakang</th>
                                <th>Username</th>
                                <th>Email</th>
                                <th>Aksi</th>
                            </tr>
                        </x-slot>
                        @php $num = 1; @endphp
                        @foreach($students as $student)
                            <tr>
                                <td>{{ $num++ }} </td>
                                <td>{{ $student->npm }}</td>
                                <td>{{ $student->first_name }}</td>
                                <td>{{ $student->last_name }}</td>
                                <td>{{ $student->username }}</td>
                                <td>{{ $student->email }}</td>
                                
                                <td>
                                    <div class="flex items-center gap-2">
                                        <x-primary-button tag="a" href="{{ route('students.edit', $student->npm) }}">
                                            Edit
                                        </x-primary-button>

                                        <form action="{{ route('students.delete', $student->npm) }}" method="post"
                                            onsubmit="return confirm('Apakah anda yakin?');">
                                            @csrf
                                            @method('delete')
                                            <x-danger-button type="submit">
                                                Hapus
                                            </x-danger-button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </x-table>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>