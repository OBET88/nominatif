<tr class="{{ $style ?? '' }}">
    <td>{{ $number }}</td>
    <th scope="row" class="text-left text-nowrap">{{ $row['label'] }}</th>
    @include('livewire.partials.rekap-dsp-cell')
    @foreach ($selectedDepartments as $department)
        @foreach ($metrics as $metric => $label)
            <td @class(['font-weight-bold' => $metric === 'actual'])>{{ $row['departments']->get($department->id)[$metric] ?? 0 }}</td>
        @endforeach
    @endforeach
</tr>
