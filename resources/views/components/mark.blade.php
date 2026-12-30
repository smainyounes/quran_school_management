@props(['status'])
<span class="mark mark-{{ $status->value }}"><x-icon :name="$status->icon()" />{{ $status->label() }}</span>
