<div>
    <!-- flip-card -->
    <div class="flip-card" wire:click="toggleStatus">
    <!-- flip-card-inner -->
    <div class="{{ $buttonStatus ? 'flip-card-inner' : 'flip-card-inner-click' }}">

            <div class="flip-card-front">
                <img src="{{ asset('IMG/Junior.png') }}" alt="" style="width: 200px; height: 240px">
            </div>
            <div class="flip-card-back">
                <img src="{{ asset('IMG/Student.png') }}" alt="" style="width: 200px; height: 240px">
            </div>
        </div>
    </div>
    <div style="display: flex; justify-content: center; margin: 10px;">
        <input type="text" size="10" placeholder="{{ $buttonStatus ? 'true' : 'false' }}">
    </div>
    {{-- Success is as dangerous as failure. --}}
</div>