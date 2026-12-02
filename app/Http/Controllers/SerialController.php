<?php

namespace App\Http\Controllers;

use Illuminate\Http\Client\ConnectionException;
use Illuminate\Http\Client\RequestException;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Http;
use UnexpectedValueException;

class SerialController extends Controller
{
    public function index(Request $request)
    {
        $validated = $request->validate([
            'q' => ['nullable', 'string', 'min:2', 'max:60'],
            'genre' => ['nullable', 'string', 'max:60'],
        ], [
            'q.min' => 'Masukkan minimal 2 karakter.',
            'q.max' => 'Kata kunci maksimal 60 karakter.',
        ]);

        $query = trim($validated['q'] ?? '');
        $selectedGenre = trim($validated['genre'] ?? '');

        $results = [];
        $genres = [];
        $totalResults = 0;
        $error = null;

        if ($query !== '') {
            try {

                $cacheKey = 'seriescope:search:'
                    .hash('sha256', mb_strtolower($query));

                $results = Cache::remember(
                    $cacheKey,
                    300,
                    function () use ($query) {

                        $response = Http::acceptJson()
                            ->connectTimeout(5)
                            ->timeout(10)
                            ->get(
                                'https://api.tvmaze.com/search/shows',
                                ['q' => $query]
                            );

                        $response->throw();

                        if (! $response->successful()) {
                            throw new UnexpectedValueException();
                        }

                        $data = $response->json();

                        if (! is_array($data) || ! array_is_list($data)) {
                            throw new UnexpectedValueException();
                        }

                        foreach ($data as $item) {
                            if (
                                ! is_array($item)
                                || ! isset(
                                    $item['show']['id'],
                                    $item['show']['name']
                                )
                            ) {
                                throw new UnexpectedValueException();
                            }
                        }

                        return $data;
                    }
                );

                $totalResults = count($results);

                // Mengambil genre dari seluruh hasil pencarian.
                foreach ($results as $item) {

                    foreach ($item['show']['genres'] ?? [] as $genre) {

                        if (! in_array($genre, $genres, true)) {
                            $genres[] = $genre;
                        }

                    }

                }

                sort($genres, SORT_NATURAL | SORT_FLAG_CASE);

                // Menyaring hasil berdasarkan genre pilihan.
                if ($selectedGenre !== '') {

                    $results = array_values(
                        array_filter(
                            $results,
                            function ($item) use ($selectedGenre) {

                                return in_array(
                                    $selectedGenre,
                                    $item['show']['genres'] ?? [],
                                    true
                                );

                            }
                        )
                    );

                }

            } catch (ConnectionException $e) {

                $error = 'Koneksi ke API gagal. Periksa internet Anda.';

            } catch (RequestException $e) {

                if ($e->response->status() === 429) {

                    $error = 'Batas akses API tercapai. Coba sebentar lagi.';

                } else {

                    $error = 'API belum dapat melayani permintaan ini.';

                }

            } catch (UnexpectedValueException $e) {

                $error = 'Format data atau respons API tidak sesuai.';

            }
        }

        return view('serial.index', compact(
            'query',
            'results',
            'genres',
            'selectedGenre',
            'totalResults',
            'error'
        ));
    }

    public function show(string $id)
    {
        $show = null;
        $error = null;

        try {

            $response = Http::acceptJson()
                ->connectTimeout(5)
                ->timeout(10)
                ->get('https://api.tvmaze.com/shows/'.$id);

            if ($response->status() === 404) {
                abort(404, 'Serial tidak ditemukan.');
            }

            if ($response->successful()) {

                $show = $response->json();

                if (
                    ! is_array($show)
                    || ! isset($show['id'], $show['name'])
                ) {

                    $show = null;
                    $error = 'Format data detail tidak sesuai.';

                }

            } elseif ($response->status() === 429) {

                $error = 'Batas akses API tercapai. Coba sebentar lagi.';

            } else {

                $error = 'Detail belum dapat dimuat dari API.';

            }

        } catch (ConnectionException $e) {

            $error = 'Koneksi ke API gagal. Periksa internet Anda.';

        }

        return view('serial.show', compact(
            'show',
            'error'
        ));
    }
}
