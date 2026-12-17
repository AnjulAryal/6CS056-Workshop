@props(['action'])

<form action="{{ $action }}" method="POST" class="inline"
    onsubmit="return confirm('Are you sure you want to delete this record?')">
    @csrf
    @method('DELETE')
    <button type="submit"
        class="inline-flex items-center px-2.5 py-1 rounded-md text-xs font-medium bg-red-600 text-white hover:bg-red-700 cursor-pointer transition-colors">
        Delete
    </button>
</form>
