@php
    $flag = $languageSwitch->getFlag($locale);
    $circular = $languageSwitch->isCircular();
@endphp

@if ($flag)
    <img
        src="{{ $flag }}"
        alt="{{ $languageSwitch->getLabel($locale) }}"
        class="h-6 w-6 object-cover {{ $circular ? 'rounded-full' : 'rounded' }}"
    />
@else
    <span
        class="flex h-6 w-6 items-center justify-center text-xs font-bold uppercase {{ $circular ? 'rounded-full' : 'rounded' }} bg-gray-200 text-gray-700 dark:bg-gray-700 dark:text-gray-200"
    >
        {{ $languageSwitch->getLanguageBadge($locale) }}
    </span>
@endif
