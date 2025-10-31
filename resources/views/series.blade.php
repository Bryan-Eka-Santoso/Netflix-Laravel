<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Netflix - Movies</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
    <link rel="stylesheet" href="{{ url('css/style.css') }}">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.1/font/bootstrap-icons.min.css">
</head>
<body class="bg-film">
<nav class="navbar navbar-expand-lg navbar-dark">
  <div class="container">
    <a class="navbar-brand" href="#">
      <img src="{{ url('asset_tugas/logo.png') }}" alt="" height="50">
    </a>
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarSupportedContent" aria-controls="navbarSupportedContent" aria-expanded="false" aria-label="Toggle navigation">
      <span class="navbar-toggler-icon"></span>
    </button>
    <div class="collapse navbar-collapse" id="navbarSupportedContent">
      <ul class="navbar-nav ms-auto mb-2 mb-lg-0 float-end d-flex align-items-center gap-2">
        <li class="nav-item mx-1">
          <div class="btn-group" role="group" aria-label="Basic radio toggle button group">
            <input type="radio" class="btn-check" name="btnradio" id="btnradio1" autocomplete="off">
            <a href="{{ url('/films') }}" class="btn btn-outline-light" for="btnradio1">All</a>


            <input type="radio" class="btn-check" name="btnradio" id="btnradio2" autocomplete="off" checked>
            <a href="{{ url('/films/series') }}" class="btn btn-outline-light" for="btnradio2">Series</a>

            <input type="radio" class="btn-check" name="btnradio" id="btnradio3" autocomplete="off">
            <a href="{{ url('/films/movies') }}" class="btn btn-outline-light" for="btnradio3">Movies</a>
          </div>
        </li>
        <li class="nav-item mx-1 my-1">
          <a href="{{ url('/reviews') }}" class="btn btn-danger fw-bold">Reviews</a>
        </li>
      </ul>
    </div>
  </div>
