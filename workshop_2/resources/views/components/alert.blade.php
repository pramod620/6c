@props(['type' => 'success'])

@if (session($type))
    <div class="alert alert-{{ $type }}" role="status">
        {{ session($type) }}
    </div>
@endif

@if ($errors->any())
    <div class="alert alert-error" role="alert">
        <strong>Please correct the following errors:</strong>
        <ul>
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif
