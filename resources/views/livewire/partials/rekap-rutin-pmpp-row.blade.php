<tr class="{{ $rowClass ?? '' }}">
    <td>{{ isset($rowClass) ? '' : ($number ?? '') }}</td>
    <th scope="row" class="text-left text-nowrap">{{ $row['label'] }}</th>
    @if (($row['dspRows'] ?? 1) > 0)
        <td rowspan="{{ $row['dspRows'] ?? 1 }}" class="align-middle">{{ $row['dsp'] }}</td>
    @endif
    @foreach (['men', 'women', 'actual', 'widows', 'widowers', 'widowed', 'wives', 'husbands', 'spouses', 'children'] as $key)
        <td>{{ $row[$key] }}</td>
    @endforeach
    <td></td>
</tr>
