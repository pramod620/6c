
@props([
    'action',
    'message' => 'Are you sure you want to delete this record?'
])

<form
    action="{{ $action }}"
    method="POST"
    class="inline-block"
    onsubmit="return confirm('{{ addslashes($message) }}')"
>
    @csrf
    @method('DELETE')

    <button
        type="submit"
        class="rounded-lg bg-red-600 px-3 py-2 text-sm font-medium text-white transition hover:bg-red-700 focus:outline-none focus:ring-2 focus:ring-red-300"
    >
        Delete
    </button>
</form>
