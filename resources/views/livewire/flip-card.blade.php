<div>
    <!-- flip-card -->
    <div class="flip-card" wire:click="toggleStatus">
        <!-- flip-card-inner -->
        <div class="{{ $buttonStatus ? 'flip-card-inner' : 'flip-card-inner-click' }}">



            <!-- flip-card-front -->
             @if ($count === 9 || $count === 10 || $count === 19 || $count === 20) <!-- can i make it so that it responds to 'Senior' and 'Junior', instead of $count?-->
            <div class="flip-card-front">
                <img src="{{ asset('IMG/Senior.png') }}" alt="" style="width: 200px; height: 240px">
            </div>
            @elseif($count === 99 || $count === 100)
            <div class="flip-card-front">
                <img src="{{ asset('IMG/Artisan.png') }}" alt="" style="width: 200px; height: 240px">
            </div>
             @else
            <div class="flip-card-front">
                <img src="{{ asset('IMG/Junior.png') }}" alt="" style="width: 200px; height: 240px">
            </div>
             @endif



            <!-- flip-card-back -->
            <div class="flip-card-back">
                <img src="{{ asset('IMG/Student.png') }}" alt="" style="width: 200px; height: 240px">
            </div>
        </div>
    </div>
    <div style="display: flex; max-width: 200px; justify-content: space-between; margin: 0 0 10px; overflow:hidden;">
        <div style="display: flex; justify-content: center;">
            <input type="text" size="8">
        </div>
        <div style="height: 100%; background-color: white; padding: 2px; border: 2px solid red; border-radius: 8px;">
            {{ $count }}
            <!-- {{ time() }} -->
        </div>
    </div>
    {{-- Success is as dangerous as failure. --}}
</div>