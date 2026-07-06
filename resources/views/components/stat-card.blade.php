@props([
    'title', 
    'value', 
    'iconClass' => 'bg-primary/10 text-primary',
    'valueId' => null,
    'textClass' => 'text-base-content',
    'labelClass' => 'text-base-content/50',
    'icon'
])

<div {{ $attributes->merge(['class' => 'card bg-base-100 border border-base-200 shadow-sm']) }}>
    <div class="card-body p-5 flex flex-row items-center gap-4">
        <div class="p-3 rounded-xl {{ $iconClass }} shrink-0 relative">
            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5"
                stroke="currentColor" class="size-6">
                <path stroke-linecap="round" stroke-linejoin="round" d="{{ $icon }}" />
            </svg>
            {{ $slot }}
        </div>
        <div>
            <div class="text-2xl font-bold {{ $textClass }}" 
                 @if($valueId) id="{{ $valueId }}" @endif>
                @if(is_numeric($value))
                    {{ floor($value) == $value ? number_format((float) $value, 0, ',', '.') : number_format((float) $value, 1, ',', '.') }}
                @else
                    {{ $value }}
                @endif
            </div>
            <div class="text-xs font-medium mt-0.5 {{ $labelClass }}">
                {{ $title }}
            </div>
        </div>
    </div>
</div>
