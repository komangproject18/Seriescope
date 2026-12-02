
@extends('layouts.app')

@section('title', $show['name'] ?? 'Series Detail')

@section('content')

    <div class="py-4">

        <a
            href="{{ url()->previous() !== url()->current()
                && str_starts_with(url()->previous(), route('serial.index').'?')
                ? url()->previous()
                : route('serial.index') }}"
            class="btn btn-outline-light btn-sm">

            &larr; Back to Explore

        </a>

    </div>

    @if ($error)

        <div class="alert alert-warning" role="alert">

            <h5>Unable to load details</h5>

            <p class="mb-0">
                {{ $error }}
            </p>

        </div>

    @elseif ($show)

        @php

            $poster = $show['image']['original']
                ?? $show['image']['medium']
                ?? null;

            $year = !empty($show['premiered'])
                ? substr($show['premiered'], 0, 4)
                : '-';

        @endphp

        <section class="cinematic-detail">

            @if ($poster)

                <img
                    src="{{ $poster }}"
                    class="detail-background"
                    alt=""
                    aria-hidden="true">

            @endif

            <div class="detail-overlay"></div>

            <div class="detail-content">

                <p class="hero-label mb-3">

                    Seriescope Presents

                </p>

                <h1 class="detail-title mb-3">

                    {{ $show['name'] }}

                </h1>

                <div class="serial-meta fs-6 mb-4">

                    <span class="rating">

                        ★ {{ $show['rating']['average'] ?? '-' }}

                    </span>

                    <span>·</span>

                    <span>{{ $year }}</span>

                    <span>·</span>

                    <span>{{ $show['language'] ?? '-' }}</span>

                    <span>·</span>

                    <span>{{ $show['status'] ?? '-' }}</span>

                </div>

                <div class="d-flex flex-wrap gap-2 mb-4">

                    @forelse ($show['genres'] ?? [] as $genre)

                        <span class="genre-pill">

                            {{ $genre }}

                        </span>

                    @empty

                        <span class="genre-pill">

                            Genre unavailable

                        </span>

                    @endforelse

                </div>

                <h2 class="h6 fw-bold mb-3">
                    Overview
                </h2>

                <p class="detail-summary mb-4">

                    {{ strip_tags($show['summary'] ?? 'Ringkasan serial belum tersedia.') }}

                </p>

                <a
                    href="https://www.tvmaze.com/shows/{{ $show['id'] }}"
                    class="btn btn-primary px-4"
                    target="_blank"
                    rel="noopener noreferrer">

                    View on TVmaze &rarr;

                </a>

            </div>

        </section>

        <section class="detail-information">

            <h2 class="section-title mb-4">
                Series Information
            </h2>

            <div class="row g-4">

                <div class="col-6 col-lg-3">

                    <p class="info-label">
                        Language
                    </p>

                    <p class="info-value mb-0">

                        {{ $show['language'] ?? '-' }}

                    </p>

                </div>

                <div class="col-6 col-lg-3">

                    <p class="info-label">
                        Status
                    </p>

                    <p class="info-value mb-0">

                        {{ $show['status'] ?? '-' }}

                    </p>

                </div>

                <div class="col-6 col-lg-3">

                    <p class="info-label">
                        Premiere
                    </p>

                    <p class="info-value mb-0">

                        {{ $show['premiered'] ?? '-' }}

                    </p>

                </div>

                <div class="col-6 col-lg-3">

                    <p class="info-label">
                        Runtime
                    </p>

                    <p class="info-value mb-0">

                        {{ $show['averageRuntime'] ?? $show['runtime'] ?? '-' }}

                        @if (!empty($show['averageRuntime']) || !empty($show['runtime']))
                            min
                        @endif

                    </p>

                </div>

            </div>

        </section>

        <section class="detail-information">

            <div class="row g-4 align-items-center">

                <div class="col-4 col-md-2">

                    @if ($poster)

                        <img
                            src="{{ $poster }}"
                            alt="Poster {{ $show['name'] }}"
                            class="img-fluid rounded"
                            loading="lazy">

                    @else

                        <div class="poster-empty">
                            No Poster
                        </div>

                    @endif

                </div>

                <div class="col-8 col-md-10">

                    <h2 class="section-title">
                        About the Series
                    </h2>

                    <p class="muted-text small">

                        Type:
                        {{ $show['type'] ?? '-' }}

                    </p>

                    <p class="muted-text small">

                        Network:

                        {{ $show['network']['name']
                            ?? $show['webChannel']['name']
                            ?? '-' }}

                    </p>

                    <p class="muted-text small mb-0">

                        Source: TVmaze

                    </p>

                </div>

            </div>

        </section>

    @endif

@endsection
