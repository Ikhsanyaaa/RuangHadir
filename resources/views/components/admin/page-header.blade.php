@props(['title', 'subtitle' => null])
<div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
    <div class="flex flex-col gap-1">
        <h1 class="font-headline text-headline-lg text-on-surface">{{ $title }}</h1>
        @if($subtitle)<p class="font-body text-body-md text-on-surface-variant">{{ $subtitle }}</p>@endif
    </div>
    <div class="flex flex-wrap items-center gap-3 no-print">{{ $slot }}</div>
</div>