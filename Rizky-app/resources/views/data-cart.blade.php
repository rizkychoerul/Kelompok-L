<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-white leading-tight">
            {{ __('Data Pesanan') }}
        </h2>
    </x-slot>

    <div class="relative overflow-x-auto shadow-md sm:rounded-lg mx-10 my-10">
        <div class="pl-3 py-4 bg-white dark:bg-gray-900">
            <label for="table-search" class="sr-only">Search</label>
            <div class="relative mt-1">
                <div class="absolute inset-y-0 rtl:inset-r-0 start-0 flex items-center ps-3 pointer-events-none">
                    <svg class="w-4 h-4 text-gray-500 dark:text-gray-400" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 20 20">
                        <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="m19 19-4-4m0-7A7 7 0 1 1 1 8a7 7 0 0 1 14 0Z"/>
                    </svg>
                </div>
                
                <form action="{{ route('Data Pesanan') }}" method="get">
                    <input type="text" id="table-search" name="search" class="block pt-2 ps-10 text-sm text-gray-900 border border-gray-300 rounded-lg w-80 bg-gray-50 focus:ring-blue-500 focus:border-blue-500 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-blue-500 dark:focus:border-blue-500" placeholder="Search for puskesmas" autocomplete="off">
                </form>
            
            </div>
        </div>
        {{-- @dd($users) --}}
        <table class="w-full text-sm text-left rtl:text-right text-gray-500 dark:text-gray-400">
            <thead class="text-xs text-gray-700 uppercase bg-gray-50 dark:bg-gray-700 dark:text-gray-400">
                <tr>
                    <th scope="col" class="px-6 py-3">
                        Nama Puskesmas
                    </th>
                    <th scope="col" class="px-6 py-3">
                        Jumlah Pesanan
                    </th>
                    <th scope="col" class="px-6 py-3">
                        Keterangan
                    </th>
                    <th scope="col" class="px-6 py-3">
                        Action
                    </th>
                </tr>
            </thead>
            <tbody>
            @foreach ($datacart as $cart)
                <tr class="bg-white border-b dark:bg-gray-800 dark:border-gray-700 hover:bg-gray-50 dark:hover:bg-gray-600">
                    <th scope="row" class="px-6 py-4 font-medium text-gray-900 whitespace-nowrap dark:text-white">
                        {{ $cart->nama_puskesmas }}
                    </th>
                    <td class="px-6 py-4">
                        {{ $cart->jumlah_pesanan }}
                    </td>
                    <td class="px-6 py-4">
                        {{ $cart->keterangan }}
                    </td>
                    <td class="px-6 py-4 flex gap-x-3">
                        <form action="{{ route('Pesan.edit', $cart->id) }}" method="get">
                            @csrf
                            <x-primary-button>Edit</x-primary-button>
                        </form>
                        <form action="{{ route('Pesan.delete', $cart->id) }}" method="post">
                            @csrf
                            @method('delete')
                            <x-danger-button>Delete</x-danger-button>
                        </form>
                    </td>
                </tr>
            @endforeach
            </tbody>
        </table>
    </div>
</x-app-layout>