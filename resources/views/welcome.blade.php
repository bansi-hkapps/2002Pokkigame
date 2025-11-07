@extends('layouts.app')

@section('content')
    <!-- Coin Box -->
    <div class="coin-box text-center mb-4 border border-gray rounded p-4">
        <h5><span><img src="{{ asset('images/coin-earn.png') }}" style="height: 50px; width:50px margin-right:10px;"
                    alt=""></span> <span id="totalCoins">{{ $totalCoins }}</span></h5>
        <button class="btn btn-earn mt-2 w-100 py-2" id="earnCoinsBtn">🪙 EARN FREE COINS</button>
    </div>

    <!-- Category Buttons -->
    <div class="border border-gray mb-4 p-4 rounded">
        <p class="text-center fw-bold">Pick game categories which you enjoy more!</p>

        <div class="d-flex flex-wrap justify-content-center gap-2">
            <a href="/category/action"
                class="category-btn px-4 py-2 text-dark fw-bold text-decoration-none {{ request()->is('category/action') ? 'active' : '' }}">
                <img src="{{ asset('images/action-dark.png') }}" style="height: 20px; width:20px margin-right:5px;"
                    alt=""> Action
            </a>

            <a href="/category/casual"
                class="category-btn px-4 py-2 text-dark fw-bold text-decoration-none {{ request()->is('category/casual') ? 'active' : '' }}">
                <img src="{{ asset('images/casual-dark.png') }}" style="height: 20px; width:20px margin-right:5px;"
                    alt=""> Casual
            </a>

            <a href="/category/puzzle"
                class="category-btn px-4 py-2 text-dark fw-bold text-decoration-none {{ request()->is('category/puzzle') ? 'active' : '' }}">
                <img src="{{ asset('images/puzzle-dark.png') }}" style="height: 20px; width:20px margin-right:5px;"
                    alt=""> Puzzle
            </a>

            <a href="/category/arcade"
                class="category-btn px-4 py-2 text-dark fw-bold text-decoration-none {{ request()->is('category/arcade') ? 'active' : '' }}">
                <img src="{{ asset('images/arcade-dark.png') }}" style="height: 20px; width:20px margin-right:5px;"
                    alt=""> Arcade
            </a>
        </div>
    </div>
    <!-- Search Bar -->
    <div class="text-center mb-4">
        <form method="GET" action="{{ route('home') }}">
            <div class="position-relative">
                <input type="text" name="search" value="{{ request('search') }}"
                    class="form-control shadow-sm ps-4 pe-5 rounded-pill" placeholder="Search games...">
                <!-- Search Icon Button -->
                <button type="submit"
                    class="btn position-absolute top-50 end-0 translate-middle-y me-2 p-0 border-0 bg-transparent">
                    <i class="bi bi-search fs-5 text-primary"></i>
                </button>
            </div>
        </form>
    </div>

    <!-- Game List -->
    <div class="row g-3">
        @forelse($games as $game)
            <div class="col-6">
                <div class="card game-card text-center">
                    <img src="{{ config('app.main_url') . '/' . ltrim($game['image'], '/') }}" alt="{{ $game['name'] }}">
                    <div class="card-body">
                        <h6 class="fw-bold">{{ $game['name'] }}</h6>
                        <div class="small text-success">⬤ {{ $game['users'] }} Users</div>
                        <div class="entry my-1">Entry: 🪙{{ $game['entry_coins'] }}</div>
                        <a href="#" class="btn btn-sm btn-primary rounded-pill play-btn py-2 w-100"
                            data-id="{{ $game['id'] }}" data-slug="{{ $game['slug'] }}">PLAY GAME</a>
                    </div>
                </div>
            </div>
        @empty
            <div class="text-center py-5">No games found.</div>
        @endforelse
    </div>

    <!-- More Games Button -->
    @if (count($games) >= 6)
        <div class="text-center mt-4 ">
            <a href="{{ config('app.main_url') }}" class="btn btn-outline-primary rounded-pill py-2 w-100 ">
                MORE GAMES
            </a>
        </div>
    @endif

    <!-- About -->
    <div class="mt-4" style="color: gray">
        <h3 class="fw-bold text-center">About Pokiigame</h3>
        <p>Play free games online at pokiigame.com and enjoy endless fun! Choose from a variety of genres, including puzzle
            games, card games, adventure games, sports games, racing games, and car games.</p>
        <p>Dive into the smooth gameplay of free HTML5 games online and create unforgettable memories. Start playing now and
            discover the excitement!
        </p>
        <p>
            Each free game features unique, well-designed levels filled with exciting challenges. Playing is easy and fun,
            but mastering it requires skill and strategy!
        </p>
        <p>
            Stay tuned for more thrilling levels and updates to our free online games more fun is on the way!
        </p>
    </div>
    <hr>
    <!-- Footer -->
    <div class="d-flex justify-content-between">
    <div>
        <a href="{{ config('app.main_url') }}/privacy-policy" target="_blank" class="text-dark">Privacy Policy</a>
    </div>
    <div>
        <a href="{{ config('app.main_url') }}" target="_blank" class="text-dark">pokiigame.com</a>
    </div>