</nav>
<!-- Film -->
 <div class="container-fluid py-3">
    <div class="row">
        <div class="d-flex mt-3 text-white gap-2 align-items-center mb-2">
          <i class="bi bi-funnel-fill"></i> <span class="fw-bold">Filter by Genre : </span>
          <a href="{{ url('/films/series') }}" class="btn btn-sm {{ request()->routeIs('films.series') && !request()->route('genre') ? 'btn-danger' : 'btn-outline-light' }}">All Genres</a>
          <a href="{{ url('/films/series/aksi') }}" class="btn btn-sm {{ request()->route('genre') == 'aksi' ? 'btn-danger' : 'btn-outline-light' }}">Aksi</a>
          <a href="{{ url('/films/series/animasi') }}" class="btn btn-sm {{ request()->route('genre') == 'animasi' ? 'btn-danger' : 'btn-outline-light' }}">Animasi</a>
          <a href="{{ url('/films/series/biografi') }}" class="btn btn-sm {{ request()->route('genre') == 'biografi' ? 'btn-danger' : 'btn-outline-light' }}">Biografi</a>
          <a href="{{ url('/films/series/drama') }}" class="btn btn-sm {{ request()->route('genre') == 'drama' ? 'btn-danger' : 'btn-outline-light' }}">Drama</a>
          <a href="{{ url('/films/series/fantasi') }}" class="btn btn-sm {{ request()->route('genre') == 'fantasi' ? 'btn-danger' : 'btn-outline-light' }}">Fantasi</a>
          <a href="{{ url('/films/series/horror') }}" class="btn btn-sm {{ request()->route('genre') == 'horror' ? 'btn-danger' : 'btn-outline-light' }}">Horror</a>
          <a href="{{ url('/films/series/keluarga') }}" class="btn btn-sm {{ request()->route('genre') == 'keluarga' ? 'btn-danger' : 'btn-outline-light' }}">Keluarga</a>
          <a href="{{ url('/films/series/komedi') }}" class="btn btn-sm {{ request()->route('genre') == 'komedi' ? 'btn-danger' : 'btn-outline-light' }}">Komedi</a>
          <a href="{{ url('/films/series/misteri') }}" class="btn btn-sm {{ request()->route('genre') == 'misteri' ? 'btn-danger' : 'btn-outline-light' }}">Misteri</a>
          <a href="{{ url('/films/series/musik') }}" class="btn btn-sm {{ request()->route('genre') == 'musik' ? 'btn-danger' : 'btn-outline-light' }}">Musik</a>
          <a href="{{ url('/films/series/petualangan') }}" class="btn btn-sm {{ request()->route('genre') == 'petualangan' ? 'btn-danger' : 'btn-outline-light' }}">Petualangan</a>
          <a href="{{ url('/films/series/romantis') }}" class="btn btn-sm {{ request()->route('genre') == 'romantis' ? 'btn-danger' : 'btn-outline-light' }}">Romantis</a>
          <a href="{{ url('/films/series/sejarah') }}" class="btn btn-sm {{ request()->route('genre') == 'sejarah' ? 'btn-danger' : 'btn-outline-light' }}">Sejarah</a>
          <a href="{{ url('/films/series/thriller') }}" class="btn btn-sm {{ request()->route('genre') == 'thriller' ? 'btn-danger' : 'btn-outline-light' }}">Thriller</a>
        </div>
        <div>
          <button class="btn btn-secondary mb-3 mt-2" style="background-color: #1a1a1a; border: 0;"><i class="bi bi-film"></i> Showing {{ $total_films }} Results</button>
        </div>
        @foreach ($series as $d)
        @if($d['type'] == 'Serial')
        <div class="col-md-3">
            <div class="card-film my-2 shadow-lg">
                <p class="position-absolute m-2 fw-bold {{ $d['type'] == 'Movie' ? 'btn btn-info' : 'btn btn-warning' }}">
                  @if($d['type'] == 'Serial')
                    Series
                  @else
                    {{ $d['type'] }}
                  @endif
              </p>
                <p class="position-absolute end-0 m-2 fw-bold {{ $d['age_rating'] == 'All Ages' ? 'btn btn-success' : ($d['age_rating'] == '13+' ? 'btn btn-warning' : 'btn btn-danger') }}">
                  @if($d['age_rating'] == 'All Ages')
                    All
                  @else
                    {{ $d['age_rating'] }}
                  @endif
              </p>
                <img src="{{ $d['image'] }}" alt="Film" class="card-img-top img-film">
                <div class="card-body">
                    <h4 class="fw-bold txt-title">{{ $d['title'] }}</h4>
                    <div class="d-flex justify-content-between">
                        <div>
                            <span class="txt-released">Released: </span><span class="fw-bold">{{ $d['release_year'] }}</span><br>
                            @if(isset($d['duration']))
                              <span class="txt-duration">Duration: </span><span class="txt-ds">{{ $d['duration'] }} Min</span><br>
                            @else
                              <span class="txt-duration">Duration: </span><span class="txt-ds">{{ $d['seasons'] }} Seasons</span><br>
                            @endif
                        </div>
                        <div class="text-end">
                            <div style="color:#ffd900;">
                                @if ($d['rating'] == 1)
                                  <i class="bi bi-star-fill"></i><i class="bi bi-star-star"></i><i class="bi bi-star"></i><i class="bi bi-star"></i><i class="bi bi-star"></i>
                                @elseif ($d['rating'] == 1.5)
                                  <i class="bi bi-star-fill"></i><i class="bi bi-star-half"></i><i class="bi bi-star"></i><i class="bi bi-star"></i><i class="bi bi-star"></i>
                                @elseif ($d['rating'] == 2)
                                  <i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i><i class="bi bi-star"></i><i class="bi bi-star"></i><i class="bi bi-star"></i>
                                @elseif ($d['rating'] == 2.5)
                                  <i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i><i class="bi bi-star-half"></i><i class="bi bi-star"></i><i class="bi bi-star"></i>
                                @elseif ($d['rating'] == 3)
                                  <i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i><i class="bi bi-star"></i><i class="bi bi-star"></i>
                                @elseif ($d['rating'] == 3.5)
                                  <i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i><i class="bi bi-star-half"></i><i class="bi bi-star"></i>
                                @elseif ($d['rating'] == 4)
                                  <i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i><i class="bi bi-star"></i>
                                @elseif ($d['rating'] == 4.5)
                                  <i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i><i class="bi bi-star-half"></i>
                                @elseif ($d['rating'] == 5)
                                  <i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i>
                                @endif
                            </div>
                            <div class="text-nowrap">
                              <span class="txt-languages">Languages:</span> 
                              @foreach ($d["languages"] as $i => $languages)
                                  <span class="txt-isi-languages">{{ $languages }}</span>
                            @endforeach
                                <br>
                                </div>
                        </div>
                      </div>
                      <b class="txt-duration">Genre:</b>
                      @foreach ($d["genre"] as $i => $genre)
                        <span class="txt-genre">{{ $genre }}</span>
                      @endforeach
                      <br>
                      <b class="txt-duration">Starring:</b><br>
                      @foreach ($d["cast"] as $i => $cast)
                        @if($i == 0)
                          <span class='txt-starring'>{{ $cast["name"] }} as {{ $cast["role"] }},</span>
                        @else
                          <span class='txt-starring'>{{ $cast["name"] }} as {{ $cast["role"] }}</span>
                        @endif
                    @endforeach
                    <br>
                </div>
            </div>
        </div>
        @endif
        @endforeach
    </div>
 </div>
<!-- Film End -->
<!-- Footer -->
 <footer>
    <div class="container text-center p-2">
        <img src="{{ url('asset_tugas/logo.png') }}" alt="Netflix" height="50">
        <p class="text-white">
            &copy; Netflix. All rights reserved.
            <br>
            224117122 - Bryan Eka Santoso
        </p>
    </div>
 </footer>
<!-- Footer End -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js" integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI" crossorigin="anonymous"></script>
</body>
</html>