@props(['text', 'class' => null])
@foreach(preg_split('/\R{2,}/', trim((string) $text)) as $para)
@if($para !== '')<p @if($class) class="{{ $class }}" @endif>{!! nl2br(e($para)) !!}</p>@endif
@endforeach
