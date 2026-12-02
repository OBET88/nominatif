@php
    $span = $row['dspRows'] ?? 1;
    $dsp = $row['groupDsp'] ?? $row['dsp'];
    $actual = $row['groupActual'] ?? $row['actual'];
@endphp
<tr class="{{ $rowClass ?? '' }}">
    <td>{{ $number ?? '' }}</td>
    <th scope="row" class="text-left text-nowrap">{{ $row['label'] }}</th>
    @include('livewire.partials.rekap-dsp-cell')
    @foreach (['TNI AD' => '#e4f1cc', 'TNI AL' => '#dbf0f6', 'TNI AU' => '#cde9fb'] as $matra => $color)
        @php
            $values = $row['matra'][$matra] ?? null;
            $group = $row['groupMatra'][$matra] ?? $values;
        @endphp
        @if ($span > 0)
            <td rowspan="{{ $span }}" style="vertical-align: middle; background: {{ $color }}">{{ $group['dsp'] ?? '' }}</td>
        @endif
        <td style="background: {{ $color }}">{{ $values['male'] ?? '' }}</td>
        <td style="background: {{ $color }}">{{ $values['female'] ?? '' }}</td>
        @if ($span > 0)
            <td rowspan="{{ $span }}" style="vertical-align: middle; background: {{ $color }}">{{ $group['actual'] ?? '' }}</td>
            <td rowspan="{{ $span }}" style="vertical-align: middle; background: {{ $color }}">{{ $group === null ? '' : $group['actual'] - $group['dsp'] }}</td>
        @endif
        <td></td>
    @endforeach
    @if ($span > 0)
        <td rowspan="{{ $span }}" class="align-middle font-weight-bold">{{ $actual }}</td>
        <td rowspan="{{ $span }}" class="align-middle">{{ $actual - $dsp }}</td>
    @endif
    <td></td>
</tr>
