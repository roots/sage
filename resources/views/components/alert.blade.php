@props([
  'type' => null,
  'message' => null,
])

<div {{ $attributes->merge(['class' => 'notice']) }}>
  {!! $message ?? $slot !!}
</div>
