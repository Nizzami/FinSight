@props(['title' => null, 'subtitle' => null])
@include('layouts.app', ['title' => $title, 'subtitle' => $subtitle, 'slot' => $slot])
