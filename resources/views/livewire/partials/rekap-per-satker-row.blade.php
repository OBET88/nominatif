<tr class="{{ $style ?? '' }}">
    <td>{{ $number }}</td>
    <th scope="row" class="text-left text-nowrap">{{ $row['label'] }}</th>
    @if (($row['dspSpan'] ?? 1) > 0)
        <td rowspan="{{ $row['dspSpan'] ?? 1 }}" class="align-middle font-weight-bold">{{ $row['groupDsp'] ?? $row['dsp'] }}</td>
    @endif
    @foreach ($selectedDepartments as $department)
        @foreach ($metrics as $metric)
            <td @class(['font-weight-bold' => $metric === 'actual'])>{{ $row['departments']->get($department->id)[$metric] ?? 0 }}</td>
        @endforeach
    @endforeach
</tr>
