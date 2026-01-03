<div>
    <!-- flip-card -->
    <div style="{{ $buttonStatus ? 
    '
    margin: 5px 0px 10px;
    border-radius: 8px;
    width: 200px;
    height: 240px;
    overflow: hidden;
    '
    :
    '
    margin: 5px 0px 10px;
    border-radius: 8px;
    width: 200px;
    height: 240px;
    overflow: hidden;
    transform: rotateY(180deg);
    '
    }}" wire:click="toggleStatus">
    <!-- flip-card-inner -->
    <div style="{{ $buttonStatus ? '
    position: relative;
    width: 100%;
    height: 100%;
    transform-style: preserve-3d;
    transition: transform 0.6s;' :
    '
    position: relative;
    width: 100%;
    height: 100%;
    transform-style: preserve-3d;
    transition: transform 0.6s;
    transform: rotateY(180deg);
    ' 
    }}">
            <div class="flip-card-front">
                <img src="{{ asset('IMG/Student.png') }}" alt="" style="width: 200px; height: 240px">
            </div>
            <div class="flip-card-back">
                <img src="{{ asset('IMG/Junior.png') }}" alt="" style="width: 200px; height: 240px">
            </div>
        </div>
    </div>
    <div style="display: flex; justify-content: center; margin: 10px;">
        <input type="text" size="10" placeholder="{{ $buttonStatus ? 'true' : 'false' }}">
    </div>
    {{-- Success is as dangerous as failure. --}}
</div>

  <!-- <div style="{{ $buttonStatus ? 'flip-card-inner' : 'flip-card-inner-click' }}"> -->