<div>
    All data should be shown here:
    <div type="button" wire:click="scan" class="camera-event-button">
        Start Scanning
    </div>
    @if($data)
    <div>
        {{ $data }}
    </div>
    @else
    <div class="border-2 border-double bg-green-400">
        Nothing to see here
    </div>
    @endif
    {{-- Care about people's approval and you will be their prisoner. --}}
</div>
