
@props(['type' => 'success'])

@if (session($type))
    <div class="mb-6 rounded-lg border border-green-200 bg-green-50 p-4 text-green-800"
         role="status">
        {{ session($type) }}
    </div>
@endif

@if ($errors->any())
    <div class="mb-6 rounded-lg border border-red-200 bg-red-50 p-4 text-red-800"
         role="alert">

        <strong class="font-semibold">
            Please correct the following errors:
        </strong>

        <ul class="mt-2 list-inside list-disc">
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>

    </div>
@endif
