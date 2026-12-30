@props(['name'])
<span {{ $attributes->class('arch') }} aria-hidden="true">{{ mb_substr(preg_replace('/^الأستاذة? /u', '', trim($name)), 0, 1) }}</span>
