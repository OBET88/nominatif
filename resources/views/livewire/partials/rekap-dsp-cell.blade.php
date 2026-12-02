@if (($row['dspRows'] ?? 1) > 0)
    <td rowspan="{{ $row['dspRows'] ?? 1 }}" class="align-middle font-weight-bold text-center">{{ $row['groupDsp'] ?? $row['dsp'] }}</td>
@endif
