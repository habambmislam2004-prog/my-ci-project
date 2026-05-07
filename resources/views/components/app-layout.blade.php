@props(['title' => 'Page', 'header' => ''])

@include('layouts.app', [
    'title' => $title,
    'header' => $header,
    'slot' => $slot
])