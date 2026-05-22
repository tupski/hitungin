@props([
    'headers' => [],
    'data' => null,
])

<div class="table-responsive">
    <table {{ $attributes->merge(['class' => 'table table-vcenter card-table']) }}>
        @if(!empty($headers))
        <thead>
            <tr>
                @foreach($headers as $header)
                <th>{{ $header }}</th>
                @endforeach
            </tr>
        </thead>
        @endif
        <tbody>
            {{ $slot }}
        </tbody>
    </table>
</div>

@if($data && method_exists($data, 'links'))
<div class="card-footer d-flex align-items-center">
    <p class="m-0 text-secondary">
        Menampilkan <span>{{ $data->firstItem() }}</span> sampai <span>{{ $data->lastItem() }}</span> dari <span>{{ $data->total() }}</span> data
    </p>
    <div class="ms-auto">
        {{ $data->links() }}
    </div>
</div>
@endif
