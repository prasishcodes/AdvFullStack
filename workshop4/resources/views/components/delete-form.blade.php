@props(['action', 'label' => 'Delete'])

<form method="POST" action="{{ $action }}" style="display: inline;" onsubmit="return confirm('Are you sure you want to delete this item?');">
    @csrf
    @method('DELETE')
    <button type="submit">{{ $label }}</button>
</form>
