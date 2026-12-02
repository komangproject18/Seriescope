
@extends('layouts.app')

@section('title', 'Explore Series')

@section('content')

    <section class="hero">

        <p class="hero-label">
            Your next story starts here
        </p>

        <h1 class="hero-title">
            Discover <span class="accent">Series</span><br>
            Worth Watching.
        </h1>

        <p class="hero-description">
            Jelajahi berbagai serial televisi dan temukan
            cerita menarik berdasarkan judul, genre,
            serta rating.
        </p>

        <div class="search-wrapper">

            <form
                method="GET"
                action="{{ route('serial.index') }}">

                <label for="q" class="visually-hidden">
                    Judul serial
                </label>

                <div class="input-group">

                    <input
                        type="text"
                        id="q"
                        name="q"
                        class="form-control @error('q') is-invalid @enderror"
                        placeholder="Search for your favorite series..."
                        value="{{ old('q', $query) }}"
                        maxlength="60">

                    <button
                        class="btn btn-primary px-4"
                        type="submit">

                        Search

                    </button>

                </div>

                @error('q')

                    <p class="text-danger small mt-2 text-start">
                        {{ $message }}
                    </p>

                @enderror

            </form>

            <div class="quick-search">

                <a href="{{ route('serial.index', ['q' => 'wednesday']) }}">
                    Wednesday
                </a>

                <a href="{{ route('serial.index', ['q' => 'office']) }}">
                    The Office
                </a>

                <a href="{{ route('serial.index', ['q' => 'breaking bad']) }}">
                    Breaking Bad
                </a>

                <a href="{{ route('serial.index', ['q' => 'naruto']) }}">
                    Naruto
                </a>

            </div>

        </div>

    </section>

    <section class="pb-4">

        @if ($error)

            <div class="alert alert-warning" role="alert">

                <h5>Unable to load series</h5>

                <p class="mb-0">
                    {{ $error }}
                </p>

            </div>

        @elseif ($query === '')

            <div class="state-panel">

                <h2 class="section-title">
                    Find Your Next Favorite
                </h2>

                <p class="muted-text mb-0">
                    Masukkan minimal dua karakter pada
                    kolom pencarian untuk mulai menjelajahi serial.
                </p>

            </div>

        @else

            <div class="row align-items-end g-3 mb-4">

                <div class="col-12 col-lg">

                    <h2 class="section-title mb-2">
                        Search Results
                    </h2>

                    <p class="muted-text small mb-0">

                        Menampilkan {{ count($results) }}
                        dari {{ $totalResults }} serial
                        untuk "{{ $query }}"

                    </p>

                    @if ($selectedGenre !== '')

                        <p class="small mt-2 mb-0">

                            Genre:
                            <span class="accent">
                                {{ $selectedGenre }}
                            </span>

                        </p>

                    @endif

                </div>

                @if (count($genres) > 0)

                    <div class="col-12 col-md-7 col-lg-auto">

                        <form
                            method="GET"
                            action="{{ route('serial.index') }}">

                            <input
                                type="hidden"
                                name="q"
                                value="{{ $query }}">

                            <label
                                for="genre"
                                class="form-label small muted-text">

                                Filter by Genre

                            </label>

                            <div class="d-flex gap-2">

                                <select
                                    id="genre"
                                    name="genre"
                                    class="form-select">

                                    <option value="">
                                        All Genres
                                    </option>

                                    @foreach ($genres as $genre)

                                        <option
                                            value="{{ $genre }}"
                                            @selected($selectedGenre === $genre)>

                                            {{ $genre }}

                                        </option>

                                    @endforeach

                                </select>

                                <button
                                    type="submit"
                                    class="btn btn-primary">

                                    Apply

                                </button>

                            </div>

                        </form>

                    </div>

                @endif

                <div class="col-12 col-md-auto">

                    <div class="d-flex flex-wrap gap-2">

                        @if ($selectedGenre !== '')

                            <a
                                href="{{ route('serial.index', ['q' => $query]) }}"
                                class="btn btn-outline-light">

                                Reset Filter

                            </a>

                        @endif

                        <a
                            href="{{ route('serial.index') }}"
                            class="btn btn-outline-light">

                            Clear Search

                        </a>

                    </div>

                </div>

            </div>

            <div class="row g-3 g-lg-4">

                @forelse ($results as $item)

                    @php
                        $show = $item['show'];
                    @endphp

                    <div class="col-6 col-md-4 col-lg-3">

                        <article class="serial-card d-flex flex-column">

                            <a href="{{ route('serial.show', $show['id']) }}">

                                @if (!empty($show['image']['medium']))

                                    <img
                                        class="poster"
                                        src="{{ $show['image']['medium'] }}"
                                        alt="Poster {{ $show['name'] }}"
                                        loading="lazy">

                                @else

                                    <div class="poster-empty">

                                        No Poster Available

                                    </div>

                                @endif

                            </a>

                            <div class="serial-info d-flex flex-column flex-grow-1">

                                <a href="{{ route('serial.show', $show['id']) }}">

                                    <h3 class="serial-title">

                                        {{ $show['name'] }}

                                    </h3>

                                </a>

                                <div class="serial-meta">

                                    <span class="rating">

                                        ★ {{ $show['rating']['average'] ?? '-' }}

                                    </span>

                                    <span>·</span>

                                    <span>

                                        {{ $show['language'] ?? '-' }}

                                    </span>

                                    <span>·</span>

                                    <span>

                                        {{ !empty($show['premiered'])
                                            ? substr($show['premiered'], 0, 4)
                                            : '-' }}

                                    </span>

                                </div>

                                <p class="genre-text">

                                    {{ implode(', ', $show['genres'] ?? [])
                                        ?: 'Genre unavailable' }}

                                </p>

                                <a
                                    class="detail-link mt-auto"
                                    href="{{ route('serial.show', $show['id']) }}">

                                    View Details &rarr;

                                </a>

                            </div>

                        </article>

                    </div>

                @empty

                    <div class="col-12">

                        <div class="state-panel">

                            <h3 class="section-title">
                                No Series Found
                            </h3>

                            @if ($selectedGenre !== '')

                                <p class="muted-text">

                                    Tidak ada serial dengan genre
                                    "{{ $selectedGenre }}"
                                    dalam hasil pencarian "{{ $query }}".

                                </p>

                                <a
                                    class="btn btn-primary"
                                    href="{{ route('serial.index', ['q' => $query]) }}">

                                    Reset Filter

                                </a>

                            @else

                                <p class="muted-text">

                                    Tidak ada serial yang sesuai
                                    dengan kata kunci "{{ $query }}".

                                </p>

                                <a
                                    class="btn btn-primary"
                                    href="{{ route('serial.index') }}">

                                    Try Another Search

                                </a>

                            @endif

                        </div>

                    </div>

                @endforelse

            </div>

        @endif

    </section>

@endsection