</div>



    <!-- Watch Video Modal -->
    <div class="modal fade" id="watchVideoModal" tabindex="-1">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content text-center p-4">
                <h5>You don't have enough coins to join this contest.</h5>
                <p>Watch an ad to earn free coins</p>
                <div class="d-flex justify-content-center gap-3 mt-3">
                    <button class="btn btn-primary px-5" id="watchVideoBtn">WATCH VIDEO</button>
                    <button class="btn btn-secondary" data-bs-dismiss="modal">Skip</button>
                </div>
            </div>
        </div>
    </div>
@endsection

@section('scripts')
    <script>
        $(document).ready(function() {
            // 🪙 Load coins from localStorage on page load
            let storedCoins = localStorage.getItem('totalCoins');
            if (storedCoins !== null) {
                $('#totalCoins').text(storedCoins);
            }

            // ✅ Helper function — Update both UI + localStorage
            function updateCoins(newTotal) {
                $('#totalCoins').text(newTotal);
                localStorage.setItem('totalCoins', newTotal);
            }

            // ✅ Earn Coins Button (add +10 each time)
            $('#earnCoinsBtn').click(function() {
                let current = parseInt($('#totalCoins').text());
                let newTotal = current + 10;
                updateCoins(newTotal);
                alert("You earned 10 more coins!");
            });

            // ✅ Play Game Button
            $('.play-btn').click(function(e) {
                e.preventDefault();
                let gameId = $(this).data('id');
                let gameSlug = $(this).data('slug');
                let total = parseInt($('#totalCoins').text());

                if (total <= 0) {
                    // Not enough coins → show modal
                    $('#watchVideoModal').data('slug', gameSlug).modal('show');
                } else {
                    // ✅ Deduct 10 coins
                    let newTotal = total - 10;
                    updateCoins(newTotal);

                    // ✅ Open game in new tab
                    const redirectUrl = "{{ config('app.main_url') }}/games/" + gameSlug;
                    window.open(redirectUrl, '_blank');
                }
            });

            // ✅ Watch Video (earn +10 coins)
            $('#watchVideoBtn').click(function() {
                $(this).blur();
                let current = parseInt($('#totalCoins').text());
                let newTotal = current + 10;
                updateCoins(newTotal);
                $('#watchVideoModal').modal('hide');
                alert("You watched a video and earned 10 coins!");
            });

            // ✅ Skip Button → open game in new tab and deduct 10 coins
            $('#watchVideoModal .btn.btn-secondary').click(function() {
                $(this).blur();
                const gameSlug = $('#watchVideoModal').data('slug');
                if (gameSlug) {
                    let total = parseInt($('#totalCoins').text());
                    if (total > 0) {
                        let newTotal = total - 10;
                        updateCoins(newTotal);
                    }

                    const redirectUrl = "{{ config('app.main_url') }}/games/" + gameSlug;
                    window.open(redirectUrl, '_blank');
                    $('#watchVideoModal').modal('hide');
                }
            });

        });
    </script>
@endsection
