<div class="w-full">
    <div>
        <a><button class="text-white bg-blue-400 px-1" wire:click="createPdf" wire:loading.class="text-white bg-blue-600 px-1">Create PDF</button></a>
    </div>
    <div>
        <div class="grid grid-cols-9 border-2 bg-white">
            <div class="border-2 border-purple-200 text-center col-span-2">Barcode</div>
            <div class="border-2 border-purple-200 text-center col-span-2">Title</div>
            <div class="border-2 border-purple-200 text-center col-span-2">Author</div>
            <div class="border-2 border-purple-200 col-span-2  text-center col-span-3">Cover</div>
        </div>
        <div class="grid grid-cols-9 border-2 bg-white">
            <div class="border-2 border-gray-200 col-span-2 text-center break-words">
                    9781634502535
            </div>
            <div class="border-2 border-gray-200 text-center col-span-2">Think and grow Rich</div>
            <div class="border-2 border-gray-200 text-center col-span-2">Napoleon Hill</div>
            <div class="border-2 border-gray-200 col-span-3">
                <!-- card-container -->
                <div class="group hover:cursor-pointer" wire:click="buttonIsClicked"> 
                    <!-- inner-card -->
                    <div class="{{ $buttonStatus ? 'relative transition duration-500 [transform:rotateY(180deg)] [transform-style:preserve-3d]' : 'relative transition duration-500 [transform-style:preserve-3d]'}}">
                        <!-- front-card -->
                        <img class="absolute" src="{{ asset('IMG\ThinkGrowRichFront.JPG') }}" alt="">
                        <!-- back-card -->
                        <img class="absolute [transform:rotateY(180deg)] backface-hidden" src="{{ asset('IMG\ThinkGrowRichBack.JPG') }}" alt="">
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div>
        <div class="grid grid-cols-9 border-2 bg-white">
            <div class="border-2 border-purple-200 text-center col-span-2">Barcode</div>
            <div class="border-2 border-purple-200 text-center col-span-2">Title</div>
            <div class="border-2 border-purple-200 text-center col-span-2">Author</div>
            <div class="border-2 border-purple-200 col-span-2  text-center col-span-3">Cover</div>
        </div>
        @foreach($books as $book)
        <div class="grid grid-cols-9 border-2 bg-white">
            <div class="border-2 border-gray-200 col-span-2 text-center break-words">
                {{ $book->isbn }}
                <button class="border-2 bg-red-200 h-fit rounded border-red-600 px-1 " wire:click="deleteAlert( {{ $book->id }} )" wire:loading.class="bg-red-400 h-fit rounded px-1 text-white">
                    <svg class="w-6 h-6 text-gray-800 dark:text-black" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" width="24" height="24" fill="none" viewBox="0 0 24 24">
                        <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 7h14m-9 3v8m4-8v8M10 3h4a1 1 0 0 1 1 1v3H9V4a1 1 0 0 1 1-1ZM6 7h12v13a1 1 0 0 1-1 1H7a1 1 0 0 1-1-1V7Z"/>
                    </svg>
                </button>
            </div>
            <div class="border-2 border-gray-200 text-center col-span-2 break-words">
                {{ $book->title }}
            </div>
            <div class="border-2 border-gray-200 text-center col-span-2">
            @if(isset($book->author))
                {{ $book->author }}
                @else
                    <button class="bg-green-500 px-1 rounded text-white m-1" wire:click="refreshRow({{ $book->id }})" wire:loading.class="bg-green-800 px-1 rounded text-white m-1">Refresh</button>
                @endif
            </div>
            <div class="border-2 border-gray-200 col-span-3">
                <img src="{{ $book->img_url }}" alt="Empty">
            </div>
        </div>
        @endforeach
    </div>
</div>