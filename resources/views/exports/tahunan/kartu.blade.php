<table>
    <thead>
        <tr>
            <td colspan="13"><b>LAPORAN BULANAN PEMAKAIN SMART CARD</b></td>
        </tr>
        <tr>
            <td colspan="13"><b>UPT PKB DISHUB KOTA CIREBON</b></td>
        </tr>
        <tr>
            <td colspan="13"><b>BULAN {{ $tglprint }}</b></td>
        </tr>

    </thead>
    <tbody>
        <tr>
            <th scope="col" rowspan="2">NO</th>
            <th scope="col" rowspan="2">BULAN</th>
            <th scope="col" colspan="4">PEMAKAIAN KARTU</th>
            <th scope="col" rowspan="2">KET</th>
        </tr>
        <tr>
            <th scope="col">BARU</th>
            <th scope="col">PERPANJANGAN</th>
            <th scope="col">RUSAK</th>
            <th scope="col">HILANG</th>
        </tr>
        @php $i=1; $baru=0; $perpanjangan=0; $rusak=0; $hilang=0; dd($data) @endphp
        @foreach ($data as $data) 
        <tr>
            <th scope="row">{{ $i }}</th>
            <td>{{ $data['tgl'] }}</td>
            <td>{{ $data['baru'] }}</td>
            <td>{{ $data['perpanjangan'] }}</td>
            <td>{{ $data['rusak'] }}</td>
            <td>{{ $data['hilang'] }}</td>
            <td></td>
        </tr>
        @php 
            $i++;
            $baru += $data['baru'];
            $perpanjangan += $data['perpanjangan'];
            $rusak += $data['rusak'];
            $hilang += $data['hilang'];
        @endphp
        @endforeach

        <tr>
            <td colspan="2">TOTAL</td>
            <td>{{ $baru }}</td>
            <td>{{ $perpanjangan }}</td>
            <td>{{ $rusak }}</td>
            <td>{{ $hilang }}</td>
            <td></td>
        </tr>
    </tbody>
</table>