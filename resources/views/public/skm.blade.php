@extends('layouts.public')

@section('title', 'Survei Kepuasan Masyarakat')

@section('content')
    <section class="skm-page bg-slate-100 px-3 py-2 sm:px-6">
        <div class="skm-poster">
                <img
                    src="{{ asset('images/referensi-template-halaman-skm.jpeg') }}"
                    alt="Poster Survei Kepuasan Masyarakat Kelurahan Bongki. Klik tombol pada poster untuk mengisi survei."
                    class="skm-poster-image block"
                >
                <a
                    href="https://docs.google.com/forms/d/e/1FAIpQLSeTDdwAiuontuXapE8o0NArjWIaxJ4KRCD3P_X7fdpazAcgfQ/viewform?usp=sharing&amp;ouid=104530096821820824286"
                    target="_blank"
                    rel="noopener noreferrer"
                    class="skm-poster-link"
                    aria-label="Klik di sini untuk mengisi Survei Kepuasan Masyarakat"
                >
                    <span class="sr-only">Klik di sini untuk mengisi Survei Kepuasan Masyarakat</span>
                </a>
        </div>
    </section>

    <style>
        .skm-page {
            display: flex;
            height: calc(100vh - 69px);
            height: calc(100dvh - 69px);
            align-items: center;
            justify-content: center;
            overflow: hidden;
        }

        .public-site:has(.skm-page) > footer {
            display: none;
        }

        .skm-poster {
            position: relative;
            width: fit-content;
            max-width: 100%;
            overflow: hidden;
            margin-inline: auto;
            border: 4px solid #0b4d91;
            border-radius: 1rem;
            background: #dff6ff;
            box-shadow: 0 20px 25px -5px rgb(15 23 42 / .15), 0 8px 10px -6px rgb(15 23 42 / .15);
            max-height: 100%;
        }

        .skm-poster-image {
            width: auto;
            max-width: 100%;
            max-height: calc(100dvh - 95px);
            object-fit: contain;
        }

        .skm-poster-link {
            position: absolute;
            top: 50.5%;
            left: 29%;
            width: 43%;
            height: 11.5%;
            border-radius: 9999px;
        }

        .skm-poster-link:focus-visible {
            outline: 3px solid #facc15;
            outline-offset: 3px;
        }
    </style>
@endsection
