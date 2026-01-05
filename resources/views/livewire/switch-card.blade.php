<div>
    <!-- flip-card -->
    <div class="flip-card" wire:click="">
        <!-- flip-card-inner -->
        <div class="flip-card-inner">



            <!-- flip-card-front -->
             @if ('test') <!-- can i make it so that it responds to 'Senior' and 'Junior', instead of $count?-->
            <div class="flip-card-front">
                <img src="{{ asset('IMG/Senior.png') }}" alt="" style="width: 200px; height: 240px">
            </div>
             @elseif(!'test2')
            <div class="flip-card-front">
                <img src="{{ asset('IMG/Junior.png') }}" alt="" style="width: 200px; height: 240px">
            </div>
            @else
            <div class="flip-card-back">
                <img src="{{ asset('IMG/Student.png') }}" alt="Student Card" style="width: 200px; height: 240px">
            </div>
             @endif



            <!-- flip-card-back -->
            <div class="flip-card-back">
                <img src="{{ asset('IMG/Placeholder.png') }}" alt="Placeholder Card" style="width: 200px; height: 240px">
            </div>
        </div>
    </div>
    <div style="display: flex; justify-content: space-between; margin: 0 0 10px;">
        <button class="roleButton" wire:click="changeRole('Student')">Student</button>
        <button class="roleButton" wire:click="changeRole('Junior')">Junior</button>
        <button class="roleButton" wire:click="changeRole('Senior')">Senior</button>
    </div>
    <div style="background-color: white; width: 100%;">
        {{ $role }}
    </div>
    <div style="display: flex; justify-content: center; padding: 10px;">
        <button class="roleButton" wire:click="goHome()">Flip Card Counting</button>
    </div>
    {{-- The Master doesn't talk, he acts. --}}
</div>
