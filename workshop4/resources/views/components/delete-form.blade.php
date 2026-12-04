@props(['action'])

<form action="{{ $action }}" method="POST" style="display:inline;" onsubmit="return confirm('Delete this item?');">
    @csrf
    @method('DELETE')
    <button type="submit">Delete</button>
</form>
