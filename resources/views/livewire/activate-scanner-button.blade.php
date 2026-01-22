<div class="p-2 h-full">
    <div class="h-7/10">
    <table class="table-auto bg-white rounded w-full">
        <thead class="border-2 border-solid">
                <th class="border-2 border-purple-200">ISBN</th>
                <th class="border-2 border-purple-200">Title</th>
                <th class="border-2 border-purple-200">Author</th>
                <th class="border-2 border-purple-200">Image</th>
            </tr>
        </thead>
        <tbody>
            @foreach($datas as $data)
            <tr>
                <td class="border-2 border-gray-200 text-center">{{ $data }}</td>
                <td class="border-2 border-gray-200"></td>
                <td class="border-2 border-gray-200"></td>
                <td class="border-2 border-gray-200"></td>
            </tr>
            @endforeach
        </tbody>
    </table>
    </div>
    <div class="flex w-full rounded mt-2 text-white bg-purple-600 h-1/10" wire:click="scan()">
        <div class="m-auto">
            Scan Barcode
        </div>
    </div>
    <div class="h-1/10">

    </div>
    <div class="h-1/10">

    </div>
    {{-- Close your eyes. Count to one. That is how long forever feels. --}}
</div>
