<tr class="{{ $rowClass ?? '' }}">
    <td>{{ isset($rowClass) ? '' : ($number ?? '') }}</td>
    <th scope="row" class="text-left text-nowrap">{{ $row['label'] }}</th>
    @include('livewire.partials.rekap-dsp-cell')
    @foreach (['men', 'women', 'actual', 'widows', 'widowers', 'widowed', 'wives', 'husbands', 'spouses', 'children'] as $key)
        <td>{{ $row[$key] }}</td>
    @endforeach
    <td></td>
</tr>
