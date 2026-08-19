@props(['messages'])

@if ($messages)
    <ul {{ $attributes->merge(['class' => 'small text-danger list-unstyled mb-0 mt-2']) }}>
        @foreach ((array) $messages as $message)
            <li class="mb-1">{{ $message }}</li>
        @endforeach
    </ul>
@endif
