<style>

@page{
    size:F4 portrait;
    margin:2cm 2cm 2cm 2.5cm;
}

*{
    box-sizing:border-box;
}

body{

    margin:0;
    padding:0;

    color:#000;

    font-family:"Times New Roman", Times, serif;

    font-size:12pt;

    line-height:1.5;

}

.page{

    width:100%;

}

/* ===========================
   KOP SURAT
=========================== */

.kop{

    width:100%;

    margin-bottom:8px;

    padding-bottom:6px;

    border-bottom:3px double #000;

}

.kop table{

    width:100%;

    border-collapse:collapse;

}

.kop td{

    vertical-align:middle;

}

.logo{

    width:70px;

    text-align:center;

}

.logo img{

    width:68px;

    height:82px;

    position:relative;

    top:-2px;

}

.header{

    text-align:center;

}

.header h5{

    margin:0;

    font-size:10pt;

    font-weight:bold;

}

.header h4{

    margin:1px 0;

    font-size:14pt;

    font-weight:bold;

}

.header h3{

    margin:0;

    font-size:16pt;

    font-weight:bold;

    letter-spacing:.5px;

    line-height:1.05;

}

.header p{

    margin:3px 0 0;

    font-size:10pt;

    text-align:center;

    line-height:1.2;

}

/* ===========================
   JUDUL
=========================== */

.judul-surat{

    margin-top:9px;

    text-align:center;

}

.judul-surat h3{

    margin:0;

    font-size:13pt;

    text-transform:uppercase;

    text-decoration:underline;

}

.nomor{

    margin-top:0px;

    font-size:12pt;

}

/* ===========================
   ISI
=========================== */

.paragraf{

    margin-top:20px;

    text-align:justify;

    text-indent:40px;

}

.table-identitas{

    width:100%;

    margin-top:6px;

    margin-bottom:6px;

    border-collapse:collapse;

}

.table-identitas td{

    padding:2px 4px;

    vertical-align:top;

}

.table-identitas td:nth-child(1){

    width:185px;

}

.table-identitas td:nth-child(2){

    width:18px;

}

.penutup{

    margin-top:10px;

    text-align:justify;

    text-indent:40px;

}

/* ===========================
   TANDA TANGAN
=========================== */

.ttd{

    width:310px;

    margin-left:auto;

    margin-top:20px;

    text-align:center;

}

.ttd .tanggal{

    margin-bottom:2px;

}

.ttd .jabatan{

    font-weight:bold;

    margin-bottom:75px;

}

.ttd .nama{

    font-weight:bold;

    text-decoration:underline;

    text-transform:uppercase;

}

.ttd .nip{

    margin-top:0px;

}

/* ===========================
   FOOTER
=========================== */

.footer{

    margin-top:40px;

    text-align:center;

    font-size:10pt;

}
/* ===========================
   PREVIEW CONTROL
=========================== */

.preview-action{

    position:fixed;

    top:20px;

    right:30px;

    z-index:999;

}


.preview-action a,
.preview-action button{

    padding:8px 14px;

    margin-left:5px;

    border-radius:5px;

    border:none;

    font-family:Arial, sans-serif;

    font-size:14px;

    cursor:pointer;

    text-decoration:none;

}


.btn-kembali{

    background:#6c757d;

    color:white;

}


.btn-cetak{

    background:#0d6efd;

    color:white;

}

.preview-action--bss {
    display:flex;
    align-items:center;
    gap:16px;
    padding:10px 12px;
    border:1px solid #dbe5ef;
    border-radius:14px;
    background:rgba(255,255,255,.96);
    box-shadow:0 10px 30px rgba(23,54,93,.14);
    font-family:Arial, sans-serif;
}

.preview-action--bss .preview-action-context {
    display:flex;
    align-items:center;
    gap:10px;
    color:#17365d;
}

.preview-action--bss .preview-action-mark {
    display:flex;
    width:36px;
    height:36px;
    align-items:center;
    justify-content:center;
    border-radius:10px;
    background:#e9fbf3;
    color:#078f63;
    font-size:12px;
    font-weight:800;
    letter-spacing:.04em;
}

.preview-action--bss .preview-action-context strong,
.preview-action--bss .preview-action-context small {
    display:block;
}

.preview-action--bss .preview-action-context strong {
    font-size:12px;
    line-height:1.4;
}

.preview-action--bss .preview-action-context small {
    margin-top:2px;
    color:#71839a;
    font-size:10px;
}

.preview-action--bss .preview-action-buttons {
    display:flex;
    gap:8px;
}

.preview-action--bss .preview-action-buttons a,
.preview-action--bss .preview-action-buttons button {
    display:inline-flex;
    min-height:38px;
    align-items:center;
    justify-content:center;
    gap:7px;
    margin:0;
    padding:0 13px;
    border:1px solid transparent;
    border-radius:9px;
    font-size:12px;
    font-weight:700;
    transition:background-color .15s ease, border-color .15s ease, transform .15s ease;
}

.preview-action--bss .preview-action-buttons svg {
    width:16px;
    height:16px;
}

.preview-action--bss .btn-kembali--bss {
    border-color:#dbe5ef;
    background:#fff;
    color:#35516f;
}

.preview-action--bss .btn-kembali--bss:hover {
    border-color:#b9c9d9;
    background:#f4f8fb;
}

.preview-action--bss .btn-cetak--bss {
    background:#078f83;
    color:#fff;
}

.preview-action--bss .btn-cetak--bss:hover {
    background:#06776e;
}

.preview-action--bss .preview-action-buttons a:focus-visible,
.preview-action--bss .preview-action-buttons button:focus-visible {
    outline:3px solid rgba(16,185,129,.35);
    outline-offset:2px;
}

@media screen and (max-width:640px) {
    .preview-action--bss {
        right:12px;
        left:12px;
        justify-content:space-between;
        gap:8px;
    }

    .preview-action--bss .preview-action-context {
        gap:7px;
    }

    .preview-action--bss .preview-action-mark {
        width:30px;
        height:30px;
        font-size:10px;
    }

    .preview-action--bss .preview-action-context small {
        display:none;
    }

    .preview-action--bss .preview-action-buttons {
        gap:5px;
    }

    .preview-action--bss .preview-action-buttons a,
    .preview-action--bss .preview-action-buttons button {
        min-height:36px;
        gap:4px;
        padding:0 8px;
        font-size:11px;
    }
}



/* Tampilan layar */

@media screen {


    body{

        background:#ddd;

    }


    .page{

        width:215.9mm;

        min-height:330.2mm;

        margin:30px auto;

        background:white;

        padding:2cm 2cm 2cm 2.5cm;

        box-shadow:0 0 8px rgba(0,0,0,.25);

    }

}



/* Saat print */

@media print {


    .preview-action{

        display:none;

    }


    body{

        background:white;

    }


    .page{

        margin:0;

        box-shadow:none;

    }


}
</style>
