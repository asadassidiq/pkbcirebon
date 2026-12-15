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
        @php $i=1
        @endphp
        @foreach ($data as $data) 
        <tr>
            <th scope="row">{{ $i }}</th>
            <td>{{ $data->baru }}</td>
            <td>{{ $data->perpanjangan }}</td>
            <td>{{ $data->rusak }}</td>
            <td>{{ $data->hilang }}</td>
            <td></td>
        </tr>
        <tr>
            <td colspan="2">TOTAL</td>
            <td>{{ $data->sum('baru') }}</td>
            <td>{{ $data->sum('perpanjangan') }}</td>
            <td>{{ $data->sum('rusak') }}</td>
            <td>{{ $data->sum('hilang') }}</td>
        </tr>
        @php $i++
        @endphp
        @endforeach
    </tbody>
</table>