<div class="p-2 h-full">
    <div class="h-7/10">
    <table class="table-auto bg-white rounded w-full">
        <thead class="border-2 border-solid">
                <th class="border-2 border-purple-200">ISBN</th>
                <th class="border-2 border-purple-200">Title</th>
                <th class="border-2 border-purple-200">Author</th>
                <th class="border-2 border-purple-200">Image</th>
                <th class="border-2 border-purple-200">Save()</th>
            </tr>
        </thead>
        <tbody>
            @foreach($barcodes as $barcode)
            <tr>
                <td class="border-2 border-gray-200 text-center px-1">{{ $barcode }}</td>
                <td class="border-2 border-gray-200 px-1">
                    @if(isset($books[$barcode]['title']))
                        {{ $books[$barcode]['title'] }}
                    @endif
                </td> 
                <td class="border-2 border-gray-200 px-1">
                    @if(isset($books[$barcode]['author']))
                        {{ $books[$barcode]['author'] }}
                    @endif
                </td>
                <td class="border-2 border-gray-200 px-1">
                    @if(isset($books[$barcode]['img_url']))
                    <img class="mx-auto" src="{{ $books[$barcode]['img_url'] }}" alt="Couldn't load image">
                    @endif
                </td>
                <td class="border-2 border-gray-200 px-1">
                    @if(isset($books[$barcode]))
                        <button class="bg-green-500 px-1 rounded text-white m-1" wire:click="save({{ $barcode }})" wire:loading.class="bg-green-800 px-1 rounded text-white m-1">Save</button>
                    @endif
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
    </div>
    <div class="flex justify-center p-1">
        <button class="bg-red-300 px-1 rounded text-white" wire:click="">Check Connection</button>
    </div>
    <div class="flex w-full rounded mt-2 text-white bg-purple-600 h-1/10" wire:click="scan()">
        <div class="m-auto">
            Scan Barcode
        </div>
    </div>
    <div class="flex h-1/10 justify-between p-2">
        <button class="border-2 border-purple-200 h-fit rounded px-1" wire:click="fetch" wire:loading.class="bg-purple-200 h-fit rounded px-1">
            Get results
        </button>
        <button class="border-2 border-purple-200 h-fit rounded px-1" wire:click="scrape" wire:loading.class="bg-purple-200 h-fit rounded px-1">
            Scrape Baby!
        </button>
        <!-- <button class="border-2 border-green-200 h-fit rounded px-1" wire:click="dump" wire:loading.class="bg-green-200 h-fit rounded px-1">dd()</button> -->
    </div>
    <div class="h-1/10">

    </div>
    {{-- Close your eyes. Count to one. That is how long forever feels. --}}
</div>
