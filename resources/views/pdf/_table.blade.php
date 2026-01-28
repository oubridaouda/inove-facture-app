@php
    $cols = $document->columns_config;
    $hasTotalColumn = collect($cols)->contains('field', 'total');
    $colCount = count($cols);
@endphp

<table class="items-table">
    <thead>
        <tr>
            @foreach($cols as $col)
                <th style="width: {{ $col['width'] ?? 'auto' }};">{{ $col['title'] }}</th>
            @endforeach
        </tr>
    </thead>
    <tbody>
        @foreach($items as $index => $item)
        <tr>
            @foreach($cols as $col)
                @php
                    $align = $col['align'] ?? 'left';
                    $value = match($col['field']) {
                        'number' => str_pad($index + 1, 2, '0', STR_PAD_LEFT),
                        'description' => $item->description,
                        'quantity' => number_format($item->quantity, 0, ',', ' '),
                        'unit_price' => number_format($item->unit_price, 0, ',', ' '),
                        'total' => number_format($item->total, 0, ',', ' '),
                        default => '',
                    };
                    $bold = $col['field'] === 'number';
                @endphp
                <td class="{{ $align }}">{!! $bold ? '<strong>'.$value.'</strong>' : $value !!}</td>
            @endforeach
        </tr>
        @endforeach
    </tbody>
    @if($hasTotalColumn)
    <tfoot>
        <tr class="total-row">
            <td colspan="{{ $colCount - 1 }}"><strong>TOTAL</strong></td>
            <td class="right"><strong>{{ number_format($document->total, 0, ',', ' ') }} Fcfa</strong></td>
        </tr>
    </tfoot>
    @endif
</table>
