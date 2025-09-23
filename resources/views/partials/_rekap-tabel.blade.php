<div class="table-responsive">
<table class="table table-bordered">
    <thead>
        <tr>
            <th rowspan="2" class="text-center">No</th>
            <th rowspan="2" class="text-center">Branch</th>
            @foreach($ranks as $rank)
                <th colspan="2" class="text-center">{{ $rank->name }}</th>
            @endforeach
            <th colspan="2" class="text-center">Jumlah</th>
            <th rowspan="2" class="text-center">Total</th>
        </tr>
        <tr>
            @foreach($ranks as $rank)
                <th class="text-center">L</th>
                <th class="text-center">P</th>
            @endforeach
            <th class="text-center">L</th>
            <th class="text-center">P</th>
        </tr>
    </thead>
    <tbody>
        @php 
            $no = 1; 
            $grandMale   = [];
            $grandFemale = [];
            $grandTotal  = 0;
            $grandMaleSum = 0;
            $grandFemaleSum = 0;
        @endphp

        @foreach($branches as $branch)
            <tr>
                <td class="text-center">{{ $no++ }}</td>
                <td>{{ $branch->name }}</td>

                @php 
                    $totalBranch = 0; 
                    $tMale = 0; 
                    $tFemale = 0;
                @endphp

                @foreach($ranks as $rank)
                    @php
                        $male = $rekap->where('branch_id', $branch->id)
                                      ->where('rank_id', $rank->id)
                                      ->where('gender_id', 1)
                                      ->first()->total ?? 0;

                        $female = $rekap->where('branch_id', $branch->id)
                                        ->where('rank_id', $rank->id)
                                        ->where('gender_id', 2)
                                        ->first()->total ?? 0;

                        $total = $male + $female;
                        $tMale += $male;
                        $tFemale += $female;
                        $totalBranch += $total;

                        // simpan akumulasi untuk grand total
                        $grandMale[$rank->id]   = ($grandMale[$rank->id] ?? 0) + $male;
                        $grandFemale[$rank->id] = ($grandFemale[$rank->id] ?? 0) + $female;
                        $grandTotal += $total;
                    @endphp

                    <td class="text-center">{{ $male }}</td>
                    <td class="text-center">{{ $female }}</td>
                @endforeach

                {{-- Total L/P per branch --}}
                <td class="fw-bold text-center">{{ $tMale }}</td>
                <td class="fw-bold text-center">{{ $tFemale }}</td>
                <td class="fw-bold text-center">{{ $totalBranch }}</td>

                @php
                    $grandMaleSum += $tMale;
                    $grandFemaleSum += $tFemale;
                @endphp
            </tr>
        @endforeach

        {{-- Baris Grand Total --}}
        <tr class="table-secondary fw-bold">
            <td colspan="2" class="text-center">Grand Total</td>
            @foreach($ranks as $rank)
                @php
                    $male   = $grandMale[$rank->id] ?? 0;
                    $female = $grandFemale[$rank->id] ?? 0;
                @endphp
                <td class="text-center">{{ $male }}</td>
                <td class="text-center">{{ $female }}</td>
            @endforeach
            <td class="text-center">{{ $grandMaleSum }}</td>
            <td class="text-center">{{ $grandFemaleSum }}</td>
            <td class="text-center">{{ $grandMaleSum + $grandFemaleSum }}</td>
        </tr>
    </tbody>
</table>
</div>
