<div class="w-full">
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
            <div class="border-2 border-gray-200 col-span-2 text-center break-words">{{ $book->isbn }}</div>
            <div class="border-2 border-gray-200 text-center col-span-2 break-words">{{ $book->title }}</div>
            <div class="border-2 border-gray-200 text-center col-span-2">{{ $book->author }}</div>
            <div class="border-2 border-gray-200 col-span-3">
                <img src="{{ $book->img_url }}" alt="Empty">
            </div>
        </div>
        @endforeach
    </div>
</div>