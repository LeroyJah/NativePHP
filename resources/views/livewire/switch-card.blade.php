<div>
    <div style="display: flex; justify-content: center; padding: 10px 0;">
        <button class="goToGameButton" wire:click="goToGame()">Flip Card Counting Game</button>
    </div>
    <!-- flip-card -->
    <div class="flip-card" wire:click="">
        <!-- flip-card-inner -->
        <div class="{{ $toggleSwitch ? 'flip-card-inner' : 'flip-card-inner-click' }}">

            <!-- flip-card-front -->
            <div class="flip-card-front">
                <img src="{{ asset('IMG/'.$role2.'.png') }}" alt="" style="width: 200px; height: 240px">
            </div>

            <!-- flip-card-back -->
            <div class="flip-card-back">
                <img src="{{ asset('IMG/'.$role1.'.png') }}" alt="Placeholder Card" style="width: 200px; height: 240px">
            </div>
            
        </div>
    </div>
    <div>
        <img src="{{ public_path('IMG/Student.png') }}" alt="">
    </div>
    <div style="display: flex; justify-content: space-between; margin: 0 0 10px; max-width: 200px;">
        <button class="roleButton" wire:click="changeRole('Student')">Student</button>
        <button class="roleButton" wire:click="changeRole('Junior')">Junior</button>
        <button class="roleButton" wire:click="changeRole('Senior')">Senior</button>
    </div>
    <!-- <div style="display: flex; justify-content: center; padding: 10px;">
        <button class="roleButton" wire:click="toggleCardFace()">Flip Card</button>
    </div> -->
    <div style="background-color: white; display: flex; justify-content: space-around; max-width: 200px; margin-bottom:10px;">
        <div>
            <div>{{ $cardFace2 }}</div> 
            <div>{{ $cardFace1 }}</div>
        </div>
        <div>
            <div>{{ $role1 }}</div>
            <div>{{ $role2 }}</div>
        </div>
    </div>
    {{-- The Master doesn't talk, he acts. --}}
</div>
