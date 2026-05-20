<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
            {{ __('Daftar Buku') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900 dark:text-gray-100">
                    <x-primary-button tag="a" href="{{ route('books.create')}}">
                        Tambah Data Buku
                    </x-primary-button>
                    <x-primary-button tag="a" href="{{ route('books.print') }}" target="blank">
                        Print Buku
                    </x-primary-button>
                    <x-primary-button tag="a" href="{{ route('books.export') }}" target="blank">
                        Export Excel
                    </x-primary-button>


                    <x-primary-button x-data="" x-on:click.prevent="$dispatch('open-modal','import-book')">
                        Import Data Buku
                    </x-primary-button>

                    <x-modal name="import-book" focusable maxWidth="xl">
                        <form method="post" action="{{ route('books.import') }}" class="p-6" enctype="multipart/form-data">
                            @csrf
                            <h2 class="text-lg font-medium text-gray-900 dark:text-gray-100">
                                {{ __('Import Data Buku') }}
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
                                <th>Judul</th>
                                <th>Penulis</th>
                                <th>Tahun</th>
                                <th>Penerbit</th>
                                <th>Kota</th>
                                <th>Cover</th>
                                <th>Kode Rak</th>
                                <th>Aksi</th>
                            </tr>
                        </x-slot>
                        @php $num = 1; @endphp
                        @foreach($books as $book)
                            <tr>
                                <td>{{ $num++ }} </td>
                                <td>{{ $book->title }}</td>
                                <td>{{ $book->author }}</td>
                                <td>{{ $book->year }}</td>
                                <td>{{ $book->publisher }}</td>
                                <td>{{ $book->city }}</td>
                                <td>
                                    <img src="{{ asset('storage/cover_buku/' . $book->cover) }}" width="100px"
                                        alt="Cover" />
                                </td>
                                <td>{{ $book->bookshelf->code }}-{{ $book->bookshelf->name }}</td>
                                <td>
                                    <div class="flex items-center gap-2">
                                        <x-primary-button tag="a" href="{{ route('books.edit', $book->id) }}">
                                            Edit
                                        </x-primary-button>

                                        <form action="{{ route('books.delete', $book->id) }}" method="post"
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