@foreach ($leaflets as $leaflet)
<div class="relative w-full max-w-sm bg-white border border-gray-200 rounded-lg shadow dark:bg-gray-800 dark:border-gray-700">
    <div class="pb-40">
        <a href="#" class="flex justify-center">
            <img class="w-full h-80 p-8 rounded-t-lg" src="{{ asset($leaflet->gambar) }}" alt="product image" />
        </a>
    </div>

    <div class="absolute bottom-0 px-5 pb-5">
        <a href="#">
            <h5 class="text-xl font-semibold tracking-tight text-gray-900 dark:text-white">Leaflet : {{ $leaflet->leaflet }}</h5>
        </a>
        <h3 class="dark:text-white">Jumlah : {{ $leaflet->jumlah }}</h3>
        <div class="relative mt-1">
            <a href="{{ route("Leaflet.pesan", $leaflet->id) }}" class="inline-flex items-center px-4 py-2 bg-blue-500 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-gray-700 focus:bg-gray-700 active:bg-gray-900 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2 transition ease-in-out duration-150">
                Tambah Pesanan
            </a>
        </div>
    </div>
</div>
@endforeach
