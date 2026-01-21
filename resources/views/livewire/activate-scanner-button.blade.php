<div class="p-2">
    <div class="bg-white px-1 rounded border-2 text-center border-purple-200 mb-2" wire:click="scan()">
        Scan Barcode
    </div>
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
                <td class="text-center">{{ $data }}</td>
                <td></td>
                <td></td>
                <td></td>
            </tr>
            @endforeach
        </tbody>
    </table>
    {{-- Close your eyes. Count to one. That is how long forever feels. --}}
</div>
