@php
    $logoSource = !empty($pdfMode)
        ? public_path('images/logo/logo.png')
        : asset('images/logo/logo.png');
@endphp
<div class="kop">

    <table>

        <tr>

            <td class="logo">

                <img src="{{ $logoSource }}" alt="Logo">

            </td>

            <td class="header" style="padding-right:70px;">

                <h3>PEMERINTAH KABUPATEN SINJAI</h3>
                <h3>KECAMATAN SINJAI UTARA</h3>
                <h3>KELURAHAN BONGKI</h3>
                <p style="font-style: italic;">
    Jl. Bulu Patukku No. 5 Telp. (0482) 23166, Kode Pos 92615, Kabupaten Sinjai
</p>

            </td>

        </tr>

    </table>

</div>