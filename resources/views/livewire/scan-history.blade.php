<div class="w-full">
    <div class="grid grid-cols-5 border-2 bg-white">
        <div class="border-2 border-purple-200">Barcode</div>
        <div class="border-2 border-purple-200">Title</div>
        <div class="border-2 border-purple-200">Autor</div>
        <div class="border-2 border-purple-200 col-span-2">Cover</div>
    </div>
    <div class="grid grid-cols-5 border-2 bg-white">
        <div class="border-2 border-gray-200 overflow-hidden">9781634502535</div>
        <div class="border-2 border-gray-200 text-center">Think and grow Rich</div>
        <div class="border-2 border-gray-200 text-center">Napoleon Hill</div>
        <div class="border-2 border-gray-200 col-span-2">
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